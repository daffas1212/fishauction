<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        Auction::syncStatuses();
        Auction::closeExpired();
        Transaction::markExpired();

        $validated = $request->validate([
            'tanggal_mulai'   => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        $tanggalMulai = $validated['tanggal_mulai'] ?? null;
        $tanggalSelesai = $validated['tanggal_selesai'] ?? null;

        // Query transaksi selesai untuk laporan pendapatan
        $completedQuery = Transaction::where('status', 'selesai');
        if ($tanggalMulai) {
            $completedQuery->whereDate('updated_at', '>=', $tanggalMulai);
        }
        if ($tanggalSelesai) {
            $completedQuery->whereDate('updated_at', '<=', $tanggalSelesai);
        }

        $totalPendapatan = (float) (clone $completedQuery)->sum('total');
        $jumlahTransaksiSelesai = (clone $completedQuery)->count();
        $rataRataTransaksi = $jumlahTransaksiSelesai > 0
            ? $totalPendapatan / $jumlahTransaksiSelesai
            : 0;

        $transactions = (clone $completedQuery)
            ->with(['auction.fish', 'user', 'validPayment'])
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        // Rekap lelang (berdasarkan tanggal selesai jika filter diisi)
        $auctionQuery = Auction::query();
        if ($tanggalMulai) {
            $auctionQuery->whereDate('waktu_selesai', '>=', $tanggalMulai);
        }
        if ($tanggalSelesai) {
            $auctionQuery->whereDate('waktu_selesai', '<=', $tanggalSelesai);
        }

        $rekapLelang = [
            'total'     => (clone $auctionQuery)->count(),
            'terjadwal' => (clone $auctionQuery)->where('status', 'terjadwal')->count(),
            'aktif'     => (clone $auctionQuery)->where('status', 'aktif')->count(),
            'selesai'   => (clone $auctionQuery)->where('status', 'selesai')->count(),
            'batal'     => (clone $auctionQuery)->where('status', 'batal')->count(),
        ];

        // Rekap pembayaran
        $paymentQuery = Payment::query();
        if ($tanggalMulai) {
            $paymentQuery->whereDate('updated_at', '>=', $tanggalMulai);
        }
        if ($tanggalSelesai) {
            $paymentQuery->whereDate('updated_at', '<=', $tanggalSelesai);
        }

        $rekapPembayaran = [
            'valid'   => (clone $paymentQuery)->where('status', 'valid')->count(),
            'pending' => (clone $paymentQuery)->where('status', 'pending')->count(),
            'ditolak' => (clone $paymentQuery)->where('status', 'ditolak')->count(),
            'expired' => (clone $paymentQuery)->where('status', 'expired')->count(),
        ];

        // Rekap semua status transaksi
        $txQuery = Transaction::query();
        if ($tanggalMulai) {
            $txQuery->whereDate('created_at', '>=', $tanggalMulai);
        }
        if ($tanggalSelesai) {
            $txQuery->whereDate('created_at', '<=', $tanggalSelesai);
        }

        $rekapTransaksi = [
            'menunggu_bayar'      => (clone $txQuery)->where('status', 'menunggu_bayar')->count(),
            'menunggu_verifikasi' => (clone $txQuery)->where('status', 'menunggu_verifikasi')->count(),
            'diproses'            => (clone $txQuery)->where('status', 'diproses')->count(),
            'dikirim'             => (clone $txQuery)->where('status', 'dikirim')->count(),
            'selesai'             => (clone $txQuery)->where('status', 'selesai')->count(),
            'melewati_tenggat'    => (clone $txQuery)->where('status', 'melewati_tenggat')->count(),
            'batal'               => (clone $txQuery)->where('status', 'batal')->count(),
        ];

        return view('admin.reports.index', compact(
            'transactions',
            'tanggalMulai',
            'tanggalSelesai',
            'totalPendapatan',
            'jumlahTransaksiSelesai',
            'rataRataTransaksi',
            'rekapLelang',
            'rekapPembayaran',
            'rekapTransaksi',
        ));
    }
}
