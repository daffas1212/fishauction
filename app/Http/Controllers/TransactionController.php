<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $this->tutupLelangOtomatis();
        $this->cekTransaksiTenggat();

        $status = $request->query('status');
        $allowedStatuses = [
            'menunggu_bayar',
            'menunggu_verifikasi',
            'diproses',
            'dikirim',
            'selesai',
            'melewati_tenggat',
            'batal',
        ];

        $query = $request->user()
            ->transactions()
            ->with(['auction.fish', 'latestPayment'])
            ->latest();

        if ($status && in_array($status, $allowedStatuses, true)) {
            $query->where('status', $status);
        } else {
            $status = null;
        }

        $transactions = $query->paginate(10)->withQueryString();

        return view('user.transaksi', compact('transactions', 'status'));
    }

    public function show(Request $request, Transaction $transaction): View
    {
        abort_unless($transaction->user_id === $request->user()->id, 403);

        $this->cekTransaksiTenggat();

        $transaction->refresh()->load([
            'auction.fish',
            'payments' => fn ($q) => $q->latest('id'),
        ]);

        $rekening = config('fishauction.rekening', []);

        return view('user.transaksi-detail', compact('transaction', 'rekening'));
    }

    public function uploadBukti(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_unless($transaction->user_id === $request->user()->id, 403);

        $this->cekTransaksiTenggat();

        $allowedMethods = array_map(
            fn (array $rek) => 'Transfer '.$rek['bank'],
            config('fishauction.rekening', [])
        );

        $data = $request->validate([
            'metode_pembayaran' => ['required', 'string', 'max:100', Rule::in($allowedMethods)],
            'alamat_pengiriman' => ['required', 'string', 'max:1000'],
            'bukti_bayar' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $errorMessage = null;
        $storedPath = null;

        DB::transaction(function () use ($request, $transaction, $data, &$errorMessage, &$storedPath) {
            $locked = Transaction::lockForUpdate()->findOrFail($transaction->id);

            if ($locked->status === 'menunggu_bayar' && $locked->batas_waktu_bayar->lte(now())) {
                $locked->update(['status' => 'melewati_tenggat']);
                $locked->payments()->where('status', 'pending')->update(['status' => 'expired']);
                $errorMessage = 'Batas waktu pembayaran telah berakhir. Transaksi ditandai melewati tenggat.';

                return;
            }

            if ($locked->status !== 'menunggu_bayar') {
                $errorMessage = 'Bukti pembayaran hanya dapat diunggah saat transaksi berstatus menunggu pembayaran.';

                return;
            }

            $storedPath = $request->file('bukti_bayar')->store('bukti-bayar', 'local');

            $emptyPending = $locked->payments()
                ->where('status', 'pending')
                ->whereNull('bukti_bayar')
                ->first();

            if ($emptyPending) {
                $emptyPending->update([
                    'metode_pembayaran' => $data['metode_pembayaran'],
                    'bukti_bayar' => $storedPath,
                    'status' => 'pending',
                    'dibayar_pada' => now(),
                ]);
            } else {
                $locked->payments()->create([
                    'metode_pembayaran' => $data['metode_pembayaran'],
                    'bukti_bayar' => $storedPath,
                    'status' => 'pending',
                    'dibayar_pada' => now(),
                ]);
            }

            $locked->update([
                'alamat_pengiriman' => $data['alamat_pengiriman'],
                'status' => 'menunggu_verifikasi',
            ]);
        });

        if ($errorMessage) {
            return redirect()->route('transaksi.show', $transaction)->with('error', $errorMessage);
        }

        return redirect()->route('transaksi.show', $transaction)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }

    public function konfirmasiTerima(Request $request, Transaction $transaction): RedirectResponse
    {
        abort_unless($transaction->user_id === $request->user()->id, 403);

        $errorMessage = null;

        DB::transaction(function () use ($transaction, &$errorMessage) {
            $locked = Transaction::lockForUpdate()->findOrFail($transaction->id);

            if ($locked->status !== 'dikirim') {
                $errorMessage = 'Konfirmasi penerimaan hanya dapat dilakukan saat pesanan sudah dikirim.';

                return;
            }

            $locked->update(['status' => 'selesai']);
        });

        if ($errorMessage) {
            return redirect()->route('transaksi.show', $transaction)->with('error', $errorMessage);
        }

        return redirect()->route('transaksi.show', $transaction)
            ->with('success', 'Pesanan berhasil dikonfirmasi diterima. Transaksi selesai!');
    }

    public function bukti(Request $request, Payment $payment): StreamedResponse
    {
        $payment->loadMissing('transaction');
        $user = $request->user();

        abort_unless($user->isAdmin() || $payment->transaction->user_id === $user->id, 403);
        abort_unless($payment->bukti_bayar && Storage::disk('local')->exists($payment->bukti_bayar), 404);

        return Storage::disk('local')->response($payment->bukti_bayar);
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
