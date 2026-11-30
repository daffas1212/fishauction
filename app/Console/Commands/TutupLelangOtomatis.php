<?php

namespace App\Console\Commands;

use App\Models\Auction;
use Illuminate\Console\Command;

class TutupLelangOtomatis extends Command
{
    protected $signature = 'lelang:tutup-otomatis';

    protected $description = 'Tutup lelang yang sudah melewati waktu selesai dan tentukan pemenangnya';

    public function handle(): int
    {
        $this->info(Auction::closeExpired().' lelang ditutup.');

        return self::SUCCESS;
    }
}
