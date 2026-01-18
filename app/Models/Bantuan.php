<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bantuan extends Model
{
    use HasFactory;

    protected $table = 'tb_bantuan';

    protected $fillable = [
        'korban_id',
        'jenis_bantuan',
        'jumlah',
        'tanggal_diterima',
    ];

    
    public function korban()
    {
        return $this->belongsTo(Korban::class, 'korban_id');
    }
}