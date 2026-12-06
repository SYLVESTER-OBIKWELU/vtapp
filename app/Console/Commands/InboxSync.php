<?php

namespace App\Console\Commands;

use App\Services\Inbox;
use Illuminate\Console\Command;
use Throwable;

class InboxSync extends Command
{
    protected $signature = 'inbox:sync';

    protected $description = 'Import new mail from the IMAP mailbox into the admin inbox';

    public function handle(Inbox $inbox): int
    {
        if (! Inbox::configured()) {
            $this->warn('Inbox not configured: set IMAP_USERNAME and IMAP_PASSWORD in .env.');

            return self::SUCCESS;
        }

        try {
            foreach ($inbox->sync() as $folder => $count) {
                $this->line(sprintf('%-6s %d new', $folder, $count));
            }
        } catch (Throwable $e) {
            $this->error('Inbox sync failed: ' . $e->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
