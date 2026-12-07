<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HandlesEditorImages;
use App\Models\Contact;
use App\Models\Response;
use App\Services\AdminMailer;
use App\Support\EmailHtml;
use Livewire\Attributes\Url;
use Livewire\Attributes\Session;
use Livewire\Component;
use Livewire\WithPagination;

class Messages extends Component
{
    use HandlesEditorImages, WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $status = '';

    #[Url(except: 10)]
    public int $perPage = 10;

    public ?int $openId = null;

    public ?int $replyId = null;

    public string $replySubject = '';

    public string $replyBody = '';

    /** Send with the VTAPP email design, or as a plain message. Remembered for the session, shared by every composer. */
    #[Session(key: 'admin.mail_use_template')]
    public bool $useTemplate = true;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function openMessage(int $id): void
    {
        $contact = Contact::findOrFail($id);
        if ($contact->status === 'new') {
            $contact->update(['status' => 'read']);
        }
        $this->replyId = null;
        $this->openId = $id;
    }

    public function closeMessage(): void
    {
        $this->openId = null;
    }

    public function markUnread(int $id): void
    {
        Contact::whereKey($id)->update(['status' => 'new']);
        $this->openId = null;
        $this->dispatch('alert', text: 'Marked as unread.', icon: 'success');
    }

    public function openReply(int $id): void
    {
        $contact = Contact::findOrFail($id);
        if ($contact->status === 'new') {
            $contact->update(['status' => 'read']);
        }
        $this->resetValidation();
        $this->openId = null;
        $this->replyId = $id;
        $this->replySubject = str_starts_with(strtolower((string) $contact->subject), 're:') ? (string) $contact->subject : 'Re: ' . $contact->subject;
        $this->replyBody = '';
    }

    public function closeReply(): void
    {
        $this->reset('replyId', 'replySubject', 'replyBody');
        $this->resetValidation();
    }

    public function sendReply(): void
    {
        $this->validate([
            'replySubject' => 'required|string|max:200',
            'replyBody' => 'required|string|max:200000',
        ], ['replyBody.required' => 'Write a reply before sending.']);

        $contact = Contact::findOrFail($this->replyId);
        $body = EmailHtml::clean($this->replyBody);

        AdminMailer::queue([
            'type' => 'reply',
            'subject' => $this->replySubject,
            'body' => $body,
            'to' => [$contact->email],
            'extra' => ['recipient_name' => $contact->name, 'template' => $this->useTemplate],
        ]);

        Response::create([
            'email' => $contact->email,
            'contact_id' => $contact->id,
            'body' => $body,
        ]);

        $contact->update(['status' => 'replied']);

        $this->closeReply();
        $this->dispatch('alert', text: "Reply to {$contact->email} is on its way.", icon: 'success');
    }

    public function deleteMessage(int $id): void
    {
        Contact::whereKey($id)->delete();
        if ($this->openId === $id) {
            $this->openId = null;
        }
        $this->dispatch('alert', text: 'Message deleted.', icon: 'success');
    }

    public function render()
    {
        $messages = Contact::query()
            ->search($this->search)
            ->when($this->status !== '', fn ($q) => $q->where('status', $this->status))
            ->withCount('responses')
            ->latest()
            ->paginate($this->perPage);

        $counts = Contact::query()->selectRaw("COUNT(*) as total, SUM(status = 'new') as unread, SUM(status = 'replied') as replied")->first();

        return view('livewire.admin.messages', [
            'messages' => $messages,
            'counts' => $counts,
            'open' => $this->openId ? Contact::with(['responses' => fn ($q) => $q->latest()])->find($this->openId) : null,
            'replyTo' => $this->replyId ? Contact::find($this->replyId) : null,
        ]);
    }
}
