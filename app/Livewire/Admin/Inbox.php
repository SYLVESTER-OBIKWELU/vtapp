<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HandlesEditorImages;
use App\Livewire\Concerns\SuggestsEmails;
use App\Models\InboxFolder;
use App\Models\InboxMessage;
use App\Services\AdminMailer;
use App\Services\Inbox as InboxService;
use App\Support\CurrentMailbox;
use App\Support\EmailHtml;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

#[Layout('components.layouts.app')]
#[Title('Inbox')]
class Inbox extends Component
{
    use HandlesEditorImages, SuggestsEmails, WithPagination;

    #[Url(except: 'inbox')]
    public string $folder = 'inbox';

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: false)]
    public bool $unreadOnly = false;

    #[Url(as: 'm', except: null)]
    public ?int $openId = null;

    // Reply composer
    public bool $replying = false;

    /** @var string[] */
    public array $to = [];

    /** @var string[] */
    public array $cc = [];

    public string $subject = '';

    public string $body = '';

    public bool $quote = true;

    /** reply | forward */
    public string $mode = 'reply';

    public bool $withAttachments = true;

    public ?string $syncError = null;

    public bool $watchingSync = false;

    public bool $announceSync = false;

    public function mount(): void
    {
        if (! array_key_exists($this->folder, InboxFolder::LABELS)) {
            $this->folder = 'inbox';
        }
        if ($this->openId && ! InboxMessage::whereKey($this->openId)->whereHas('folder', fn ($q) => $q->forMailbox(CurrentMailbox::id()))->exists()) {
            $this->openId = null;
        }
    }

    /** A message from the selected mailbox only. */
    private function findMessage(?int $id): InboxMessage
    {
        return InboxMessage::query()
            ->whereHas('folder', fn ($q) => $q->forMailbox(CurrentMailbox::id()))
            ->findOrFail($id);
    }

    public function updating(string $name): void
    {
        if (in_array($name, ['search', 'unreadOnly', 'folder'], true)) {
            $this->resetPage();
        }
        if ($name === 'folder') {
            $this->openId = null;
            $this->closeReply();
        }
    }

    /** Runs after the first render (wire:init), so the page shows cached mail instantly. */
    public function syncIfStale(): void
    {
        if (! InboxService::configured(CurrentMailbox::get())) {
            return;
        }
        $last = InboxFolder::forMailbox(CurrentMailbox::id())->max('synced_at');
        if (! $last || now()->diffInSeconds($last, true) > config('inbox.stale_after')) {
            $this->sync(quiet: true);
        }
    }

    /**
     * Ask for a sync. It runs after this response (the page never waits on the mail
     * server); while it runs the page polls the local copy and reports when it is done.
     */
    public function sync(bool $quiet = false): void
    {
        $this->watchingSync = InboxService::syncInBackground(CurrentMailbox::get()) || InboxService::syncing(CurrentMailbox::id());
        $this->announceSync = ! $quiet;
        if (! $quiet) {
            $this->dispatch('alert', text: 'Checking for new mail…', icon: 'info');
        }
    }

    /** Called by the short poll while a sync is running. */
    public function checkSync(): void
    {
        if (InboxService::syncing(CurrentMailbox::id())) {
            return;
        }
        $this->watchingSync = false;
        ['new' => $new, 'error' => $this->syncError] = InboxService::lastResult(CurrentMailbox::id());

        if ($this->syncError && $this->announceSync) {
            $this->dispatch('alert', text: 'Could not reach the mail server: ' . Str::limit($this->syncError, 120), icon: 'error');
        } elseif ($new || $this->announceSync) {
            $this->dispatch('alert', text: $new ? "{$new} new " . Str::plural('message', $new) . '.' : 'Your inbox is up to date.', icon: 'success');
        }
        $this->announceSync = false;
    }

    public function open(int $id): void
    {
        $message = $this->findMessage($id);
        $this->openId = $id;
        $this->closeReply();

        if (! $message->seen) {
            InboxService::forFolder($message->folder)->setSeen($message, true);
        }
    }

    public function back(): void
    {
        $this->openId = null;
        $this->closeReply();
    }

    public function toggleSeen(int $id): void
    {
        $message = $this->findMessage($id);
        InboxService::forFolder($message->folder)->setSeen($message, ! $message->seen);
        if ($message->seen === false && $this->openId === $id) {
            $this->openId = null;
        }
        $this->dispatch('alert', text: $message->fresh()->seen ? 'Marked as read.' : 'Marked as unread.', icon: 'success');
    }

    public function reply(bool $all = false): void
    {
        $message = $this->findMessage($this->openId);
        $self = strtolower((string) CurrentMailbox::email());
        $from = strtolower((string) (CurrentMailbox::get()?->email ?? config('mail.from.address')));
        $isMine = fn ($email) => in_array(strtolower($email), [$self, $from], true);

        // In Sent, "reply" goes back to the original recipients.
        $primary = $message->folder->key === 'sent'
            ? collect($message->to)->pluck('email')
            : collect($message->reply_to ?: [['email' => $message->from_email]])->pluck('email');

        $this->to = $primary->filter()->reject($isMine)->unique()->values()->all();
        $this->cc = $all
            ? collect(array_merge($message->to ?? [], $message->cc ?? []))->pluck('email')
                ->reject($isMine)->reject(fn ($e) => in_array($e, $this->to, true))->unique()->values()->all()
            : [];
        if (! $this->to && $this->cc) {
            $this->to = [array_shift($this->cc)];
        }

        $subject = (string) $message->subject;
        $this->subject = preg_match('/^\s*re:/i', $subject) ? $subject : 'Re: ' . $subject;
        $this->body = '';
        $this->quote = true;
        $this->mode = 'reply';
        $this->replying = true;
        $this->resetValidation();
    }

    public function forward(): void
    {
        $message = $this->findMessage($this->openId);

        $subject = (string) $message->subject;
        $this->subject = preg_match('/^\s*(fwd?|fw):/i', $subject) ? $subject : 'Fwd: ' . $subject;
        $this->to = [];
        $this->cc = [];
        $this->body = '';
        $this->withAttachments = true;
        $this->mode = 'forward';
        $this->replying = true;
        $this->resetValidation();
    }

    public function closeReply(): void
    {
        $this->reset('replying', 'to', 'cc', 'subject', 'body', 'mode');
        $this->resetValidation();
    }

    /** The original message, formatted for forwarding. */
    private function forwardedBlock(InboxMessage $message): string
    {
        $list = fn ($people) => collect($people ?? [])->map(fn ($a) => $a['name'] ? "{$a['name']} <{$a['email']}>" : $a['email'])->implode(', ');
        $from = $message->from_name ? "{$message->from_name} <{$message->from_email}>" : (string) $message->from_email;
        $original = $message->html ? EmailHtml::clean($message->html) : '<p>' . nl2br(e((string) $message->text)) . '</p>';

        $rows = array_filter([
            'From' => $from,
            'Date' => $message->sent_at?->format('D, j M Y \a\t g:i A'),
            'Subject' => (string) $message->subject,
            'To' => $list($message->to),
            'Cc' => $list($message->cc),
        ]);
        $header = collect($rows)->map(fn ($v, $k) => '<strong>' . e($k) . ':</strong> ' . e($v))->implode('<br>');

        return '<hr><p>---------- Forwarded message ----------<br>' . $header . '</p>' . $original;
    }

    public function sendReply(): void
    {
        $this->to = AdminMailer::normalise($this->to);
        $this->cc = AdminMailer::normalise($this->cc);
        $this->validate([
            'to' => 'required|array|min:1',
            'to.*' => 'email',
            'cc.*' => 'email',
            'subject' => 'required|string|max:200',
            'body' => $this->mode === 'forward' ? 'nullable|string|max:200000' : 'required|string|max:200000',
        ], [
            'to.required' => 'Add at least one recipient.',
            'body.required' => 'Write a reply before sending.',
        ]);

        $message = $this->findMessage($this->openId);
        $body = EmailHtml::clean($this->body);

        if ($this->mode === 'forward') {
            $includeFiles = $this->withAttachments && ! empty($message->attachments);
            AdminMailer::queue([
                'mailbox_id' => CurrentMailbox::id(),
                'type' => 'compose',
                'subject' => $this->subject,
                'body' => $body . $this->forwardedBlock($message),
                'to' => $this->to,
                'cc' => $this->cc,
                'extra' => array_filter([
                    'greeting' => false,
                    'forward_attachments_from' => $includeFiles ? $message->id : null,
                    'save_to_sent' => true,
                ], fn ($v) => $v !== null),
            ]);

            $count = count($this->to) + count($this->cc);
            $this->closeReply();
            $this->dispatch('alert', text: 'Forwarded to ' . $count . ' ' . Str::plural('recipient', $count) . ($includeFiles ? ' with attachments.' : '.'), icon: 'success');

            return;
        }

        if ($this->quote) {
            $original = Str::limit(InboxService::plainText($message), 4000);
            $when = $message->sent_at?->format('j M Y \a\t g:i A');
            $who = $message->from_name ? "{$message->from_name} <{$message->from_email}>" : $message->from_email;
            $body .= '<p>On ' . e($when) . ', ' . e($who) . ' wrote:</p><blockquote><p>' . nl2br(e($original)) . '</p></blockquote>';
        }

        $references = trim(($message->references ?? '') . ' ' . ($message->message_id ?? ''));

        AdminMailer::queue([
            'mailbox_id' => CurrentMailbox::id(),
            'type' => 'reply',
            'subject' => $this->subject,
            'body' => $body,
            'to' => $this->to,
            'cc' => $this->cc,
            'extra' => array_filter([
                'greeting' => false,
                'in_reply_to' => $message->message_id,
                'references' => $references ?: null,
                'inbox_message_id' => $message->id,
            ], fn ($v) => $v !== null),
        ]);

        $count = count($this->to) + count($this->cc);
        $this->closeReply();
        $this->dispatch('alert', text: 'Reply is on its way to ' . $count . ' ' . Str::plural('recipient', $count) . '.', icon: 'success');
    }

    public function render()
    {
        $folders = InboxFolder::forMailbox(CurrentMailbox::id())->get()->keyBy('key');
        $current = $folders->get($this->folder);

        $messages = $current
            ? $current->messages()
                ->select(['id', 'inbox_folder_id', 'uid', 'from_name', 'from_email', 'to', 'subject', 'snippet', 'attachments', 'seen', 'flagged', 'answered', 'sent_at'])
                ->search($this->search)
                ->when($this->unreadOnly, fn ($q) => $q->where('seen', false))
                ->orderByDesc('sent_at')->orderByDesc('uid')
                ->paginate(25)
            : InboxMessage::query()->whereRaw('1 = 0')->paginate(25);

        return view('livewire.admin.inbox', [
            'configured' => InboxService::configured(CurrentMailbox::get()),
            'mailboxEmail' => CurrentMailbox::email(),
            'folders' => $folders,
            'current' => $current,
            'messages' => $messages,
            'message' => $this->openId
                ? InboxMessage::with('folder')->whereHas('folder', fn ($q) => $q->forMailbox(CurrentMailbox::id()))->find($this->openId)
                : null,
            'lastSync' => $folders->max('synced_at'),
            'syncing' => $this->watchingSync || InboxService::syncing(CurrentMailbox::id()),
        ]);
    }
}
