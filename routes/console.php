<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pull new mail into the admin inbox. Needs one cron entry on the server:
//   * * * * * cd /path/to/website && php artisan schedule:run >> /dev/null 2>&1
\Illuminate\Support\Facades\Schedule::command('inbox:sync')->everyFiveMinutes()->withoutOverlapping(10);
