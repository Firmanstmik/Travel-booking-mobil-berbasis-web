<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// AI Driver Schedule Automation - Run every 5 minutes
Artisan::command('ai-driver:schedule-automation', function () {
    $this->call('ai-driver:schedule-automation');
})->purpose('Automatically manage AI driver activation based on work schedule')->everyFiveMinutes();

// Update Booking Status - Run every minute
Schedule::command('booking:update-status')->everyMinute();
