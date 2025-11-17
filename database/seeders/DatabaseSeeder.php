<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Harga;
use App\Models\Film;
use App\Models\Jadwal;
use App\Models\Kursi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create default harga types
        Harga::create(['nama_type' => 'Regular', 'nominal' => 35000]);
        Harga::create(['nama_type' => 'VIP', 'nominal' => 50000]);
        Harga::create(['nama_type' => 'VVIP', 'nominal' => 75000]);

        // Create users
        User::create([
            'nama' => 'Admin TIXKOM',
            'email' => 'admin@tixkom.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        User::create([
            'nama' => 'Owner TIXKOM',
            'email' => 'owner@tixkom.com',
            'password' => Hash::make('password'),
            'role' => 'owner'
        ]);

        User::create([
            'nama' => 'Kasir TIXKOM',
            'email' => 'kasir@tixkom.com',
            'password' => Hash::make('password'),
            'role' => 'kasir'
        ]);

        // Create sample user
        User::create([
            'nama' => 'John Doe',
            'email' => 'user@tixkom.com',
            'password' => Hash::make('password'),
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Contoh No. 123, Jakarta',
            'role' => 'user'
        ]);

        
    }
}