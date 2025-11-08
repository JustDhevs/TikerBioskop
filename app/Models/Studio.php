<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Studio extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_studio',
        'tipe_studio', 
        'kapasitas',
        'fasilitas',
        'layout_kursi',
        'status'
    ];

    protected $casts = [
        'status' => 'boolean'
    ];

    // Relationships
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class);
    }

    public function kursi()
    {
        return $this->hasManyThrough(Kursi::class, Jadwal::class);
    }

    // Accessor untuk tipe studio yang lebih friendly
    public function getTipeAttribute()
    {
        return ucfirst(strtolower($this->tipe_studio));
    }
}