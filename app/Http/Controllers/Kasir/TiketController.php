<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Jadwal;
use App\Models\Kursi;
use App\Models\Pemesanan;
use App\Models\PemesananKursi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class TiketController extends Controller
{
    

    // Tiket Offline - Create (VERSION SIMPLE)
    public function createOffline(Request $request)
{
    $films = Film::playNow()->with(['harga', 'jadwal'])->get();
    
    $selectedFilm = null;
    $jadwal = collect(); // Kembali pakai collection
    $kursi = collect(); // Kembali pakai collection

    // Jika film dipilih, ambil jadwal
    if ($request->has('film_id') && $request->film_id) {
        $selectedFilm = Film::find($request->film_id);
        if ($selectedFilm) {
            $jadwal = Jadwal::where('film_id', $request->film_id)
                ->where('tanggal', '>=', now()->format('Y-m-d'))
                ->orderBy('tanggal')
                ->orderBy('jam')
                ->get();
        }
    }

    // Jika jadwal dipilih, ambil kursi
    if ($request->has('jadwal_id') && $request->jadwal_id) {
        $kursi = Kursi::where('jadwal_id', $request->jadwal_id)
            ->orderBy('kode_kursi')
            ->get();
    }

    return view('kasir.tiket.offline-create', compact(
        'films', 
        'selectedFilm', 
        'jadwal', 
        'kursi'
    ));
}

    // Tiket Offline - Store
    public function storeOffline(Request $request)
{
    $request->validate([
        'film_id' => 'required|exists:films,id',
        'jadwal_id' => 'required|exists:jadwal,id',
        'kursi_id' => 'required|array',
        'kursi_id.*' => 'exists:kursi,id',
        'nama_pelanggan' => 'required|string|max:255',
        'metode_pembayaran' => 'required|in:E-Wallet,Cash,Transfer'
    ]);

    $jadwal = Jadwal::with('film')->findOrFail($request->jadwal_id);
    $totalHarga = count($request->kursi_id) * $jadwal->film->harga->nominal;

    // Create pemesanan offline - gunakan user kasir atau buat user dummy
    $pemesanan = Pemesanan::create([
        'kode_pemesanan' => 'TIX' . Str::random(8),
        'user_id' => Auth::id(), // Gunakan ID kasir yang login
        'jadwal_id' => $request->jadwal_id,
        'tanggal_pesan' => now(),
        'total_harga' => $totalHarga,
        'status' => 'Dibayar'
    ]);

    // Attach kursi to pemesanan
    foreach ($request->kursi_id as $kursiId) {
        PemesananKursi::create([
            'pemesanan_id' => $pemesanan->id,
            'kursi_id' => $kursiId
        ]);

        // Update kursi status
        Kursi::find($kursiId)->update(['status' => 'Dipesan']);
    }

    // Create pembayaran record
    Pembayaran::create([
        'pemesanan_id' => $pemesanan->id,
        'metode_pembayaran' => $request->metode_pembayaran,
        'tanggal_bayar' => now(),
        'jumlah_bayar' => $totalHarga,
        'kasir_id' => Auth::id()
    ]);

    return redirect()->route('kasir.tiket.cetak', $pemesanan->id)
        ->with('success', 'Tiket offline berhasil dibuat.');
}

    // Proses Tiket Online
    // Proses Tiket Online - Daftar Pemesanan Menunggu Pembayaran
public function indexOnline()
{
    $pemesanan = Pemesanan::with(['user', 'jadwal.film', 'kursi'])
        ->where('status', 'Menunggu')
        ->orderBy('created_at', 'desc')
        ->get();

    return view('kasir.tiket.online-index', compact('pemesanan'));
}

// Proses pembayaran tiket online
public function prosesPembayaranOnline(Request $request, $pemesananId)
{
    $pemesanan = Pemesanan::findOrFail($pemesananId);

    // Validasi hanya untuk metode pembayaran
    $request->validate([
        'metode_pembayaran' => 'required|in:E-Wallet,Cash,Transfer'
    ]);

    // Update status pemesanan
    $pemesanan->update(['status' => 'Dibayar']);

    // Create pembayaran record
    Pembayaran::create([
        'pemesanan_id' => $pemesanan->id,
        'metode_pembayaran' => $request->metode_pembayaran,
        'tanggal_bayar' => now(),
        'jumlah_bayar' => $pemesanan->total_harga,
        'kasir_id' => Auth::id()
    ]);

    return redirect()->route('kasir.tiket.online')
        ->with('success', 'Pembayaran tiket online berhasil diproses.');
}

// Cetak Tiket (bisa untuk online dan offline)
public function cetakTiket($pemesananId)
{
    $pemesanan = Pemesanan::with(['user', 'jadwal.film', 'kursi', 'pembayaran'])
        ->findOrFail($pemesananId);

    return view('kasir.tiket.cetak', compact('pemesanan'));
}
}