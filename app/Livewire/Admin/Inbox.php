<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HandlesEditorImages;
use App\Livewire\Concerns\SuggestsEmails;
use App\Models\InboxFolder;
use App\Models\InboxMessage;
use App\Services\AdminMailer;
use App\Services\Inbox as InboxService;
use App\Support\EmailHtml;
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

    public ?string $syncError = null;

    public function mount(): void
    {
        if (! array_key_exists($this->folder, InboxFolder::LABELS)) {
            $this->folder = 'inbox';
        }
        if ($this->openId && ! InboxMessage::whereKey($this->openId)->exists()) {
            $this->openId = null;
        }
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
        if (! InboxService::configured()) {
            return;
        }
        $last = InboxFolder::max('synced_at');
        if (! $last || now()->diffInSeconds($last, true) > config('inbox.stale_after')) {
            $this->sync(quiet: true);
        }
    }

    public function sync(bool $quiet = false): void
    {
        try {
            @set_time_limit(120);
            $result = app(InboxService::class)->sync();
            $this->syncError = null;
            $new = array_sum($result);
            if (! $quiet || $new) {
                $this->dispatch('alert', text: $new ? "{$new} new " . Str::plural('message', $new) . '.' : 'Your inbox is up to date.', icon: 'success');
            }
        } catch (Throwable $e) {
            report($e);
            $this->syncError = $e->getMessage();
            if (! $quiet) {
                $this->dispatch('alert', text: 'Could not reach the mail server: ' . Str::limit($e->getMessage(), 120), icon: 'error');
            }
        }
    }

    public function open(int $id): void
    {
        $message = InboxMessage::findOrFail($id);
        $this->openId = $id;
        $this->closeReply();

        if (! $message->seen) {
            app(InboxService::class)->setSeen($message, true);
        }
    }

    public function back(): void
    {
        $this->openId = null;
        $this->closeReply();
    }

    public function toggleSeen(int $id): void
    {
        $message = InboxMessage::findOrFail($id);
        app(InboxService::class)->setSeen($message, ! $message->seen);
        if ($message->seen === false && $this->openId === $id) {
            $this->openId = null;
        }
        $this->dispatch('alert', text: $message->fresh()->seen ? 'Marked as read.' : 'Marked as unread.', icon: 'success');
    }

    public function reply(bool $all = false): void
    {
        $message = InboxMessage::findOrFail($this->openId);
        $self = strtolower((string) config('inbox.username'));
        $from = strtolower((string) config('mail.from.address'));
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
        $this->replying = true;
        $this->resetValidation();
    }

    public function closeReply(): void
    {
        $this->reset('replying', 'to', 'cc', 'subject', 'body');
        $this->resetValidation();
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
            'body' => 'required|string|max:200000',
        ], [
            'to.required' => 'Add at least one recipient.',
            'body.required' => 'Write a reply before sending.',
        ]);

        $message = InboxMessage::findOrFail($this->openId);
        $body = EmailHtml::clean($this->body);

        if ($this->quote) {
            $original = Str::limit(InboxService::plainText($message), 4000);
            $when = $message->sent_at?->format('j M Y \a\t g:i A');
            $who = $message->from_name ? "{$message->from_name} <{$message->from_email}>" : $message->from_email;
            $body .= '<p>On ' . e($when) . ', ' . e($who) . ' wrote:</p><blockquote><p>' . nl2br(e($original)) . '</p></blockquote>';
        }

        $references = trim(($message->references ?? '') . ' ' . ($message->message_id ?? ''));

        AdminMailer::queue([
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
        $folders = InboxFolder::query()->get()->keyBy('key');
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
            'configured' => InboxService::configured(),
            'folders' => $folders,
            'current' => $current,
            'messages' => $messages,
            'message' => $this->openId ? InboxMessage::with('folder')->find($this->openId) : null,
            'lastSync' => $folders->max('synced_at'),
        ]);
    }
}
