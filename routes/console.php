<?php

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

// الأمر الموجود مسبقًا
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ✅ جدولة الأوامر
return function (Schedule $schedule) {
    $schedule->command('events:fetch')
    ->dailyAt('01:00')
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/events_fetch.log'));

    $schedule->command('tickets:fetch --delay=500')
        ->dailyAt('02:10')
        ->withoutOverlapping()
        ->appendOutputTo(storage_path('logs/tickets_fetch.log'));
};
