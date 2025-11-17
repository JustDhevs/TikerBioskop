<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwal';

    protected $fillable = [
        'film_id',
        'tanggal',
        'jam',
        'studio',
        'status'
    ];

    // Relationship dengan film
    public function film()
    {
        return $this->belongsTo(Film::class);
    }

    // TAMBAHKAN RELATIONSHIP DENGAN KURSI
    public function kursi()
    {
        return $this->hasMany(Kursi::class);
    }

    // Relationship dengan pemesanan
    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class);
    }

    // Accessor untuk format tanggal
    public function getTanggalFormattedAttribute()
    {
        return \Carbon\Carbon::parse($this->tanggal)->translatedFormat('d F Y');
    }

    // Accessor untuk format jam
    public function getJamFormattedAttribute()
    {
        return \Carbon\Carbon::parse($this->jam)->format('H:i');
    }
}