<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;

    protected $table = 'films';

    protected $fillable = [
        'judul',
        'sinopsis',
        'genre',
        'durasi',
        'status',
        'poster',
        'harga_id'
    ];

    // Relationships
    public function harga()
    {
        return $this->belongsTo(Harga::class); // ⬅️ RELATIONSHIP KE HARGA
    }

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class);
    }

    // Scope for film status
    public function scopePlayNow($query)
    {
        return $query->where('status', 'Play Now');
    }

    public function scopeComingSoon($query)
    {
        return $query->where('status', 'Coming Soon');
    }

    public function scopeHistory($query)
    {
        return $query->where('status', 'History');
    }

    // Accessors
    public function getDurasiFormattedAttribute()
    {
        $jam = floor($this->durasi / 60);
        $menit = $this->durasi % 60;
        
        if ($jam > 0) {
            return $jam . ' jam ' . $menit . ' menit';
        }
        return $menit . ' menit';
    }
}