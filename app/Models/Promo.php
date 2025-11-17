<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    use HasFactory;
    
    protected $casts = [
    'berlaku_dari' => 'date',
    'berlaku_sampai' => 'date',
    'status' => 'boolean',
];

    protected $fillable = [
        'nama_promo',
        'deskripsi',
        'tipe', // percent/fixed
        'nilai',
        'gambar',
        'status', // 1 = aktif, 0 = nonaktif
        'berlaku_dari',
        'berlaku_sampai'
    ];
}
