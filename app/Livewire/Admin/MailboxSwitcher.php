<?php

namespace App\Livewire\Admin;

use App\Models\Mailbox;
use App\Services\AdminMailer;
use App\Services\Inbox;
use App\Support\CurrentMailbox;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Throwable;

/**
 * Sidebar mailbox picker. The .env mailbox is the default; extra mailboxes can be added
 * (Hostinger by default, or any provider with custom IMAP/SMTP settings), verified by
 * signing in to both servers first, and removed.
 */
class MailboxSwitcher extends Component
{
    /** URL of the page the switcher is on, to return to after switching. */
    public string $returnUrl = '';

    public bool $adding = false;

    public string $email = '';

    public string $name = '';

    public string $password = '';

    /** Off: a Hostinger mailbox. On: the provider preset / server fields below. */
    public bool $custom = false;

    public string $provider = 'zoho';

    public string $username = '';

    public string $imapHost = '';

    public int|string $imapPort = 993;

    public string $imapEncryption = 'ssl';

    public string $smtpHost = '';

    public int|string $smtpPort = 465;

    public string $smtpEncryption = 'ssl';

    private const FORM = ['email', 'name', 'password', 'custom', 'provider', 'username', 'imapHost', 'imapPort', 'imapEncryption', 'smtpHost', 'smtpPort', 'smtpEncryption'];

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
        $this->reset(...self::FORM);
        $this->resetValidation();
        $this->applyPreset($this->provider);
        $this->adding = true;
    }

    public function closeAdd(): void
    {
        $this->reset('adding', ...self::FORM);
        $this->resetValidation();
    }

    /** Picking a provider fills in its server settings (still editable). */
    public function updatedProvider(string $value): void
    {
        $this->applyPreset($value);
        $this->resetValidation(['imapHost', 'imapPort', 'smtpHost', 'smtpPort']);
    }

    private function applyPreset(string $key): void
    {
        $preset = config("mail_providers.{$key}");
        if (! $preset) {
            return;
        }
        $this->imapHost = $preset['imap']['host'];
        $this->imapPort = $preset['imap']['port'];
        $this->imapEncryption = $preset['imap']['encryption'];
        $this->smtpHost = $preset['smtp']['host'];
        $this->smtpPort = $preset['smtp']['port'];
        $this->smtpEncryption = $preset['smtp']['encryption'];
    }

    /** Server settings to save: Hostinger's when the custom toggle is off. */
    private function servers(): array
    {
        if (! $this->custom) {
            $h = config('mail_providers.hostinger');

            return [
                'provider' => 'hostinger', 'username' => null,
                'imap_host' => $h['imap']['host'], 'imap_port' => $h['imap']['port'], 'imap_encryption' => $h['imap']['encryption'],
                'smtp_host' => $h['smtp']['host'], 'smtp_port' => $h['smtp']['port'], 'smtp_encryption' => $h['smtp']['encryption'],
            ];
        }

        return [
            'provider' => $this->provider,
            'username' => trim($this->username) ?: null,
            'imap_host' => strtolower(trim($this->imapHost)), 'imap_port' => (int) $this->imapPort, 'imap_encryption' => $this->imapEncryption,
            'smtp_host' => strtolower(trim($this->smtpHost)), 'smtp_port' => (int) $this->smtpPort, 'smtp_encryption' => $this->smtpEncryption,
        ];
    }

    public function add(): void
    {
        $this->email = strtolower(trim($this->email));
        $host = ['required', 'string', 'max:190', 'regex:/^[a-z0-9]([a-z0-9.-]*[a-z0-9])?$/i'];
        $this->validate([
            'email' => ['required', 'email', 'max:190', Rule::unique('mailboxes', 'email'), Rule::notIn(array_filter([strtolower((string) CurrentMailbox::defaultEmail())]))],
            'name' => ['nullable', 'string', 'max:80'],
            'password' => ['required', 'string', 'max:255'],
        ] + ($this->custom ? [
            'provider' => ['required', Rule::in(array_keys(config('mail_providers')))],
            'username' => ['nullable', 'string', 'max:190'],
            'imapHost' => $host,
            'imapPort' => ['required', 'integer', 'between:1,65535'],
            'imapEncryption' => ['required', Rule::in(['ssl', 'starttls', 'none'])],
            'smtpHost' => $host,
            'smtpPort' => ['required', 'integer', 'between:1,65535'],
            'smtpEncryption' => ['required', Rule::in(['ssl', 'starttls', 'none'])],
        ] : []), [
            'email.unique' => 'This mailbox has already been added.',
            'email.not_in' => 'This is already your default mailbox.',
            'imapHost.regex' => 'Enter a server name such as imap.example.com.',
            'smtpHost.regex' => 'Enter a server name such as smtp.example.com.',
        ], [
            'imapHost' => 'IMAP server', 'imapPort' => 'IMAP port',
            'smtpHost' => 'SMTP server', 'smtpPort' => 'SMTP port',
        ]);
        $servers = $this->servers();
        $login = $servers['username'] ?: $this->email;

        $key = 'mailbox-add:' . auth()->id();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('password', 'Too many attempts. Please wait a minute and try again.');

            return;
        }
        RateLimiter::hit($key, 60);

        // The details must sign in to both servers: IMAP to read mail, SMTP to send it.
        @set_time_limit(90);
        $where = $this->custom ? config("mail_providers.{$servers['provider']}.label", 'the mail server') : 'Hostinger mail';
        try {
            Inbox::testLogin($servers['imap_host'], $servers['imap_port'], $login, $this->password, $servers['imap_encryption']);
        } catch (Throwable $e) {
            $this->addError($this->custom ? 'imapHost' : 'password', $this->custom
                ? "Could not sign in to the IMAP server ({$servers['imap_host']}:{$servers['imap_port']}). Check the server, port, encryption, login and password."
                : 'Could not sign in to Hostinger mail with these details. Check the address and password, or turn on custom settings for another provider.');

            return;
        }
        try {
            AdminMailer::testSmtp($servers['smtp_host'], $servers['smtp_port'], $servers['smtp_encryption'], $login, $this->password);
        } catch (Throwable $e) {
            $this->addError($this->custom ? 'smtpHost' : 'password', "Reading mail works, but sending through {$where} failed ({$servers['smtp_host']}:{$servers['smtp_port']}). Check the SMTP settings.");

            return;
        }

        $mailbox = Mailbox::create([
            'email' => $this->email,
            'name' => trim($this->name) ?: null,
            'password' => $this->password,
            'verified_at' => now(),
        ] + $servers);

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
            'mailboxes' => Mailbox::orderBy('email')->get(['id', 'email', 'name', 'provider']),
            'providers' => config('mail_providers'),
            'current' => CurrentMailbox::get(),
            'defaultEmail' => CurrentMailbox::defaultEmail(),
        ]);
    }
}
