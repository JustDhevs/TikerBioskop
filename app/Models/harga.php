<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Harga extends Model
{
    use HasFactory;

    // Specify the table name
    protected $table = 'harga';

    protected $fillable = [
        'nama_type',
        'nominal'
    ];

    // Relationships
    public function films()
    {
        return $this->hasMany(Film::class);
    }
}