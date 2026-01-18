<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    use HasFactory;

    protected $table = 'tb_lokasi_gempa';

    protected $fillable = [
        'nama_lokasi',
        'desa',
        'kecamatan',
        'tanggal_gempa',
        'Magnitudo',
    ];
}
