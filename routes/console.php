<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Contoh bawaan (optional)
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Tampilkan kata inspiratif');

// Jadwal mingguan untuk update tunggakan
Schedule::command('tunggakan:update')->everyMinute();
