<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HandlesEditorImages;
use App\Models\NewsLetter as Subscriber;
use App\Models\SentEmail;
use App\Services\AdminMailer;
use App\Support\EmailHtml;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Newsletter extends Component
{
    use HandlesEditorImages, WithPagination;

    #[Url(except: 'subscribers')]
    public string $tab = 'subscribers';

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: 10)]
    public int $perPage = 10;

    public string $subject = '';

    public string $body = '';

    /** Optional banner image shown above the newsletter body. */
    public $image;

    public ?string $previewHtml = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function deleteSubscriber(int $id): void
    {
        Subscriber::whereKey($id)->delete();
        $this->dispatch('alert', text: 'Subscriber removed.', icon: 'success');
    }

    private function bannerUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return url('storage/' . $this->image->store('emails', 'public'));
    }

    public function preview(): void
    {
        $this->validate(['subject' => 'required|string|max:200', 'body' => 'required|string']);

        $this->previewHtml = view('mail.newsletter', ['data' => [
            'subject' => $this->subject,
            'body' => EmailHtml::clean($this->body),
            'image' => $this->image?->temporaryUrl(),
        ]])->render();
    }

    public function closePreview(): void
    {
        $this->previewHtml = null;
    }

    public function sendNewsletter(): void
    {
        $this->validate([
            'subject' => 'required|string|max:200',
            'body' => 'required|string|max:200000',
            'image' => 'nullable|image|max:4096',
        ], ['body.required' => 'Write the newsletter before sending.']);

        $emails = Subscriber::query()->pluck('email')->all();
        if (! $emails) {
            $this->addError('subject', 'There are no subscribers to send to yet.');

            return;
        }

        AdminMailer::queue([
            'type' => 'newsletter',
            'mode' => 'individual',
            'subject' => $this->subject,
            'body' => EmailHtml::clean($this->body),
            'to' => $emails,
            'extra' => array_filter(['image' => $this->bannerUrl()]),
        ]);

        $count = count($emails);
        $this->reset('subject', 'body', 'image', 'previewHtml');
        $this->dispatch('alert', text: "Newsletter is sending to {$count} " . str('subscriber')->plural($count) . '.', icon: 'success');
    }

    public function render()
    {
        $subscribers = Subscriber::query()->search($this->search)->latest()->paginate($this->perPage);

        return view('livewire.admin.newsletter', [
            'subscribers' => $subscribers,
            'total' => Subscriber::count(),
            'thisMonth' => Subscriber::where('created_at', '>=', now()->startOfMonth())->count(),
            'lastIssue' => SentEmail::where('type', 'newsletter')->latest()->first(['id', 'subject', 'status', 'sent_count', 'recipient_count', 'created_at']),
        ]);
    }
}
