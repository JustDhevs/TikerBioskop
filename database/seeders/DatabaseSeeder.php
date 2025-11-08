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

        // HAPUS BAGIAN STUDIO - TIDAK DIPAKAI
        // $studio1 = Studio::create([...]);

        // Create sample films
        $film1 = Film::create([
            'judul' => 'Avengers: Endgame',
            'sinopsis' => 'The grave course of events set in motion by Thanos that wiped out half the universe and fractured the Avengers ranks compels the remaining Avengers to take one final stand in Marvel Studios grand conclusion to twenty-two films.',
            'genre' => 'Action, Adventure, Sci-Fi',
            'durasi' => 181,
            'status' => 'Play Now',
            'poster' => null,
            'harga_id' => 1
        ]);

        $film2 = Film::create([
            'judul' => 'Spider-Man: No Way Home',
            'sinopsis' => 'With Spider-Man identity now revealed, Peter asks Doctor Strange for help. When a spell goes wrong, dangerous foes from other worlds start to appear, forcing Peter to discover what it truly means to be Spider-Man.',
            'genre' => 'Action, Adventure, Fantasy',
            'durasi' => 148,
            'status' => 'Play Now',
            'poster' => null,
            'harga_id' => 2
        ]);

        $film3 = Film::create([
            'judul' => 'The Batman',
            'sinopsis' => 'When a sadistic serial killer begins murdering key political figures in Gotham, Batman is forced to investigate the city hidden corruption and question his family involvement.',
            'genre' => 'Action, Crime, Drama',
            'durasi' => 176,
            'status' => 'Play Now',
            'poster' => null,
            'harga_id' => 1
        ]);

        $film4 = Film::create([
            'judul' => 'Avatar: The Way of Water',
            'sinopsis' => 'Jake Sully lives with his newfound family formed on the planet of Pandora. Once a familiar threat returns to finish what was previously started, Jake must work with Neytiri and the army of the Na vi race to protect their planet.',
            'genre' => 'Action, Adventure, Fantasy',
            'durasi' => 192,
            'status' => 'Play Now',
            'poster' => null,
            'harga_id' => 3
        ]);

        $film5 = Film::create([
            'judul' => 'Black Panther: Wakanda Forever',
            'sinopsis' => 'The people of Wakanda fight to protect their home from intervening world powers as they mourn the death of King T Challa.',
            'genre' => 'Action, Adventure, Drama',
            'durasi' => 161,
            'status' => 'Coming Soon',
            'poster' => null,
            'harga_id' => 2
        ]);

        $film6 = Film::create([
            'judul' => 'Guardians of the Galaxy Vol. 3',
            'sinopsis' => 'Still reeling from the loss of Gamora, Peter Quill must rally his team to defend the universe and protect one of their own.',
            'genre' => 'Action, Adventure, Comedy',
            'durasi' => 150,
            'status' => 'Coming Soon',
            'poster' => null,
            'harga_id' => 1
        ]);

        // Create jadwal for films - GUNAKAN STUDIO STRING
        $today = Carbon::today();
        
        // Jadwal untuk Avengers
        $jadwal1 = Jadwal::create([
            'film_id' => $film1->id,
            'studio' => 'Studio 1', // ⬅️ GUNAKAN STUDIO STRING
            'tanggal' => $today->copy()->addDays(1),
            'jam' => '14:00:00'
        ]);

        $jadwal2 = Jadwal::create([
            'film_id' => $film1->id,
            'studio' => 'Studio VIP', // ⬅️ GUNAKAN STUDIO STRING
            'tanggal' => $today->copy()->addDays(1),
            'jam' => '17:00:00'
        ]);

        // Jadwal untuk Spider-Man
        $jadwal3 = Jadwal::create([
            'film_id' => $film2->id,
            'studio' => 'Studio 1', // ⬅️ GUNAKAN STUDIO STRING
            'tanggal' => $today->copy()->addDays(2),
            'jam' => '15:30:00'
        ]);

        $jadwal4 = Jadwal::create([
            'film_id' => $film2->id,
            'studio' => 'Studio IMAX', // ⬅️ GUNAKAN STUDIO STRING
            'tanggal' => $today->copy()->addDays(2),
            'jam' => '19:00:00'
        ]);

        // Jadwal untuk The Batman
        $jadwal5 = Jadwal::create([
            'film_id' => $film3->id,
            'studio' => 'Studio VIP', // ⬅️ GUNAKAN STUDIO STRING
            'tanggal' => $today->copy()->addDays(3),
            'jam' => '16:00:00'
        ]);

        // Generate kursi untuk setiap jadwal
        $this->generateKursiForJadwal($jadwal1->id);
        $this->generateKursiForJadwal($jadwal2->id);
        $this->generateKursiForJadwal($jadwal3->id);
        $this->generateKursiForJadwal($jadwal4->id);
        $this->generateKursiForJadwal($jadwal5->id);
    }

    private function generateKursiForJadwal($jadwalId)
    {
        $rows = ['A', 'B', 'C', 'D', 'E'];
        $seatsPerRow = 10;

        foreach ($rows as $row) {
            for ($i = 1; $i <= $seatsPerRow; $i++) {
                Kursi::create([
                    'kode_kursi' => $row . $i,
                    'status' => 'Tersedia',
                    'jadwal_id' => $jadwalId
                ]);
            }
        }
    }
}