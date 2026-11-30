<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// May run late on shared hosting (cron triggers `schedule:run` every minute) — harmless, since
// expiry is always computed live from `deadline_at`, never from this job's timing.
Schedule::command('opportunities:archive-expired')->daily();
