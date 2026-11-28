<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('auction_id')->constrained('auctions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('total', 15, 2);
            $table->text('alamat_pengiriman')->nullable();
            $table->string('nomor_resi')->nullable();
            $table->dateTime('batas_waktu_bayar');
            $table->enum('status', [
                'menunggu_bayar',
                'menunggu_verifikasi',
                'diproses',
                'dikirim',
                'selesai',
                'melewati_tenggat',
                'batal',
            ])->default('menunggu_bayar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
