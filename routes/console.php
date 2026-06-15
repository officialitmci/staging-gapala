<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command("inspire", function () {
    $this->comment(Inspiring::quote());
})->purpose("Display an inspiring quote");

Schedule::command('app:jatuh-tempo-scheduler')->dailyAt('01:00');
Schedule::command('app:tenggang-scheduler')->dailyAt('01:00');
Schedule::command('app:gold-schema-interest-rate-scheduler')->dailyAt('01:00');
Schedule::command('auction:generate')->dailyAt('01:00');
Schedule::command('app:release-kelebihan-nasabah')->dailyAt('01:00');
Schedule::command('app:update-customer-kualitas')->dailyAt('01:00');
