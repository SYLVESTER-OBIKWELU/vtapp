<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HandlesEditorImages;
use App\Livewire\Concerns\SuggestsEmails;
use App\Models\Contact;
use App\Models\NewsLetter;
use App\Models\SentEmail;
use App\Services\AdminMailer;
use App\Support\CurrentMailbox;
use App\Support\EmailHtml;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Compose')]
class Compose extends Component
{
    use HandlesEditorImages, SuggestsEmails, WithPagination;

    /** @var string[] */
    public array $to = [];

    /** @var string[] */
    public array $cc = [];

    /** @var string[] */
    public array $bcc = [];

    public bool $showCopies = false;

    /** single: one email with To/CC/BCC visible to recipients; individual: a private copy per recipient. */
    public string $mode = 'single';

    public string $subject = '';

    public string $body = '';

    public bool $greeting = false;

    public string $ctaText = '';

    public string $ctaLink = '';

    public ?string $previewHtml = null;

    public ?int $viewing = null;

    /** Optional one-off prefill from links: ?to=email or ?audience=subscribers|contacts */
    public function mount(): void
    {
        if ($to = request()->query('to')) {
            $this->to = AdminMailer::normalise([(string) $to]);
        }
        if (in_array($audience = request()->query('audience'), ['subscribers', 'contacts'], true)) {
            $this->addAudience($audience);
        }
    }

    public function addAudience(string $audience): void
    {
        if (! CurrentMailbox::isDefault()) {
            return; // website lists belong to the default mailbox
        }
        $emails = match ($audience) {
            'subscribers' => NewsLetter::query()->pluck('email')->all(),
            'contacts' => Contact::query()->distinct()->pluck('email')->all(),
            default => [],
        };

        $before = count($this->to);
        $this->to = AdminMailer::normalise(array_merge($this->to, $emails));
        $added = count($this->to) - $before;

        if (count($this->to) > 1) {
            $this->mode = 'individual'; // keep a large list private by default
        }

        $this->dispatch('alert', text: $added ? "Added {$added} " . str($audience)->singular()->plural($added) . '.' : 'Everyone in that list is already added.', icon: $added ? 'success' : 'info');
    }

    public function clearRecipients(): void
    {
        $this->reset('to', 'cc', 'bcc');
    }

    protected function rules(): array
    {
        return [
            'to' => ['required', 'array', 'min:1'],
            'to.*' => ['email'],
            'cc' => ['array'],
            'cc.*' => ['email'],
            'bcc' => ['array'],
            'bcc.*' => ['email'],
            'mode' => ['in:single,individual'],
            'subject' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:200000'],
            'ctaText' => ['nullable', 'string', 'max:60', 'required_with:ctaLink'],
            'ctaLink' => ['nullable', 'url', 'max:500', 'required_with:ctaText'],
        ];
    }

    protected function messages(): array
    {
        return [
            'to.required' => 'Add at least one recipient.',
            'to.*.email' => 'One or more recipients is not a valid email address.',
            'cc.*.email' => 'One or more CC addresses is not valid.',
            'bcc.*.email' => 'One or more BCC addresses is not valid.',
            'body.required' => 'Write a message before sending.',
        ];
    }

    private function mailData(): array
    {
        return array_filter([
            'greeting' => $this->greeting,
            'cta_text' => $this->ctaText ?: null,
            'cta_link' => $this->ctaLink ?: null,
        ], fn ($v) => $v !== null);
    }

    public function preview(): void
    {
        $this->validateOnly('subject');
        $this->validateOnly('body');

        $this->previewHtml = view('mail.template', ['data' => array_merge([
            'name' => config('app.name'),
            'subject' => $this->subject,
            'body' => EmailHtml::clean($this->body),
        ], $this->mailData())])->render();
    }

    public function closePreview(): void
    {
        $this->previewHtml = null;
    }

    public function send(): void
    {
        $this->to = AdminMailer::normalise($this->to);
        $this->cc = $this->mode === 'single' ? AdminMailer::normalise($this->cc) : [];
        $this->bcc = $this->mode === 'single' ? AdminMailer::normalise($this->bcc) : [];
        $this->validate();

        $total = count($this->to) + count($this->cc) + count($this->bcc);
        if ($total > AdminMailer::MAX_RECIPIENTS) {
            $this->addError('to', 'You can send to at most ' . AdminMailer::MAX_RECIPIENTS . ' recipients at a time.');

            return;
        }

        AdminMailer::queue([
            'mailbox_id' => CurrentMailbox::id(),
            'type' => 'compose',
            'mode' => $this->mode,
            'subject' => $this->subject,
            'body' => EmailHtml::clean($this->body),
            'to' => $this->to,
            'cc' => $this->cc,
            'bcc' => $this->bcc,
            'extra' => $this->mailData(),
        ]);

        $this->reset('to', 'cc', 'bcc', 'subject', 'body', 'ctaText', 'ctaLink', 'previewHtml', 'showCopies', 'greeting');
        $this->mode = 'single';
        $this->resetPage();
        $this->dispatch('alert', text: "Sending to {$total} " . str('recipient')->plural($total) . '. Delivery status updates below.', icon: 'success');
    }

    public function openEmail(int $id): void
    {
        $this->viewing = $id;
    }

    public function closeView(): void
    {
        $this->viewing = null;
    }

    public function resend(int $id): void
    {
        $email = SentEmail::forMailbox(CurrentMailbox::id())->findOrFail($id);
        $this->to = $email->to ?? [];
        $this->cc = $email->cc ?? [];
        $this->bcc = $email->bcc ?? [];
        $this->showCopies = (bool) ($this->cc || $this->bcc);
        $this->mode = $email->mode;
        $this->subject = $email->subject;
        $this->body = $email->body;
        $this->viewing = null;
        $this->dispatch('alert', text: 'Email copied into the composer. Review it and press Send.', icon: 'info');
    }

    public function render()
    {
        $history = SentEmail::forMailbox(CurrentMailbox::id())->latest()->paginate(8, ['id', 'type', 'mode', 'subject', 'to', 'cc', 'bcc', 'recipient_count', 'sent_count', 'failed_count', 'status', 'created_at']);

        // Keep polling while anything is still being delivered.
        $pending = $history->getCollection()->contains(fn ($e) => in_array($e->status, ['queued', 'sending'], true));

        return view('livewire.admin.compose', [
            'history' => $history,
            'pending' => $pending,
            'audiences' => [
                'subscribers' => NewsLetter::count(),
                'contacts' => Contact::query()->distinct()->count('email'),
            ],
            'viewingEmail' => $this->viewing ? SentEmail::forMailbox(CurrentMailbox::id())->find($this->viewing) : null,
            'isDefaultMailbox' => CurrentMailbox::isDefault(),
            'fromAddress' => CurrentMailbox::get()?->email ?? config('mail.from.address'),
        ]);
    }
}
