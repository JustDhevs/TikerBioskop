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
    'order_id',
    'snap_token', 
    'total_harga',
    'status',
    'metode_pembayaran',
    'nama_pelanggan' // Tambah ini
];

    // Relationships
    public function user() { return $this->belongsTo(User::class); }
    public function jadwal() { return $this->belongsTo(Jadwal::class); }
    public function kursi() { 
        return $this->belongsToMany(Kursi::class, 'pemesanan_kursi', 'pemesanan_id', 'kursi_id'); 
    }
    public function pembayaran() { 
        return $this->hasOne(Pembayaran::class, 'pemesanan_id'); 
    }

    protected static function booted()
    {
        static::deleting(function ($pemesanan) {
            // Hapus pembayaran terkait
            $pemesanan->pembayaran()->delete();

            // Lepas relasi kursi
            $pemesanan->kursi()->detach();
        });
    }
}
