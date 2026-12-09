<?php

namespace Database\Seeders;

use App\Models\Auction;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $skenario = [
            'Koi Kohaku Premium' => [
                'status'      => 'selesai',
                'nomor_resi'  => 'JNE0012345678',
                'pembayaran'  => 'valid',
                'jam_update'  => 30,
            ],
            'Louhan Kamfa Jumbo' => [
                'status'      => 'dikirim',
                'nomor_resi'  => 'JNT0098765432',
                'pembayaran'  => 'valid',
                'jam_update'  => 8,
            ],
            'Koi Showa Sanshoku' => [
                'status'      => 'menunggu_bayar',
                'nomor_resi'  => null,
                'pembayaran'  => 'pending',
                'jam_update'  => 0,
            ],
        ];

        Model::unguarded(function () use ($skenario) {
            foreach ($skenario as $namaIkan => $s) {
                $auction = Auction::with('pemenang')
                    ->whereHas('fish', fn ($q) => $q->where('nama', $namaIkan))
                    ->firstOrFail();

                if ($auction->transaction()->exists()) {
                    continue;
                }

                $dibuat = $auction->waktu_selesai->copy();
                $diubah = $dibuat->copy()->addHours($s['jam_update']);
                $dibayar = $dibuat->copy()->addHours(3);
                $sudahBayar = $s['pembayaran'] === 'valid';

                $transaction = Transaction::create([
                    'auction_id'        => $auction->id,
                    'user_id'           => $auction->pemenang_id,
                    'total'             => $auction->harga_tertinggi,
                    'alamat_pengiriman' => $sudahBayar ? $auction->pemenang->alamat : null,
                    'nomor_resi'        => $s['nomor_resi'],
                    'batas_waktu_bayar' => $dibuat->copy()->addHours($auction->batas_bayar_jam),
                    'status'            => $s['status'],
                    'created_at'        => $dibuat,
                    'updated_at'        => $diubah,
                ]);

                $payment = [
                    'transaction_id' => $transaction->id,
                    'status'         => $s['pembayaran'],
                    'created_at'     => $dibuat,
                    'updated_at'     => $diubah,
                ];

                if ($sudahBayar) {
                    $payment['metode_pembayaran'] = 'Transfer Bank BCA';
                    $payment['dibayar_pada']      = $dibayar;
                }

                Payment::create($payment);
            }
        });
    }
}
