<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_hp',
        'alamat',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationships
    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class);
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'kasir_id');
    }

    // Scope for roles
    public function scopePelanggan($query)
    {
        return $query->where('role', 'user');
    }

    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeOwner($query)
    {
        return $query->where('role', 'owner');
    }

    public function scopeKasir($query)
    {
        return $query->where('role', 'kasir');
    }

    // Helper methods untuk role checking
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isOwner()
    {
        return $this->role === 'owner';
    }

    public function isKasir()
    {
        return $this->role === 'kasir';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }
}