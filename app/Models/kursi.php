<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kursi extends Model
{
    use HasFactory;

    // Tentukan nama tabel secara eksplisit
    protected $table = 'kursi';

    protected $fillable = [
        'jadwal_id',
        'kode_kursi',
        'status'
    ];

    // Relationship dengan jadwal
    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class);
    }

    // Relationship dengan pemesanan (many to many)
    public function pemesanan()
    {
        return $this->belongsToMany(Pemesanan::class, 'pemesanan_kursi');
    }
}