<?php

namespace Database\Seeders;

use App\Models\Auction;
use App\Models\Fish;
use Illuminate\Database\Seeder;

class AuctionSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $lelang = [
            'Koi Kohaku Premium' => [
                'harga_awal'      => 500000,
                'kelipatan_bid'   => 50000,
                'waktu_mulai'     => $now->copy()->subDays(5),
                'waktu_selesai'   => $now->copy()->subDays(2),
                'batas_bayar_jam' => 24,
                'status'          => 'selesai',
            ],
            'Louhan Kamfa Jumbo' => [
                'harga_awal'      => 1000000,
                'kelipatan_bid'   => 100000,
                'waktu_mulai'     => $now->copy()->subDays(4),
                'waktu_selesai'   => $now->copy()->subDays(1),
                'batas_bayar_jam' => 24,
                'status'          => 'selesai',
            ],
            'Koi Showa Sanshoku' => [
                'harga_awal'      => 750000,
                'kelipatan_bid'   => 50000,
                'waktu_mulai'     => $now->copy()->subDays(2),
                'waktu_selesai'   => $now->copy()->subHours(4),
                'batas_bayar_jam' => 24,
                'status'          => 'selesai',
            ],
            'Arwana Super Red' => [
                'harga_awal'      => 2000000,
                'kelipatan_bid'   => 250000,
                'waktu_mulai'     => $now->copy()->subDay(),
                'waktu_selesai'   => $now->copy()->addDays(2),
                'batas_bayar_jam' => 24,
                'status'          => 'aktif',
            ],
            'Cupang Halfmoon Blue Rim' => [
                'harga_awal'      => 150000,
                'kelipatan_bid'   => 25000,
                'waktu_mulai'     => $now->copy()->subHours(2),
                'waktu_selesai'   => $now->copy()->addDays(3),
                'batas_bayar_jam' => 24,
                'status'          => 'aktif',
            ],
            'Discus Pigeon Blood' => [
                'harga_awal'      => 1500000,
                'kelipatan_bid'   => 100000,
                'waktu_mulai'     => $now->copy()->addDays(1),
                'waktu_selesai'   => $now->copy()->addDays(4),
                'batas_bayar_jam' => 48,
                'status'          => 'terjadwal',
            ],
        ];

        foreach ($lelang as $namaIkan => $data) {
            $fish = Fish::where('nama', $namaIkan)->firstOrFail();

            Auction::firstOrCreate(
                ['fish_id' => $fish->id],
                $data + ['harga_tertinggi' => 0]
            );
        }
    }
}
