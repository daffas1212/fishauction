<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use App\Models\Fish;

class AdminDashboardController extends Controller
{
    public function index()
    {
        Auction::syncStatuses();

        $stats = [
            'ikan_tersedia'    => Fish::where('status', 'tersedia')->count(),
            'lelang_aktif'     => Auction::where('status', 'aktif')->count(),
            'lelang_terjadwal' => Auction::where('status', 'terjadwal')->count(),
            'lelang_selesai'   => Auction::where('status', 'selesai')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
