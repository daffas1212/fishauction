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
