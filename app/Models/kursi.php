<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kursi extends Model
{
    use HasFactory;

    // Specify the table name
    protected $table = 'kursi';

    protected $fillable = [
        'kode_kursi',
        'status',
        'jadwal_id'
    ];

    // Relationships
    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class);
    }

    public function pemesananKursi()
    {
        return $this->hasMany(PemesananKursi::class);
    }
}