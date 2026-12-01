<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use Illuminate\Console\Command;

class CekTransaksiTenggat extends Command
{
    protected $signature = 'transaksi:cek-tenggat';

    protected $description = 'Tandai transaksi menunggu pembayaran yang melewati batas waktu bayar';

    public function handle(): int
    {
        $this->info(Transaction::markExpired().' transaksi ditandai melewati tenggat.');

        return self::SUCCESS;
    }
}
