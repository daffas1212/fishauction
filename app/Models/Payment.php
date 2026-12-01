<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Payment extends Model
{
    public const REJECTION_SEPARATOR = ' | Ditolak: ';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'transaction_id',
        'metode_pembayaran',
        'bukti_bayar',
        'status',
        'dibayar_pada',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dibayar_pada' => 'datetime',
            'status'       => 'string',
        ];
    }

    // ── Helpers ─────────────────────────────────────────

    public function getMetodeNamaAttribute(): ?string
    {
        if (! $this->metode_pembayaran) {
            return null;
        }

        return Str::before($this->metode_pembayaran, self::REJECTION_SEPARATOR);
    }

    public function getAlasanTolakAttribute(): ?string
    {
        if (! $this->metode_pembayaran || ! Str::contains($this->metode_pembayaran, self::REJECTION_SEPARATOR)) {
            return null;
        }

        return Str::after($this->metode_pembayaran, self::REJECTION_SEPARATOR);
    }

    public static function formatMetodeWithReason(?string $metode, string $alasan): string
    {
        $base = Str::limit(trim($metode ? Str::before($metode, self::REJECTION_SEPARATOR) : 'Transfer Bank'), 60, '');
        $cleanReason = trim(preg_replace('/\s+/', ' ', $alasan));

        return Str::limit($base.self::REJECTION_SEPARATOR.$cleanReason, 255, '');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Verifikasi',
            'valid'   => 'Valid / Lunas',
            'ditolak' => 'Ditolak',
            'expired' => 'Kedaluwarsa',
            default   => ucfirst($this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-amber-100 text-amber-800',
            'valid'   => 'bg-emerald-100 text-emerald-700',
            'ditolak' => 'bg-red-100 text-red-700',
            'expired' => 'bg-gray-200 text-gray-700',
            default   => 'bg-gray-100 text-gray-700',
        };
    }

    // ── Relationships ───────────────────────────────────

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }
}
