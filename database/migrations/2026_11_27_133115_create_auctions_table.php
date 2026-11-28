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
        Schema::create('auctions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fish_id')->constrained('fish')->cascadeOnDelete();
            $table->decimal('harga_awal', 15, 2);
            $table->decimal('kelipatan_bid', 15, 2);
            $table->decimal('harga_tertinggi', 15, 2)->default(0);
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai');
            $table->unsignedInteger('batas_bayar_jam')->default(24);
            $table->enum('status', ['terjadwal', 'aktif', 'selesai', 'batal'])->default('terjadwal');
            $table->foreignId('pemenang_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auctions');
    }
};
