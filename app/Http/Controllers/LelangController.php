<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LelangController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->user()?->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $this->tutupLelangOtomatis();

        $auctions = Auction::with('fish')
            ->whereIn('status', ['aktif', 'terjadwal'])
            ->where('waktu_selesai', '>', now())
            ->orderByRaw("status = 'aktif' desc")
            ->orderBy('waktu_selesai')
            ->get();

        return view('user.katalog', compact('auctions'));
    }

    public function show(Auction $auction): View
    {
        $this->tutupLelangOtomatis();
        $this->cekTransaksiTenggat();

        $auction->refresh()->load([
            'fish',
            'transaction',
            'bids' => fn ($q) => $q->with('user:id,name')->orderByDesc('nominal')->orderByDesc('id'),
        ]);

        $hasBid = $auction->bids->isNotEmpty();
        $minimalBid = $hasBid
            ? (float) $auction->harga_tertinggi + (float) $auction->kelipatan_bid
            : (float) $auction->harga_awal;

        return view('user.lelang-detail', compact('auction', 'minimalBid'));
    }

    public function storeBid(Request $request, Auction $auction): RedirectResponse
    {
        $user = $request->user();

        if (blank($user->no_telepon) || blank($user->alamat)) {
            return redirect()->route('profile.edit')
                ->with('error', 'Lengkapi nomor telepon dan alamat di profil sebelum memasang penawaran.');
        }

        $data = $request->validate([
            'nominal' => ['required', 'numeric', 'min:0'],
        ]);

        $this->tutupLelangOtomatis();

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

    public function riwayat(Request $request): View
    {
        $this->tutupLelangOtomatis();
        $this->cekTransaksiTenggat();

        $userId = $request->user()->id;

        $auctions = Auction::with(['fish', 'transaction'])
            ->whereHas('bids', fn ($q) => $q->where('user_id', $userId))
            ->withMax(['bids as bid_saya' => fn ($q) => $q->where('user_id', $userId)], 'nominal')
            ->latest('waktu_selesai')
            ->paginate(10);

        $auctions->getCollection()->each(function (Auction $a) use ($userId) {
            $a->posisi = match (true) {
                $a->status === 'batal' => 'Dibatalkan',
                $a->status === 'selesai' && $a->pemenang_id === $userId => 'Menang Lelang',
                $a->status === 'selesai' => 'Kalah',
                (float) $a->bid_saya >= (float) $a->harga_tertinggi => 'Memimpin',
                default => 'Kalah Bid',
            };
        });

        return view('user.riwayat', compact('auctions'));
    }

    private function tutupLelangOtomatis(): void
    {
        Auction::syncStatuses();
        Auction::closeExpired();
    }

    private function cekTransaksiTenggat(): void
    {
        Transaction::markExpired();
    }
}
