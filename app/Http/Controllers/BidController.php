<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BidController extends Controller
{
    public function store(Request $request, Auction $auction): RedirectResponse
    {
        $user = $request->user();

        if (blank($user->no_telepon) || blank($user->alamat)) {
            return redirect()->route('profile.edit')
                ->with('error', 'Lengkapi nomor telepon dan alamat di profil sebelum memasang penawaran.');
        }

        $data = $request->validate([
            'nominal' => ['required', 'numeric', 'min:0'],
        ]);

        Auction::syncStatuses();

        DB::transaction(function () use ($auction, $user, $data) {
            $locked = Auction::lockForUpdate()->findOrFail($auction->id);

            if ($locked->status !== 'aktif' || $locked->waktu_selesai->lte(now())) {
                throw ValidationException::withMessages(['nominal' => 'Lelang sudah tidak aktif.']);
            }

            $lastBid = $locked->bids()->latest('id')->first();

            if ($lastBid && (int) $lastBid->user_id === (int) $user->id) {
                throw ValidationException::withMessages([
                    'nominal' => 'Anda tidak dapat memasang penawaran berturut-turut. Tunggu penawaran dari user lain.',
                ]);
            }

            $hasBid = $lastBid !== null;
            $minimal = $hasBid
                ? (float) $locked->harga_tertinggi + (float) $locked->kelipatan_bid
                : (float) $locked->harga_awal;

            if ((float) $data['nominal'] < $minimal) {
                throw ValidationException::withMessages([
                    'nominal' => 'Penawaran minimal Rp '.number_format($minimal, 0, ',', '.').'.',
                ]);
            }

            $locked->bids()->create([
                'user_id' => $user->id,
                'nominal' => $data['nominal'],
            ]);

            $locked->update(['harga_tertinggi' => $data['nominal']]);
        });

        return redirect()->route('lelang.show', $auction)->with('success', 'Penawaran berhasil dipasang.');
    }
}
