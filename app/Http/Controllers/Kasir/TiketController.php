<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Jadwal;
use App\Models\Kursi;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class TiketController extends Controller
{
    // Tiket Offline - Create
    public function createOffline(Request $request)
    {
        $films = Film::playNow()->with(['harga', 'jadwal'])->get();
        
        $selectedFilm = null;
        $jadwal = collect();
        $kursi = collect();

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
            'jadwal_id' => 'required|exists:jadwal,id',
            'kursi_id' => 'required|array',
            'kursi_id.*' => 'exists:kursi,id',
            'metode_pembayaran' => 'required|in:Cash,Transfer,E-Wallet'
        ]);

        // Generate kode pemesanan
        $kodePemesanan = 'TIX' . strtoupper(Str::random(8)) . date('Ymd');

        // Hitung total harga
        $jadwal = Jadwal::with('film.harga')->findOrFail($request->jadwal_id);
        $totalHarga = $jadwal->film->harga->nominal * count($request->kursi_id);

        // Create pemesanan
        $pemesanan = Pemesanan::create([
            'kode_pemesanan' => $kodePemesanan,
            'user_id' => Auth::id(), // Kasir sebagai user untuk tiket offline
            'jadwal_id' => $request->jadwal_id,
            'total_harga' => $totalHarga,
            'status' => 'Dibayar' // Langsung dibayar untuk offline
        ]);

        // Attach kursi ke pemesanan
        foreach ($request->kursi_id as $kursiId) {
            // Update pivot table (kursi_pemesanan)
            DB::table('pemesanan_kursi')->insert([
                'pemesanan_id' => $pemesanan->id,
                'kursi_id' => $kursiId,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Update kursi status
            Kursi::find($kursiId)->update(['status' => 'Dipesan']);
        }

        // Create pembayaran record - YANG BENAR
        Pembayaran::create([
            'pemesanan_id' => $pemesanan->id,
            'metode_pembayaran' => $request->metode_pembayaran,
            'tanggal_bayar' => now(),
            'jumlah_bayar' => $totalHarga,
            'status_pembayaran' => 'success',
            'kode_pembayaran' => 'PAY-' . $kodePemesanan . '-' . time(),
            'kasir_id' => Auth::id()
        ]);

        return redirect()->route('kasir.tiket.cetak', $pemesanan->id)
            ->with('success', 'Tiket offline berhasil dibuat.');
    }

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

        // Create pembayaran record - YANG BENAR
        Pembayaran::create([
            'pemesanan_id' => $pemesanan->id,
            'metode_pembayaran' => $request->metode_pembayaran,
            'tanggal_bayar' => now(),
            'jumlah_bayar' => $pemesanan->total_harga,
            'status_pembayaran' => 'success',
            'kode_pembayaran' => 'PAY-' . $pemesanan->kode_pemesanan . '-' . time(),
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
    public function destroy($id)
    {
    $pemesanan = Pemesanan::findOrFail($id);

    // Hapus pembayaran terkait
    $pemesanan->pembayaran()->delete();

    // Lepas hubungan kursi (pivot table)
    $pemesanan->kursi()->detach();

    // Baru hapus pemesanan
    $pemesanan->delete();

    return redirect()->route('kasir.tiket.online')
                     ->with('success', 'Pesanan berhasil dihapus.');
    }

}