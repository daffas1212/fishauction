<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\FishController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LelangController;
use App\Http\Controllers\ProfileController;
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
});

// ── User Dashboard (pembeli) ────────────────────────────
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/lelang/{auction}/bid', [BidController::class, 'store'])->name('bids.store');
    Route::get('/riwayat-lelang', [LelangController::class, 'riwayat'])->name('lelang.riwayat');
});

// ── Admin Routes ────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('fish', FishController::class)->except(['show']);
    Route::resource('auctions', AuctionController::class)->only(['index', 'create', 'store', 'show']);
});

require __DIR__ . '/auth.php';
