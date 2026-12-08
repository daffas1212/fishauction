<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Fish;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $this->tutupLelangOtomatis();
        $this->cekTransaksiTenggat();

        $stats = [
            'ikan_tersedia' => Fish::where('status', 'tersedia')->count(),
            'lelang_aktif' => Auction::where('status', 'aktif')->count(),
            'lelang_terjadwal' => Auction::where('status', 'terjadwal')->count(),
            'lelang_selesai' => Auction::where('status', 'selesai')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function fishIndex(Request $request): View
    {
        $fish = Fish::latest()->paginate(10);

        $editId = old('_fish_id', $request->query('edit'));
        $editFish = $editId ? Fish::find($editId) : null;
        $openCreateModal = $request->query('modal') === 'create' || old('_modal') === 'create';

        return view('admin.fish', compact('fish', 'editFish', 'openCreateModal'));
    }

    public function fishCreate(): RedirectResponse
    {
        return redirect()->route('admin.fish.index', ['modal' => 'create']);
    }

    public function fishStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jenis_ikan' => ['required', 'string', 'max:255'],
            'nama' => ['required', 'string', 'max:255'],
            'ukuran' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('fish', 'public');
        }

        $data['status'] = 'tersedia';
        Fish::create($data);

        return redirect()->route('admin.fish.index')->with('success', 'Data ikan berhasil ditambahkan.');
    }

    public function fishEdit(Fish $fish): RedirectResponse
    {
        return redirect()->route('admin.fish.index', ['edit' => $fish->id]);
    }

    public function fishUpdate(Request $request, Fish $fish): RedirectResponse
    {
        if ($this->isFishLocked($fish)) {
            $data = $request->validate([
                'deskripsi' => ['nullable', 'string'],
            ]);
            $fish->update($data);

            return redirect()->route('admin.fish.index')
                ->with('success', 'Data inti dikunci; hanya deskripsi yang diperbarui.');
        }

        $data = $request->validate([
            'jenis_ikan' => ['required', 'string', 'max:255'],
            'nama' => ['required', 'string', 'max:255'],
            'ukuran' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('foto')) {
            $this->deleteFishPhoto($fish);
            $data['foto'] = $request->file('foto')->store('fish', 'public');
        } elseif ($request->boolean('hapus_foto')) {
            $this->deleteFishPhoto($fish);
            $data['foto'] = null;
        }

        unset($data['hapus_foto']);
        $fish->update($data);

        return redirect()->route('admin.fish.index')->with('success', 'Data ikan berhasil diperbarui.');
    }

    public function fishDestroy(Fish $fish): RedirectResponse
    {
        if ($this->isFishLocked($fish)) {
            return back()->with('error', 'Ikan berstatus dilelang atau terjual tidak boleh dihapus.');
        }

        $this->deleteFishPhoto($fish);
        $fish->delete();

        return redirect()->route('admin.fish.index')->with('success', 'Data ikan berhasil dihapus.');
    }

    public function auctionsIndex(Request $request): View
    {
        $this->tutupLelangOtomatis();

        $auctions = Auction::with('fish')->latest()->paginate(10);
        $fishes = Fish::where('status', 'tersedia')->orderBy('nama')->get();
        $openCreateModal = $request->query('modal') === 'create' || old('_modal') === 'create';

        return view('admin.auctions', compact('auctions', 'fishes', 'openCreateModal'));
    }

    public function auctionsCreate(): RedirectResponse
    {
        return redirect()->route('admin.auctions.index', ['modal' => 'create']);
    }

    public function auctionsStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'fish_id' => ['required', 'integer', 'exists:fish,id'],
            'harga_awal' => ['required', 'numeric', 'min:0'],
            'kelipatan_bid' => ['required', 'numeric', 'min:1'],
            'waktu_mulai' => ['required', 'date'],
            'waktu_selesai' => ['required', 'date', 'after:waktu_mulai', 'after:now'],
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
                'status' => Carbon::parse($data['waktu_mulai'])->lte(now()) ? 'aktif' : 'terjadwal',
            ]);

            $fish->update(['status' => 'dilelang']);
        });

        return redirect()->route('admin.auctions.index')->with('success', 'Lelang berhasil dibuat.');
    }

    public function auctionsShow(Auction $auction): View
    {
        $this->tutupLelangOtomatis();

        $auction->refresh()->load([
            'fish',
            'pemenang',
            'transaction',
            'bids' => fn ($q) => $q->with('user')->orderByDesc('nominal')->orderByDesc('id'),
        ]);

        return view('admin.auction-detail', compact('auction'));
    }

    public function transactionsIndex(Request $request): View
    {
        $this->tutupLelangOtomatis();
        $this->cekTransaksiTenggat();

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
            'diproses' => Transaction::where('status', 'diproses')->count(),
            'dikirim' => Transaction::where('status', 'dikirim')->count(),
            'melewati_tenggat' => Transaction::where('status', 'melewati_tenggat')->count(),
        ];

        return view('admin.transactions', compact('transactions', 'status', 'search', 'counts'));
    }

    public function transactionsShow(Transaction $transaction): View
    {
        $this->cekTransaksiTenggat();

        $transaction->refresh()->load([
            'auction.fish',
            'user',
            'payments' => fn ($q) => $q->latest('id'),
        ]);

        return view('admin.transaction-detail', compact('transaction'));
    }

    public function transactionsVerify(Transaction $transaction): RedirectResponse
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

    public function transactionsReject(Request $request, Transaction $transaction): RedirectResponse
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
                'status' => 'ditolak',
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

    public function transactionsShip(Request $request, Transaction $transaction): RedirectResponse
    {
        $data = $request->validate([
            'nomor_resi' => ['required', 'string', 'max:255'],
        ]);

        $errorMessage = null;

        DB::transaction(function () use ($transaction, $data, &$errorMessage) {
            $locked = Transaction::lockForUpdate()->findOrFail($transaction->id);

            if (! in_array($locked->status, ['diproses', 'dikirim'], true)) {
                $errorMessage = 'Informasi pengiriman hanya dapat diisi setelah pembayaran diverifikasi (lunas).';

                return;
            }

            $locked->update([
                'nomor_resi' => trim($data['nomor_resi']),
                'status' => 'dikirim',
            ]);
        });

        if ($errorMessage) {
            return redirect()->route('admin.transactions.show', $transaction)->with('error', $errorMessage);
        }

        return redirect()->route('admin.transactions.show', $transaction)
            ->with('success', 'Informasi pengiriman disimpan. Status pesanan diperbarui menjadi dikirim.');
    }

    public function transactionsCancel(Transaction $transaction): RedirectResponse
    {
        $this->cekTransaksiTenggat();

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

    public function reportsIndex(Request $request): View
    {
        $this->tutupLelangOtomatis();
        $this->cekTransaksiTenggat();

        $validated = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        $tanggalMulai = $validated['tanggal_mulai'] ?? null;
        $tanggalSelesai = $validated['tanggal_selesai'] ?? null;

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

        $auctionQuery = Auction::query();
        if ($tanggalMulai) {
            $auctionQuery->whereDate('waktu_selesai', '>=', $tanggalMulai);
        }
        if ($tanggalSelesai) {
            $auctionQuery->whereDate('waktu_selesai', '<=', $tanggalSelesai);
        }

        $rekapLelang = [
            'total' => (clone $auctionQuery)->count(),
            'terjadwal' => (clone $auctionQuery)->where('status', 'terjadwal')->count(),
            'aktif' => (clone $auctionQuery)->where('status', 'aktif')->count(),
            'selesai' => (clone $auctionQuery)->where('status', 'selesai')->count(),
            'batal' => (clone $auctionQuery)->where('status', 'batal')->count(),
        ];

        $paymentQuery = Payment::query();
        if ($tanggalMulai) {
            $paymentQuery->whereDate('updated_at', '>=', $tanggalMulai);
        }
        if ($tanggalSelesai) {
            $paymentQuery->whereDate('updated_at', '<=', $tanggalSelesai);
        }

        $rekapPembayaran = [
            'valid' => (clone $paymentQuery)->where('status', 'valid')->count(),
            'pending' => (clone $paymentQuery)->where('status', 'pending')->count(),
            'ditolak' => (clone $paymentQuery)->where('status', 'ditolak')->count(),
            'expired' => (clone $paymentQuery)->where('status', 'expired')->count(),
        ];

        $txQuery = Transaction::query();
        if ($tanggalMulai) {
            $txQuery->whereDate('created_at', '>=', $tanggalMulai);
        }
        if ($tanggalSelesai) {
            $txQuery->whereDate('created_at', '<=', $tanggalSelesai);
        }

        $rekapTransaksi = [
            'menunggu_bayar' => (clone $txQuery)->where('status', 'menunggu_bayar')->count(),
            'menunggu_verifikasi' => (clone $txQuery)->where('status', 'menunggu_verifikasi')->count(),
            'diproses' => (clone $txQuery)->where('status', 'diproses')->count(),
            'dikirim' => (clone $txQuery)->where('status', 'dikirim')->count(),
            'selesai' => (clone $txQuery)->where('status', 'selesai')->count(),
            'melewati_tenggat' => (clone $txQuery)->where('status', 'melewati_tenggat')->count(),
            'batal' => (clone $txQuery)->where('status', 'batal')->count(),
        ];

        return view('admin.reports', compact(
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

    private function tutupLelangOtomatis(): void
    {
        Auction::syncStatuses();
        Auction::closeExpired();
    }

    private function cekTransaksiTenggat(): void
    {
        Transaction::markExpired();
    }

    private function isFishLocked(Fish $fish): bool
    {
        return in_array($fish->status, ['dilelang', 'terjual'], true);
    }

    private function deleteFishPhoto(Fish $fish): void
    {
        if ($fish->foto) {
            Storage::disk('public')->delete($fish->foto);
        }
    }
}
