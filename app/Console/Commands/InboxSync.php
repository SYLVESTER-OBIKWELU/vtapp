<?php

namespace App\Console\Commands;

use App\Models\Mailbox;
use App\Services\Inbox;
use Illuminate\Console\Command;
use Throwable;

class InboxSync extends Command
{
    protected $signature = 'inbox:sync';

    protected $description = 'Import new mail into the admin inbox for the default mailbox and every added mailbox';

    public function handle(): int
    {
        $mailboxes = collect([null])->merge(Mailbox::all());
        $failed = false;

        foreach ($mailboxes as $mailbox) {
            $label = $mailbox?->email ?? (config('inbox.username') ?: 'default mailbox');
            if (! Inbox::configured($mailbox)) {
                $this->warn("{$label}: not configured, skipped.");

                continue;
            }
            try {
                $result = Inbox::for($mailbox)->sync();
                $this->line(sprintf('%s: %d new (%s)', $label, array_sum($result), collect($result)->map(fn ($n, $k) => "{$k} {$n}")->implode(', ')));
            } catch (Throwable $e) {
                $failed = true;
                $this->error("{$label}: sync failed: " . $e->getMessage());
            }
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
