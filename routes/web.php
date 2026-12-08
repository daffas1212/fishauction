<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LelangController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LelangController::class, 'index'])->name('home');
Route::get('/lelang/{auction}', [LelangController::class, 'show'])->name('lelang.show');

Route::middleware('guest')->group(function () {
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);

    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);

    Route::get('forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('reset-password', [AuthController::class, 'resetPassword'])->name('password.store');

    Route::get('auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('auth/google/callback', [AuthController::class, 'handleGoogleCallback']);
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', [AuthController::class, 'verifyEmailNotice'])->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', [AuthController::class, 'verifyEmail'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('email/verification-notification', [AuthController::class, 'sendVerificationEmail'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [AuthController::class, 'showConfirmPassword'])->name('password.confirm');
    Route::post('confirm-password', [AuthController::class, 'confirmPassword']);

    Route::put('password', [AuthController::class, 'updatePassword'])->name('password.update');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::patch('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::delete('/profile', [AuthController::class, 'destroyProfile'])->name('profile.destroy');
    Route::get('/pembayaran/{payment}/bukti', [TransactionController::class, 'bukti'])->name('pembayaran.bukti');
});

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::post('/lelang/{auction}/bid', [LelangController::class, 'storeBid'])->name('bids.store');
    Route::get('/riwayat-lelang', [LelangController::class, 'riwayat'])->name('lelang.riwayat');

    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{transaction}', [TransactionController::class, 'show'])->name('transaksi.show');
    Route::post('/transaksi/{transaction}/bayar', [TransactionController::class, 'uploadBukti'])->name('transaksi.bayar');
    Route::patch('/transaksi/{transaction}/terima', [TransactionController::class, 'konfirmasiTerima'])->name('transaksi.terima');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/fish', [AdminController::class, 'fishIndex'])->name('fish.index');
    Route::get('/fish/create', [AdminController::class, 'fishCreate'])->name('fish.create');
    Route::post('/fish', [AdminController::class, 'fishStore'])->name('fish.store');
    Route::get('/fish/{fish}/edit', [AdminController::class, 'fishEdit'])->name('fish.edit');
    Route::match(['put', 'patch'], '/fish/{fish}', [AdminController::class, 'fishUpdate'])->name('fish.update');
    Route::delete('/fish/{fish}', [AdminController::class, 'fishDestroy'])->name('fish.destroy');

    Route::get('/auctions', [AdminController::class, 'auctionsIndex'])->name('auctions.index');
    Route::get('/auctions/create', [AdminController::class, 'auctionsCreate'])->name('auctions.create');
    Route::post('/auctions', [AdminController::class, 'auctionsStore'])->name('auctions.store');
    Route::get('/auctions/{auction}', [AdminController::class, 'auctionsShow'])->name('auctions.show');

    Route::get('/transactions', [AdminController::class, 'transactionsIndex'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [AdminController::class, 'transactionsShow'])->name('transactions.show');
    Route::patch('/transactions/{transaction}/verify', [AdminController::class, 'transactionsVerify'])->name('transactions.verify');
    Route::patch('/transactions/{transaction}/reject', [AdminController::class, 'transactionsReject'])->name('transactions.reject');
    Route::patch('/transactions/{transaction}/ship', [AdminController::class, 'transactionsShip'])->name('transactions.ship');
    Route::patch('/transactions/{transaction}/cancel', [AdminController::class, 'transactionsCancel'])->name('transactions.cancel');

    Route::get('/laporan', [AdminController::class, 'reportsIndex'])->name('laporan.index');
});
