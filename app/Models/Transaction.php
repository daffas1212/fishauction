<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Transaction extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'auction_id',
        'user_id',
        'total',
        'alamat_pengiriman',
        'nomor_resi',
        'batas_waktu_bayar',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total'              => 'decimal:2',
            'batas_waktu_bayar'  => 'datetime',
            'status'             => 'string',
        ];
    }

    // ── Helpers ─────────────────────────────────────────

    /**
     * Tandai transaksi menunggu_bayar yang sudah melewati batas_waktu_bayar sebagai melewati_tenggat.
     */
    public static function markExpired(): int
    {
        $ids = static::where('status', 'menunggu_bayar')
            ->where('batas_waktu_bayar', '<=', now())
            ->pluck('id');

        $marked = 0;

        foreach ($ids as $id) {
            DB::transaction(function () use ($id, &$marked) {
                $transaction = static::lockForUpdate()->find($id);

                if (
                    $transaction
                    && $transaction->status === 'menunggu_bayar'
                    && $transaction->batas_waktu_bayar->lte(now())
                ) {
                    $transaction->update(['status' => 'melewati_tenggat']);
                    $transaction->payments()
                        ->where('status', 'pending')
                        ->update(['status' => 'expired']);
                    $marked++;
                }
            });
        }

        return $marked;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'menunggu_bayar'      => 'Menunggu Pembayaran',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'diproses'            => 'Lunas / Diproses',
            'dikirim'             => 'Dikirim',
            'selesai'             => 'Selesai',
            'melewati_tenggat'    => 'Melewati Tenggat',
            'batal'               => 'Dibatalkan',
            default               => ucfirst($this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'menunggu_bayar'      => 'bg-amber-100 text-amber-800',
            'menunggu_verifikasi' => 'bg-blue-100 text-blue-700',
            'diproses'            => 'bg-indigo-100 text-indigo-700',
            'dikirim'             => 'bg-purple-100 text-purple-700',
            'selesai'             => 'bg-emerald-100 text-emerald-700',
            'melewati_tenggat'    => 'bg-orange-100 text-orange-800',
            'batal'               => 'bg-red-100 text-red-700',
            default               => 'bg-gray-100 text-gray-700',
        };
    }

    public function getKurirAttribute(): ?string
    {
        if (! $this->nomor_resi || ! Str::contains($this->nomor_resi, ' - ')) {
            return null;
        }

        return Str::before($this->nomor_resi, ' - ');
    }

    public function getResiAttribute(): ?string
    {
        if (! $this->nomor_resi) {
            return null;
        }

        return Str::contains($this->nomor_resi, ' - ')
            ? Str::after($this->nomor_resi, ' - ')
            : $this->nomor_resi;
    }

    // ── Relationships ───────────────────────────────────

    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function validPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->where('status', 'valid')->latestOfMany();
    }
}
