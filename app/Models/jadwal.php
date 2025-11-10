<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwal'; // ⬅️ PASTIKAN INI

    protected $fillable = [
        'film_id',
        'studio',
        'tanggal',
        'jam'
    ];

    // Relationships
    public function film()
    {
        return $this->belongsTo(Film::class);
    }

    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class);
    }

    public function kursi()
    {
        return $this->hasMany(Kursi::class);
    }

    // Accessors
    public function getTanggalFormattedAttribute()
    {
        return \Carbon\Carbon::parse($this->tanggal)->translatedFormat('d F Y');
    }

    public function getJamFormattedAttribute()
    {
        return \Carbon\Carbon::parse($this->jam)->format('H:i');
    }
}