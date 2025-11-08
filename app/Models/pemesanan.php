<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pemesanan extends Model
{
    use HasFactory;

    // Specify the table name
    protected $table = 'pemesanan';

    protected $fillable = [
        'kode_pemesanan',
        'user_id',
        'jadwal_id',
        'total_harga',
        'status'
    ];

    // Add date casting
    protected $casts = [
        'tanggal_pesan' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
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

    public function pemesananKursi()
    {
        return $this->hasMany(PemesananKursi::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }

    public function kursi()
    {
        return $this->belongsToMany(Kursi::class, 'pemesanan_kursi');
    }

    // Accessor for formatted date
    public function getTanggalPesanFormattedAttribute()
    {
        return $this->created_at->format('d F Y H:i'); // Gunakan created_at
    }
}