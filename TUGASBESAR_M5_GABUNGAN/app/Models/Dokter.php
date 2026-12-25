<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    use HasFactory;

   protected $fillable = [
    'nama_dokter',
    'no_sip',
    'spesialisasi',
    'no_telepon',
];

protected $hidden = ['no_sip'];
}