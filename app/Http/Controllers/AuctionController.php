<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Fish;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AuctionController extends Controller
{
    public function index()
    {
        Auction::syncStatuses();

        $auctions = Auction::with('fish')->latest()->paginate(10);

        return view('admin.auctions.index', compact('auctions'));
    }

    public function create()
    {
        $fishes = Fish::where('status', 'tersedia')->orderBy('nama')->get();

        return view('admin.auctions.create', compact('fishes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'fish_id'         => ['required', 'integer', 'exists:fish,id'],
            'harga_awal'      => ['required', 'numeric', 'min:0'],
            'kelipatan_bid'   => ['required', 'numeric', 'min:1'],
            'waktu_mulai'     => ['required', 'date'],
            'waktu_selesai'   => ['required', 'date', 'after:waktu_mulai', 'after:now'],
            'batas_bayar_jam' => ['nullable', 'integer', 'min:1', 'max:720'],
        ]);

        $data['batas_bayar_jam'] = $data['batas_bayar_jam'] ?? 24;

        DB::transaction(function () use ($data) {
            $fish = Fish::lockForUpdate()->findOrFail($data['fish_id']);

            if ($fish->status !== 'tersedia') {
                throw ValidationException::withMessages([
                    'fish_id' => 'Ikan yang dipilih tidak tersedia untuk dilelang.',
                ]);
            }

            Auction::create([
                ...$data,
                'harga_tertinggi' => 0,
                'status'          => Carbon::parse($data['waktu_mulai'])->lte(now()) ? 'aktif' : 'terjadwal',
            ]);

            $fish->update(['status' => 'dilelang']);
        });

        return redirect()->route('admin.auctions.index')->with('success', 'Lelang berhasil dibuat.');
    }

    public function show(Auction $auction)
    {
        Auction::syncStatuses();

        $auction->refresh()->load([
            'fish',
            'pemenang',
            'transaction',
            'bids' => fn ($q) => $q->with('user')->orderByDesc('nominal')->orderByDesc('id'),
        ]);

        return view('admin.auctions.show', compact('auction'));
    }
}
