<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use Illuminate\Http\Request;

class LelangController extends Controller
{
    public function show(Auction $auction)
    {
        Auction::syncStatuses();
        Auction::closeExpired();

        $auction->refresh()->load([
            'fish',
            'transaction',
            'bids' => fn ($q) => $q->with('user:id,name')->orderByDesc('nominal')->orderByDesc('id'),
        ]);

        $hasBid = $auction->bids->isNotEmpty();
        $minimalBid = $hasBid
            ? (float) $auction->harga_tertinggi + (float) $auction->kelipatan_bid
            : (float) $auction->harga_awal;

        return view('lelang.show', compact('auction', 'minimalBid'));
    }

    public function riwayat(Request $request)
    {
        Auction::closeExpired();

        $userId = $request->user()->id;

        $auctions = Auction::with(['fish', 'transaction'])
            ->whereHas('bids', fn ($q) => $q->where('user_id', $userId))
            ->withMax(['bids as bid_saya' => fn ($q) => $q->where('user_id', $userId)], 'nominal')
            ->latest('waktu_selesai')
            ->paginate(10);

        $auctions->getCollection()->each(function (Auction $a) use ($userId) {
            $a->posisi = match (true) {
                $a->status === 'batal'                       => 'Dibatalkan',
                $a->status === 'selesai' && $a->pemenang_id === $userId => 'Menang Lelang',
                $a->status === 'selesai'                     => 'Kalah',
                (float) $a->bid_saya >= (float) $a->harga_tertinggi => 'Memimpin',
                default                                      => 'Kalah Bid',
            };
        });

        return view('lelang.riwayat', compact('auctions'));
    }
}
