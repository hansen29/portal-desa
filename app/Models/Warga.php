<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warga extends Model
{
    protected $fillable = [
        'nik',
        'nama',
        'alamat',
        'no_hp',
    ];

    public function laporans(): HasMany
    {
        return $this->hasMany(Laporan::class);
    }
}