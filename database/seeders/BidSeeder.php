<?php

namespace Database\Seeders;

use App\Models\Auction;
use App\Models\Bid;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class BidSeeder extends Seeder
{
    public function run(): void
    {
        $victor = User::where('email', 'victordoom18@fishauction.test')->firstOrFail();
        $loki   = User::where('email', 'loki@fishauction.test')->firstOrFail();

        $penawaran = [
            'Koi Kohaku Premium' => [
                [$victor, 500000, 3],
                [$loki,   550000, 10],
                [$victor, 650000, 30],
            ],
            'Louhan Kamfa Jumbo' => [
                [$victor, 1000000, 2],
                [$loki,   1100000, 9],
                [$victor, 1200000, 20],
                [$loki,   1400000, 50],
            ],
            'Koi Showa Sanshoku' => [
                [$loki,   750000, 4],
                [$victor, 800000, 12],
                [$loki,   900000, 20],
                [$victor, 1000000, 40],
            ],
            'Arwana Super Red' => [
                [$victor, 2000000, 2],
                [$loki,   2250000, 5],
                [$victor, 2500000, 9],
                [$loki,   2750000, 14],
            ],
        ];

        Model::unguarded(function () use ($penawaran) {
            foreach ($penawaran as $namaIkan => $daftarBid) {
                $auction = Auction::whereHas('fish', fn ($q) => $q->where('nama', $namaIkan))
                    ->firstOrFail();

                if ($auction->bids()->exists()) {
                    continue;
                }

                $top = null;

                foreach ($daftarBid as [$user, $nominal, $jam]) {
                    $waktu = $auction->waktu_mulai->copy()->addHours($jam);

                    $top = Bid::create([
                        'auction_id' => $auction->id,
                        'user_id'    => $user->id,
                        'nominal'    => $nominal,
                        'created_at' => $waktu,
                        'updated_at' => $waktu,
                    ]);
                }

                $auction->harga_tertinggi = $top->nominal;

                if ($auction->status === 'selesai') {
                    $auction->pemenang_id = $top->user_id;
                }

                $auction->save();
            }
        });
    }
}
