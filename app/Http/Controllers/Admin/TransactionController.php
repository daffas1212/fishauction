<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        Auction::closeExpired();
        Transaction::markExpired();

        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));
        $allowedStatuses = [
            'menunggu_bayar',
            'menunggu_verifikasi',
            'diproses',
            'dikirim',
            'selesai',
            'melewati_tenggat',
            'batal',
        ];

        $query = Transaction::with(['auction.fish', 'user', 'latestPayment'])->latest();

        if ($status && in_array($status, $allowedStatuses, true)) {
            $query->where('status', $status);
        } else {
            $status = null;
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_resi', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                    ->orWhereHas('auction.fish', fn ($f) => $f->where('nama', 'like', "%{$search}%")->orWhere('jenis_ikan', 'like', "%{$search}%"));
            });
        }

        $transactions = $query->paginate(10)->withQueryString();

        $counts = [
            'menunggu_verifikasi' => Transaction::where('status', 'menunggu_verifikasi')->count(),
            'diproses'            => Transaction::where('status', 'diproses')->count(),
            'dikirim'             => Transaction::where('status', 'dikirim')->count(),
            'melewati_tenggat'    => Transaction::where('status', 'melewati_tenggat')->count(),
        ];

        return view('admin.transactions.index', compact('transactions', 'status', 'search', 'counts'));
    }

    public function show(Transaction $transaction): View
    {
        Transaction::markExpired();

        $transaction->refresh()->load([
            'auction.fish',
            'user',
            'payments' => fn ($q) => $q->latest('id'),
        ]);

        $kurirOpsi = config('fishauction.kurir_opsi', []);

        return view('admin.transactions.show', compact('transaction', 'kurirOpsi'));
    }

    public function verify(Transaction $transaction): RedirectResponse
    {
        $errorMessage = null;

        DB::transaction(function () use ($transaction, &$errorMessage) {
            $locked = Transaction::lockForUpdate()->findOrFail($transaction->id);

            if ($locked->status !== 'menunggu_verifikasi') {
                $errorMessage = 'Transaksi ini tidak dalam status menunggu verifikasi.';

                return;
            }

            $payment = $locked->payments()
                ->where('status', 'pending')
                ->whereNotNull('bukti_bayar')
                ->latest('id')
                ->first();

            if (! $payment) {
                $errorMessage = 'Bukti pembayaran tidak ditemukan untuk transaksi ini.';

                return;
            }

            $payment->update(['status' => 'valid']);
            $locked->update(['status' => 'diproses']);
        });

        if ($errorMessage) {
            return redirect()->route('admin.transactions.show', $transaction)->with('error', $errorMessage);
        }

        return redirect()->route('admin.transactions.show', $transaction)
            ->with('success', 'Pembayaran berhasil diverifikasi (Lunas). Silakan lengkapi informasi pengiriman.');
    }

    public function reject(Request $request, Transaction $transaction): RedirectResponse
    {
        $data = $request->validate([
            'alasan' => ['required', 'string', 'min:3', 'max:150'],
        ]);

        $errorMessage = null;
        $extended = false;

        DB::transaction(function () use ($transaction, $data, &$errorMessage, &$extended) {
            $locked = Transaction::lockForUpdate()->with('auction')->findOrFail($transaction->id);

            if ($locked->status !== 'menunggu_verifikasi') {
                $errorMessage = 'Transaksi ini tidak dalam status menunggu verifikasi.';

                return;
            }

            $payment = $locked->payments()
                ->where('status', 'pending')
                ->whereNotNull('bukti_bayar')
                ->latest('id')
                ->first();

            if (! $payment) {
                $errorMessage = 'Bukti pembayaran tidak ditemukan untuk transaksi ini.';

                return;
            }

            $payment->update([
                'status'            => 'ditolak',
                'metode_pembayaran' => Payment::formatMetodeWithReason($payment->metode_pembayaran, $data['alasan']),
            ]);

            $updates = ['status' => 'menunggu_bayar'];

            if ($locked->batas_waktu_bayar->lte(now())) {
                $jam = $locked->auction?->batas_bayar_jam ?: 24;
                $updates['batas_waktu_bayar'] = now()->addHours($jam);
                $extended = true;
            }

            $locked->update($updates);
        });

        if ($errorMessage) {
            return redirect()->route('admin.transactions.show', $transaction)->with('error', $errorMessage);
        }

        $msg = 'Bukti pembayaran ditolak. Pembeli dapat mengunggah ulang bukti transfer.';
        if ($extended) {
            $msg .= ' Batas waktu bayar otomatis diperpanjang agar pembeli dapat mengunggah ulang.';
        }

        return redirect()->route('admin.transactions.show', $transaction)->with('success', $msg);
    }

    public function ship(Request $request, Transaction $transaction): RedirectResponse
    {
        $data = $request->validate([
            'kurir'      => ['required', 'string', 'max:50'],
            'nomor_resi' => ['required', 'string', 'max:150'],
        ]);

        $errorMessage = null;

        DB::transaction(function () use ($transaction, $data, &$errorMessage) {
            $locked = Transaction::lockForUpdate()->findOrFail($transaction->id);

            if (! in_array($locked->status, ['diproses', 'dikirim'], true)) {
                $errorMessage = 'Informasi pengiriman hanya dapat diisi setelah pembayaran diverifikasi (lunas).';

                return;
            }

            $formattedResi = trim($data['kurir']).' - '.trim($data['nomor_resi']);

            $locked->update([
                'nomor_resi' => $formattedResi,
                'status'     => 'dikirim',
            ]);
        });

        if ($errorMessage) {
            return redirect()->route('admin.transactions.show', $transaction)->with('error', $errorMessage);
        }

        return redirect()->route('admin.transactions.show', $transaction)
            ->with('success', 'Informasi pengiriman disimpan. Status pesanan diperbarui menjadi dikirim.');
    }

    public function cancel(Transaction $transaction): RedirectResponse
    {
        Transaction::markExpired();

        $errorMessage = null;

        DB::transaction(function () use ($transaction, &$errorMessage) {
            $locked = Transaction::lockForUpdate()->with('auction.fish')->findOrFail($transaction->id);

            if ($locked->status !== 'melewati_tenggat') {
                $errorMessage = 'Hanya transaksi berstatus melewati tenggat yang dapat dibatalkan.';

                return;
            }

            $locked->update(['status' => 'batal']);
            $locked->payments()->where('status', 'pending')->update(['status' => 'expired']);

            $fish = $locked->auction?->fish;
            if ($fish && $fish->status !== 'dilelang') {
                $fish->update(['status' => 'tersedia']);
            }
        });

        if ($errorMessage) {
            return redirect()->route('admin.transactions.show', $transaction)->with('error', $errorMessage);
        }

        return redirect()->route('admin.transactions.show', $transaction)
            ->with('success', 'Transaksi melewati tenggat dibatalkan dan status ikan dikembalikan ke tersedia untuk dilelang ulang.');
    }
}
