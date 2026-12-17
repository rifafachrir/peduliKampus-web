<?php

use App\Models\LaporanBarang;
use Illuminate\Foundation\DevCommands;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('model:prune', ['--model' => [LaporanBarang::class]])
    ->everyMinute()
    ->withoutOverlapping(10);

Schedule::command('laporan:kirim-notifikasi-terlambat')
    ->daily()
    ->withoutOverlapping();
DevCommands::artisan('schedule:work --no-interaction', 'scheduler');
