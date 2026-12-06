<?php

namespace App\Livewire\Admin;

use App\Models\Mailbox;
use App\Services\Inbox;
use App\Support\CurrentMailbox;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Throwable;

/**
 * Sidebar mailbox picker. The .env mailbox is the default; extra Hostinger mailboxes
 * can be added (verified by signing in to Hostinger mail first) and removed.
 */
class MailboxSwitcher extends Component
{
    /** URL of the page the switcher is on, to return to after switching. */
    public string $returnUrl = '';

    public bool $adding = false;

    public string $email = '';

    public string $name = '';

    public string $password = '';

    public function mount(?string $returnUrl = null): void
    {
        $this->returnUrl = $returnUrl ?: route('admin.inbox');
    }

    public function select(?int $id = null): void
    {
        if ($id && ! Mailbox::whereKey($id)->exists()) {
            return;
        }
        CurrentMailbox::set($id);

        // Website-only pages are hidden for other mailboxes, so go to the Inbox from those.
        $websitePages = [route('messages'), route('responses'), route('newsletter')];
        $target = $id && in_array(strtok($this->returnUrl, '?'), $websitePages, true) ? route('admin.inbox') : $this->returnUrl;

        $this->redirect($target, navigate: true);
    }

    public function openAdd(): void
    {
        $this->reset('email', 'name', 'password');
        $this->resetValidation();
        $this->adding = true;
    }

    public function closeAdd(): void
    {
        $this->reset('adding', 'email', 'name', 'password');
        $this->resetValidation();
    }

    public function add(): void
    {
        $this->email = strtolower(trim($this->email));
        $this->validate([
            'email' => ['required', 'email', 'max:190', Rule::unique('mailboxes', 'email'), Rule::notIn(array_filter([strtolower((string) CurrentMailbox::defaultEmail())]))],
            'name' => ['nullable', 'string', 'max:80'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'email.unique' => 'This mailbox has already been added.',
            'email.not_in' => 'This is already your default mailbox.',
        ]);

        $key = 'mailbox-add:' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('password', 'Too many attempts. Please wait a minute and try again.');

            return;
        }
        RateLimiter::hit($key, 60);

        // Only real Hostinger mailboxes: the details must sign in to Hostinger mail.
        try {
            @set_time_limit(60);
            Inbox::testLogin('imap.hostinger.com', 993, $this->email, $this->password);
        } catch (Throwable $e) {
            $this->addError('password', 'Could not sign in to Hostinger mail with these details. Check the address and password (it must be a mailbox hosted on Hostinger).');

            return;
        }

        $mailbox = Mailbox::create([
            'email' => $this->email,
            'name' => trim($this->name) ?: null,
            'password' => $this->password,
            'verified_at' => now(),
        ]);

        RateLimiter::clear($key);
        $this->closeAdd();
        Inbox::syncInBackground($mailbox);
        $this->dispatch('alert', text: "{$mailbox->email} added. Switching to it now.", icon: 'success');
        $this->select($mailbox->id);
    }

    public function remove(int $id): void
    {
        $mailbox = Mailbox::find($id);
        if (! $mailbox) {
            return;
        }
        $wasCurrent = CurrentMailbox::id() === $mailbox->id;
        $mailbox->delete(); // its synced folders and messages go with it

        $this->dispatch('alert', text: "{$mailbox->email} removed.", icon: 'success');
        if ($wasCurrent) {
            $this->select(null);
        }
    }

    public function render()
    {
        return view('livewire.admin.mailbox-switcher', [
            'mailboxes' => Mailbox::orderBy('email')->get(['id', 'email', 'name']),
            'current' => CurrentMailbox::get(),
            'defaultEmail' => CurrentMailbox::defaultEmail(),
        ]);
    }
}
