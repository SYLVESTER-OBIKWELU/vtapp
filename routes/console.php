<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pull new mail into the admin inbox every minute (outside web requests, so pages
// never wait on the mail server). Needs one cron entry on the server:
//   * * * * * cd /path/to/website && php artisan schedule:run >> /dev/null 2>&1
\Illuminate\Support\Facades\Schedule::command('inbox:sync')->everyMinute()->withoutOverlapping(5);

// Housekeeping (same cron entry): drop expired/revoked OAuth tokens used by the MCP
// server and expired password-reset tokens.
\Illuminate\Support\Facades\Schedule::command('passport:purge')->dailyAt('03:10')->withoutOverlapping();
\Illuminate\Support\Facades\Schedule::command('auth:clear-resets')->dailyAt('03:20')->withoutOverlapping();
