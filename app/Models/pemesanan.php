<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    protected $table = 'pemesanan';

    protected $fillable = [
        'user_id',
        'jadwal_id', 
        'kode_pemesanan',
        'total_harga',
        'status'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class);
    }

    public function kursi()
    {
    return $this->belongsToMany(
        Kursi::class, 
        'pemesanan_kursi', // NAMA TABLE PIVOT
        'pemesanan_id',    // FOREIGN KEY DI PIVOT TABLE  
        'kursi_id'         // RELATED KEY DI PIVOT TABLE
    );
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'pemesanan_id');
    }
}