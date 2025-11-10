<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Harga extends Model
{
    use HasFactory;

    protected $table = 'harga';

    protected $fillable = [
        'nama_type',
        'nominal'
    ];

    // Relationships - PERBAIKI INI
    public function film()
    {
        return $this->hasMany(Film::class, 'harga_id'); // ⬅️ GUNAKAN film() BUKAN films()
    }

    // Accessor untuk format nominal
    public function getNominalFormattedAttribute()
    {
        return 'Rp ' . number_format($this->nominal, 0, ',', '.');
    }
}