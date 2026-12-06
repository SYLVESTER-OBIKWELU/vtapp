<?php

namespace App\Livewire\Admin;

use App\Models\InboxFolder;
use App\Models\InboxMessage;
use App\Services\Inbox as InboxService;
use App\Support\CurrentMailbox;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Admin Inbox: folders, search and the conversation list. The reader is the
 * InboxReader child component; rows open it in the browser without reloading the list.
 */
#[Layout('components.layouts.app')]
#[Title('Inbox')]
class Inbox extends Component
{
    use WithPagination;

    #[Url(except: 'inbox')]
    public string $folder = 'inbox';

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: false)]
    public bool $unreadOnly = false;

    /** Conversation open when the page loads (?m=); later changes happen in the browser. */
    #[Url(as: 'm', except: null)]
    public ?int $openId = null;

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
            $this->dispatch('close-conversation')->to(InboxReader::class);
            $this->dispatch('conversation-closed');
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

            return;
        }
        $this->skipRender();
    }

    /** Fingerprint of the mailbox's local copy, to skip re-rendering when nothing changed. */
    public string $listVersion = '';

    private function listFingerprint(): string
    {
        $row = InboxFolder::forMailbox(CurrentMailbox::id())
            ->selectRaw('MAX(synced_at) as s, SUM(total) as t, SUM(unread) as u, MAX(updated_at) as m')->first();

        return md5(json_encode($row?->only(['s', 't', 'u', 'm'])));
    }

    /**
     * Periodic check from the page: the scheduler keeps the local copy fresh, so this
     * only re-renders the list when the copy changed (and starts a sync only as a
     * fallback when the scheduler has not run for a while).
     */
    public function refreshList(): void
    {
        $fingerprint = $this->listFingerprint();
        if ($fingerprint === $this->listVersion) {
            $this->syncIfStale(); // renders only if it actually starts a sync

            return;
        }
        $this->listVersion = $fingerprint;
    }

    /** The reader changed read state: refresh the list (dots and folder counts). */
    #[On('inbox-counts-changed')]
    public function refreshCounts(): void
    {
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
        if (! $this->watchingSync) {
            $this->skipRender();
        }
    }


    /** Called by the short poll while a sync is running. */
    public function checkSync(): void
    {
        if (InboxService::syncing(CurrentMailbox::id())) {
            $this->skipRender(); // nothing changed yet: keep the poll cheap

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


    public function deleteDraft(int $id): void
    {
        $draft = $this->findMessage($id);
        if ($draft->folder->key !== 'drafts') {
            return;
        }
        InboxService::forFolder($draft->folder)->deleteMessage($draft);
        $this->dispatch('alert', text: 'Draft deleted.', icon: 'success');
    }


    public function render()
    {
        $this->listVersion = $this->listFingerprint();
        $folders = InboxFolder::forMailbox(CurrentMailbox::id())->get()->keyBy('key');
        $current = $folders->get($this->folder);

        // One row per conversation (Drafts stay one row per draft), newest activity first.
        $threads = $current
            ? $current->messages()
                ->search($this->search)
                ->when($this->unreadOnly, fn ($q) => $q->where('seen', false))
                ->selectRaw(($this->folder === 'drafts' ? "CONCAT('m', id)" : "COALESCE(thread_id, CONCAT('m', id))") . ' as thread_key, MAX(sent_at) as last_at, MAX(id) as last_id, COUNT(*) as in_folder, SUM(seen = 0) as unread')
                ->groupBy('thread_key')
                ->orderByDesc('last_at')
                ->paginate(25)
            : InboxMessage::query()->whereRaw('1 = 0')->paginate(25);

        $latest = InboxMessage::whereIn('id', $threads->pluck('last_id'))
            ->get(['id', 'inbox_folder_id', 'uid', 'thread_id', 'from_name', 'from_email', 'to', 'subject', 'snippet', 'attachments', 'seen', 'flagged', 'answered', 'sent_at'])
            ->keyBy('id');

        // Conversation size and participants across Inbox, Sent, Spam (not Trash/Drafts).
        $threadIds = $latest->pluck('thread_id')->filter()->unique()->values();
        $mine = strtolower((string) CurrentMailbox::email());
        $threadInfo = $threadIds->isEmpty() ? collect() : InboxMessage::query()
            ->whereIn('thread_id', $threadIds)
            ->whereHas('folder', fn ($q) => $q->forMailbox(CurrentMailbox::id())->whereNotIn('key', ['trash', 'drafts']))
            ->get(['thread_id', 'from_name', 'from_email', 'sent_at'])
            ->groupBy('thread_id')
            ->map(fn ($items) => [
                'count' => $items->count(),
                'people' => $items->sortBy('sent_at')->map(fn ($m) => strtolower((string) $m->from_email) === $mine ? 'me' : (\Illuminate\Support\Str::before($m->from_name ?: $m->from_email, ' ') ?: $m->from_email))
                    ->unique()->values()->take(3)->implode(', '),
            ]);


        return view('livewire.admin.inbox', [
            'configured' => InboxService::configured(CurrentMailbox::get()),
            'mailboxEmail' => CurrentMailbox::email(),
            'folders' => $folders,
            'current' => $current,
            'threads' => $threads,
            'latest' => $latest,
            'threadInfo' => $threadInfo,

            'lastSync' => $folders->max('synced_at'),
            'syncing' => $this->watchingSync || InboxService::syncing(CurrentMailbox::id()),
        ]);
    }
}
