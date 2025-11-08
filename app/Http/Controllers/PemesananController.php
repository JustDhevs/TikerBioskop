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

class PemesananController extends Controller
{
    public function pilihJadwal($filmId)
    {
        $film = Film::with(['jadwal'])->findOrFail($filmId);
        return view('pemesanan.pilih-jadwal', compact('film'));
    }

    public function pilihKursi($jadwalId)
    {
        $jadwal = Jadwal::with(['film', 'kursi'])->findOrFail($jadwalId);
        
        // PERBAIKAN: Ambil kursi berdasarkan jadwal_id
        $kursi = Kursi::where('jadwal_id', $jadwalId)
                    ->orderBy('kode_kursi')
                    ->get();
        
        return view('pemesanan.pilih-kursi', compact('jadwal', 'kursi'));
    }

    public function prosesPemesanan(Request $request)
    {
    $request->validate([
        'jadwal_id' => 'required|exists:jadwal,id',
        'kursi_id' => 'required|array',
        'kursi_id.*' => 'exists:kursi,id'
    ]);

    $jadwal = Jadwal::with('film')->findOrFail($request->jadwal_id);
    $totalHarga = count($request->kursi_id) * $jadwal->film->harga->nominal;

    // Create pemesanan
    $pemesanan = Pemesanan::create([
        'kode_pemesanan' => 'TIX' . Str::random(8),
        'user_id' => Auth::id(),
        'jadwal_id' => $request->jadwal_id,
        'total_harga' => $totalHarga,
        'status' => 'Menunggu'
    ]);

    // Attach kursi to pemesanan
    foreach ($request->kursi_id as $kursiId) {
        PemesananKursi::create([
            'pemesanan_id' => $pemesanan->id,
            'kursi_id' => $kursiId
        ]);

        // Update kursi status
        Kursi::where('id', $kursiId)->update(['status' => 'Dipesan']);
    }

    return redirect()->route('pembayaran.form', $pemesanan->id);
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