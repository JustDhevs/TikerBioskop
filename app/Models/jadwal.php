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
        'studio' // TAMBAH INI
    ];

    // Add date casting
    protected $casts = [
        'tanggal' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function film()
    {
        return $this->belongsTo(Film::class);
    }

    public function kursi()
    {
        return $this->hasMany(Kursi::class);
    }

    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class);
    }

    // Accessor for formatted date
    public function getTanggalFormattedAttribute()
    {
        return $this->tanggal ? \Carbon\Carbon::parse($this->tanggal)->translatedFormat('l, d F Y') : '-';
    }

    // Accessor for formatted time
    public function getJamFormattedAttribute()
    {
        return $this->jam ? \Carbon\Carbon::parse($this->jam)->format('H:i') : '-';
    }
}