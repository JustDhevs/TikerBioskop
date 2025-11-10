<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kursi extends Model
{
    use HasFactory;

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

    public function kursi()
{
    return $this->belongsToMany(
        Kursi::class, 
        'pemesanan_kursi', // NAMA TABLE PIVOT
        'pemesanan_id',    // FOREIGN KEY DI PIVOT TABLE  
        'kursi_id'         // RELATED KEY DI PIVOT TABLE
    );
}
}