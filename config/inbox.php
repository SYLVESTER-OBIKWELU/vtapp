<?php

/*
 * IMAP mailbox shown in the admin Inbox. Set these in the server's .env (never in git):
 *   IMAP_HOST=imap.hostinger.com
 *   IMAP_PORT=993
 *   IMAP_ENCRYPTION=ssl
 *   IMAP_USERNAME=hello@vtapp.com.ng
 *   IMAP_PASSWORD=...
 * Replies are sent through the normal SMTP mailer (MAIL_* settings), ideally the same mailbox.
 */
return [
    'host' => env('IMAP_HOST', 'imap.hostinger.com'),
    'port' => (int) env('IMAP_PORT', 993),
    'encryption' => env('IMAP_ENCRYPTION', 'ssl'),
    'validate_cert' => (bool) env('IMAP_VALIDATE_CERT', true),
    'username' => env('IMAP_USERNAME'),
    'password' => env('IMAP_PASSWORD'),
    'timeout' => (int) env('IMAP_TIMEOUT', 30),

    // How many of the newest messages to import per folder on the first sync,
    // and the most new messages to import per folder on each later sync.
    'initial_limit' => (int) env('IMAP_INITIAL_LIMIT', 150),
    'batch_limit' => (int) env('IMAP_BATCH_LIMIT', 200),

    // The scheduler (cron) syncs every minute. The inbox page only starts a sync
    // itself when the last one is older than this (seconds), e.g. without cron.
    'stale_after' => 180,
];
