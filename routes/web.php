<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\FishController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LelangController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ── Public / Guest ──────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/lelang/{auction}', [LelangController::class, 'show'])->name('lelang.show');

// ── Google OAuth ────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('auth/google', [GoogleController::class, 'redirect'])->name('auth.google');
    Route::get('auth/google/callback', [GoogleController::class, 'callback']);
});

// ── Authenticated (any role) ────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/pembayaran/{payment}/bukti', [TransactionController::class, 'bukti'])->name('pembayaran.bukti');
});

// ── User Dashboard (pembeli) ────────────────────────────
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/lelang/{auction}/bid', [BidController::class, 'store'])->name('bids.store');
    Route::get('/riwayat-lelang', [LelangController::class, 'riwayat'])->name('lelang.riwayat');

    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{transaction}', [TransactionController::class, 'show'])->name('transaksi.show');
    Route::post('/transaksi/{transaction}/bayar', [TransactionController::class, 'uploadBukti'])->name('transaksi.bayar');
    Route::patch('/transaksi/{transaction}/terima', [TransactionController::class, 'konfirmasiTerima'])->name('transaksi.terima');
});

// ── Admin Routes ────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('fish', FishController::class)->except(['show']);
    Route::resource('auctions', AuctionController::class)->only(['index', 'create', 'store', 'show']);

    Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [AdminTransactionController::class, 'show'])->name('transactions.show');
    Route::patch('/transactions/{transaction}/verify', [AdminTransactionController::class, 'verify'])->name('transactions.verify');
    Route::patch('/transactions/{transaction}/reject', [AdminTransactionController::class, 'reject'])->name('transactions.reject');
    Route::patch('/transactions/{transaction}/ship', [AdminTransactionController::class, 'ship'])->name('transactions.ship');
    Route::patch('/transactions/{transaction}/cancel', [AdminTransactionController::class, 'cancel'])->name('transactions.cancel');

    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
});

require __DIR__ . '/auth.php';
