<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Auction extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'fish_id',
        'harga_awal',
        'kelipatan_bid',
        'harga_tertinggi',
        'waktu_mulai',
        'waktu_selesai',
        'batas_bayar_jam',
        'status',
        'pemenang_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga_awal'      => 'decimal:2',
            'kelipatan_bid'   => 'decimal:2',
            'harga_tertinggi' => 'decimal:2',
            'waktu_mulai'     => 'datetime',
            'waktu_selesai'   => 'datetime',
            'batas_bayar_jam' => 'integer',
            'status'          => 'string',
        ];
    }

    // ── Helpers ─────────────────────────────────────────

    /**
     * Sinkronkan lelang terjadwal yang sudah waktunya mulai menjadi aktif.
     */
    public static function syncStatuses(): void
    {
        static::where('status', 'terjadwal')
            ->where('waktu_mulai', '<=', now())
            ->where('waktu_selesai', '>', now())
            ->update(['status' => 'aktif']);
    }

    /**
     * Harga yang ditampilkan: harga tertinggi jika sudah ada bid, selain itu harga awal.
     */
    public function getHargaSekarangAttribute()
    {
        return (float) $this->harga_tertinggi > 0 ? $this->harga_tertinggi : $this->harga_awal;
    }

    // ── Relationships ───────────────────────────────────

    public function fish(): BelongsTo
    {
        return $this->belongsTo(Fish::class);
    }

    public function pemenang(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemenang_id');
    }

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class);
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }
}
