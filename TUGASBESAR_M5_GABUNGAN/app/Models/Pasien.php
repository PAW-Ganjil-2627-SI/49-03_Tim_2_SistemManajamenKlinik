<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pasien extends Model
{
    protected $fillable = [
        'rekam_medis',
        'nama_pasien',
        'domisili',
        'kontak_darurat',
    ];
public function kunjungan(): HasMany
    {   
        return $this->hasMany(Kunjungan::class, 'pasien_id');
    }
}
