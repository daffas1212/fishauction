<?php

namespace App\Http\Controllers;

use App\Models\Auction;

class HomeController extends Controller
{
    public function index()
    {
        Auction::syncStatuses();

        $auctions = Auction::with('fish')
            ->whereIn('status', ['aktif', 'terjadwal'])
            ->where('waktu_selesai', '>', now())
            ->orderByRaw("status = 'aktif' desc")
            ->orderBy('waktu_selesai')
            ->get();

        return view('welcome', compact('auctions'));
    }
}
