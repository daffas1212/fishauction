<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Fish extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'jenis_ikan',
        'nama',
        'ukuran',
        'deskripsi',
        'foto',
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
            'status' => 'string',
        ];
    }

    // ── Relationships ───────────────────────────────────

    public function auction(): HasOne
    {
        return $this->hasOne(Auction::class);
    }
}
