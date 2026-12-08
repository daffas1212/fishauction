<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Fish extends Model
{
    protected $fillable = [
        'jenis_ikan',
        'nama',
        'ukuran',
        'deskripsi',
        'foto',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'string',
        ];
    }

    public function auction(): HasOne
    {
        return $this->hasOne(Auction::class);
    }
}
