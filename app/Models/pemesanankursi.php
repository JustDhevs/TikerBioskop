<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemesananKursi extends Model
{
    use HasFactory;

    // Specify the table name
    protected $table = 'pemesanan_kursi';

    protected $fillable = [
        'pemesanan_id',
        'kursi_id'
    ];

    // Relationships
    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class);
    }

    public function kursi()
    {
        return $this->belongsTo(Kursi::class);
    }
}