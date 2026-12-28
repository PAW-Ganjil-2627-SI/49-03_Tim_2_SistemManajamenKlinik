<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poli extends Model
{
    protected $fillable = [
        'kode_ruangan',
        'nama_poli',
        'lokasi_gedung',
        'inventaris_alat',
    ];

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'poli_id');
    }
}
