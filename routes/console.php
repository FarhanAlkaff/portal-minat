<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Cadangan otomatis harian basis data & berkas unggahan pukul 02:00 WIB
Schedule::command('pormin:backup --keep=14')->dailyAt('02:00');
