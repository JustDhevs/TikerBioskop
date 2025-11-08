<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'pemesanan_id',
        'metode_pembayaran',
        'tanggal_bayar', 
        'jumlah_bayar',
        'status_pembayaran',
        'kode_pembayaran', // ⬅️ PASTIKAN ADA
        'kasir_id',
        'alasan_penolakan'
    ];

    // Optional: Auto generate jika lupa
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($pembayaran) {
            if (empty($pembayaran->kode_pembayaran)) {
                $pembayaran->kode_pembayaran = 'PAY-' . uniqid() . '-' . time();
            }
        });
    }

    // Relationships
    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class);
    }

    public function kasir()
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }
}