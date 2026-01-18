<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Korban extends Model
{
    use HasFactory;

    protected $table = 'tb_korban_gempa';

    protected $fillable = [
        'lokasi_id',
        'nama_korban',
        'nik',
        'umur',
        'jenis_kelamin',
        'alamat',
        'kondisi',
    ];

    
    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }
}
