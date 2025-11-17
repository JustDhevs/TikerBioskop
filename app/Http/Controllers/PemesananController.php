<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Jadwal;
use App\Models\Kursi;
use App\Models\Pemesanan;
use App\Models\PemesananKursi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PemesananController extends Controller
{
    public function prosesPemesanan(Request $request)
{
    try {
        Log::info('Memproses pemesanan:', $request->all());

        // Validasi - SESUAIKAN dengan nama tabel yang benar
        $validated = $request->validate([
            'jadwal_id' => 'required|exists:jadwal,id', // sudah diperbaiki
            'kursi_id' => 'required|array|min:1',
            'kursi_id.*' => 'exists:kursi,id' // Ganti 'kursis' jadi 'kursi'
        ]);

        Log::info('Validasi berhasil:', $validated);

        // Cek ketersediaan kursi
        foreach ($validated['kursi_id'] as $kursiId) {
            $kursi = Kursi::find($kursiId);
            
            if (!$kursi) {
                return response()->json([
                    'success' => false,
                    'message' => "Kursi dengan ID {$kursiId} tidak ditemukan"
                ], 422);
            }
            
            if ($kursi->status !== 'Tersedia') {
                return response()->json([
                    'success' => false,
                    'message' => "Kursi {$kursi->kode_kursi} sudah tidak tersedia"
                ], 422);
            }
        }

        // Hitung total harga
        $jadwal = Jadwal::with('film.harga')->find($validated['jadwal_id']);
        if (!$jadwal) {
            return response()->json([
                'success' => false,
                'message' => "Jadwal tidak ditemukan"
            ], 422);
        }

        $hargaPerTiket = $jadwal->film->harga->nominal ?? 0;
        $totalHarga = $hargaPerTiket * count($validated['kursi_id']);

        // Buat kode pemesanan
        $kodePemesanan = 'TIX' . time() . auth()->id();

        // Buat pemesanan
        $pemesanan = Pemesanan::create([
            'user_id' => auth()->id(),
            'jadwal_id' => $validated['jadwal_id'],
            'kode_pemesanan' => $kodePemesanan,
            'total_harga' => $totalHarga,
            'status' => 'pending',
            'metode_pembayaran' => 'midtrans'
        ]);

        // Attach kursi ke pemesanan
        $pemesanan->kursi()->attach($validated['kursi_id']);

        // Update status kursi menjadi dipesan
        Kursi::whereIn('id', $validated['kursi_id'])->update(['status' => 'Dipesan']);

        return response()->json([
            'success' => true,
            'pemesanan_id' => $pemesanan->id,
            'message' => 'Pemesanan berhasil dibuat'
        ]);

    }  catch (\Exception $e) {
        Log::error('Error proses pemesanan: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ], 500);
    }
}
    public function pilihJadwal($filmId)
{
    // Pastikan tabel film juga benar
    $film = Film::findOrFail($filmId);
    
    $jadwals = Jadwal::where('film_id', $filmId)
                    ->where('tanggal', '>=', now()->format('Y-m-d'))
                    ->with('film')
                    ->get();

    return view('pemesanan.pilih-jadwal', compact('film', 'jadwals'));
}

public function pilihKursi($jadwalId)
{
    $jadwal = Jadwal::with(['film', 'film.harga'])->findOrFail($jadwalId);
    
    // Ambil kursi untuk jadwal ini
    $kursi = Kursi::where('jadwal_id', $jadwalId)->get();

    return view('pemesanan.pilih-kursi', compact('jadwal', 'kursi'));
}

    

    public function riwayat()
    {
    $pemesanan = Pemesanan::with(['jadwal.film', 'pembayaran', 'kursi'])
        ->where('user_id', Auth::id())
        ->orderBy('created_at', 'desc')
        ->get();

    return view('pemesanan.riwayat', compact('pemesanan'));
    }
}