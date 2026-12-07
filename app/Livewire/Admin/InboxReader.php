<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HandlesEditorImages;
use App\Livewire\Concerns\SuggestsEmails;
use App\Models\InboxMessage;
use App\Services\AdminMailer;
use App\Services\Inbox as InboxService;
use App\Support\CurrentMailbox;
use App\Support\EmailHtml;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Attributes\Session;
use Livewire\Component;

/**
 * Conversation reader and reply/forward composer for the admin Inbox. Separate from
 * the message list, so opening a conversation only loads (and re-renders) this part.
 */
class InboxReader extends Component
{
    use HandlesEditorImages, SuggestsEmails;

    /** Folder the list shows (Trash conversations are only read from Trash). */
    public string $folder = 'inbox';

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

    /** Send with the VTAPP email design, or as a plain message. Remembered for the session, shared by every composer. */
    #[Session(key: 'admin.mail_use_template')]
    public bool $useTemplate = true;

    /** The message in the open conversation that is being replied to or forwarded. */
    public ?int $targetId = null;

    public function mount(string $folder = 'inbox', ?int $openId = null): void
    {
        $this->folder = $folder;
        if ($openId) {
            $this->open($openId);
        }
    }

    /** A message from the selected mailbox only. */
    private function findMessage(?int $id): InboxMessage
    {
        return InboxMessage::query()
            ->whereHas('folder', fn ($q) => $q->forMailbox(CurrentMailbox::id()))
            ->findOrFail($id);
    }


    #[On('open-conversation')]
    public function open(int $id): void
    {
        $message = $this->findMessage($id);
        $this->openId = $id;
        $this->closeReply();

        // Opening a conversation reads all of it (like Gmail): one query now, one
        // mail-server connection after the response.
        $unread = $this->threadQuery($message)->where('seen', false)->limit(50)->get(['id', 'inbox_folder_id', 'seen']);
        if ($unread->isNotEmpty()) {
            InboxService::markSeenMany($unread);
            $this->dispatch('inbox-counts-changed');
        }
    }

    #[On('close-conversation')]
    public function closeConversation(): void
    {
        $this->openId = null;
        $this->closeReply();
    }


    /** All messages of a conversation in the selected mailbox (Trash only when viewing Trash). */
    private function threadQuery(InboxMessage $message)
    {
        return InboxMessage::query()
            ->whereHas('folder', fn ($q) => $q->forMailbox(CurrentMailbox::id())
                ->when($this->folder !== 'trash', fn ($q) => $q->where('key', '!=', 'trash'))
                ->where('key', '!=', 'drafts'))
            ->when($message->thread_id, fn ($q) => $q->where('thread_id', $message->thread_id), fn ($q) => $q->whereKey($message->id));
    }


    /** The message a reply/forward applies to: the given one, or the latest received in the conversation. */
    private function target(?int $id): InboxMessage
    {
        if ($id) {
            return $this->findMessage($id);
        }
        $open = $this->findMessage($this->openId);

        return $this->threadQuery($open)->with('folder')->orderByDesc('sent_at')->orderByDesc('id')->first() ?? $open;
    }


    public function back(): void
    {
        $this->openId = null;
        $this->closeReply();
        $this->dispatch('conversation-closed');
    }


    public function toggleSeen(int $id): void
    {
        $message = $this->findMessage($id);
        InboxService::forFolder($message->folder)->setSeen($message, ! $message->seen);
        if ($message->seen === false && $this->openId === $id) {
            $this->openId = null;
            $this->dispatch('conversation-closed');
        }
        $this->dispatch('inbox-counts-changed');
        $this->dispatch('alert', text: $message->fresh()->seen ? 'Marked as read.' : 'Marked as unread.', icon: 'success');
    }


    public function reply(bool $all = false, ?int $id = null): void
    {
        $message = $this->target($id);
        $this->targetId = $message->id;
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


    public function forward(?int $id = null): void
    {
        $message = $this->target($id);
        $this->targetId = $message->id;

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
        $this->reset('replying', 'to', 'cc', 'subject', 'body', 'mode', 'targetId');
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

        $message = $this->findMessage($this->targetId ?? $this->openId);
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
                    'template' => $this->useTemplate,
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
                'template' => $this->useTemplate,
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
        $message = $this->openId
            ? InboxMessage::with('folder')->whereHas('folder', fn ($q) => $q->forMailbox(CurrentMailbox::id()))->find($this->openId)
            : null;
        $conversation = $message
            ? $this->threadQuery($message)->with('folder:id,key')->orderBy('sent_at')->orderBy('id')->get()
            : collect();
        if ($message && $conversation->isEmpty()) {
            $conversation = collect([$message]);
        }

        return view('livewire.admin.inbox-reader', [
            'message' => $message,
            'conversation' => $conversation,
            'mailboxEmail' => CurrentMailbox::email(),
        ]);
    }
}
