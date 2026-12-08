<?php

use App\Models\Auction;
use App\Models\Transaction;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    Auction::syncStatuses();
    Auction::closeExpired();
})->name('tutup-lelang-otomatis')->everyMinute();

Schedule::call(fn () => Transaction::markExpired())
    ->name('cek-transaksi-tenggat')
    ->everyMinute();
