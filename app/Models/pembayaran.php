<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';
    protected $fillable = [
        'pemesanan_id',
        'metode_pembayaran',
        'tanggal_bayar', 
        'jumlah_bayar',
        'bukti_pembayaran',
        'status_pembayaran',
        'kode_pembayaran',
        'kasir_id',
        'alasan_penolakan',
        'midtrans_snap_token',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'midtrans_payment_type', 
        'midtrans_response'
    ];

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