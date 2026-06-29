<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule SNMP polling every minute
Schedule::command('snmp:poll')
    ->everyMinute()
    ->withoutOverlapping()
    ->runInBackground();
