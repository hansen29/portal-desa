<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penduduk extends Model
{
    protected $fillable = ['nik', 'nama', 'jenis_kelamin', 'alamat', 'no_hp'];

    public function surats(): HasMany
    {
        return $this->hasMany(Surat::class);
    }

    public function pengaduans(): HasMany
    {
        return $this->hasMany(Pengaduan::class);
    }
}