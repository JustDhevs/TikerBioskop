<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\Kursi;
use App\Models\Jadwal;
use App\Models\Film;
use App\Models\Harga;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TiketController extends Controller
{
    public function createOffline(Request $request)
{
    // AMBIL SEMUA FILM YANG AKTIF (playing) DAN PASTIKAN ADA HARGA
    $films = Film::with(['harga', 'jadwal' => function($query) {
            $query->where('tanggal', '>=', Carbon::today())
                  ->orderBy('tanggal')
                  ->orderBy('jam');
        }])
        ->where('status', 'playing')
        ->get();

    \Log::info('Films count: ' . $films->count());
    \Log::info('Films data:', $films->toArray());

    $selectedFilm = null;
    $jadwal = collect();
    $kursi = collect();
    
    // Jika film dipilih
    if ($request->has('film_id') && $request->film_id) {
        $selectedFilm = Film::with('harga')->find($request->film_id);
        
        \Log::info('Selected film:', $selectedFilm ? $selectedFilm->toArray() : 'Not found');

        // Ambil jadwal untuk film yang dipilih
        $jadwal = Jadwal::where('film_id', $request->film_id)
            ->where('tanggal', '>=', Carbon::today())
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->get();

        \Log::info('Jadwal count: ' . $jadwal->count());
        \Log::info('Jadwal data:', $jadwal->toArray());

        // Jika jadwal dipilih, ambil data kursi
        if ($request->has('jadwal_id') && $request->jadwal_id) {
            $kursi = Kursi::where('jadwal_id', $request->jadwal_id)->get();
            \Log::info('Kursi count: ' . $kursi->count());
        }
    }

    return view('kasir.tiket.offline', compact(
        'films', 
        'selectedFilm', 
        'jadwal', 
        'kursi'
    ));
}

    public function storeOffline(Request $request)
    {
        try {
            \Log::info('Membuat tiket offline', $request->all());
            
            // Validasi
            $validated = $request->validate([
                'film_id' => 'required|exists:films,id',
                'jadwal_id' => 'required|exists:jadwal,id',
                'kursi_id' => 'required|array|min:1',
                'kursi_id.*' => 'exists:kursi,id',
                'nama_pelanggan' => 'required|string|max:255',
                'metode_pembayaran' => 'required|in:Cash,E-Wallet,Transfer'
            ]);

            // Cek ketersediaan kursi
            foreach ($validated['kursi_id'] as $kursiId) {
                $kursi = Kursi::find($kursiId);
                if (!$kursi || $kursi->status !== 'Tersedia') {
                    return redirect()->back()
                        ->with('error', 'Beberapa kursi sudah tidak tersedia. Silakan pilih kursi lain.')
                        ->withInput();
                }
            }

            // Hitung total harga
            $film = Film::with('harga')->find($validated['film_id']);
            $totalHarga = $film->harga->nominal * count($validated['kursi_id']);

            // Buat kode pemesanan
            $kodePemesanan = 'OFF' . time();

            // Buat pemesanan offline
            $pemesanan = Pemesanan::create([
                'user_id' => null, // Offline, tidak ada user
                'jadwal_id' => $validated['jadwal_id'],
                'kode_pemesanan' => $kodePemesanan,
                'total_harga' => $totalHarga,
                'status' => 'paid', // Langsung paid untuk offline
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'nama_pelanggan' => $validated['nama_pelanggan'] // Simpan nama pelanggan
            ]);

            // Attach kursi ke pemesanan
            $pemesanan->kursi()->attach($validated['kursi_id']);

            // Update status kursi menjadi Terisi
            Kursi::whereIn('id', $validated['kursi_id'])->update(['status' => 'Terisi']);

            \Log::info('Tiket offline berhasil dibuat', [
                'pemesanan_id' => $pemesanan->id,
                'kode_pemesanan' => $kodePemesanan
            ]);

            // Redirect ke halaman cetak tiket
            return redirect()->route('kasir.tiket.cetak', $pemesanan->id)
                ->with('success', 'Tiket offline berhasil dibuat!');

        } catch (\Exception $e) {
            \Log::error('Error membuat tiket offline: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Gagal membuat tiket: ' . $e->getMessage())
                ->withInput();
        }
    }

    // Method lainnya tetap...
    public function indexOnline()
    {
        $pemesanans = Pemesanan::with(['user', 'jadwal.film', 'kursi'])
            ->where('status', 'pending')
            ->whereNotNull('user_id') // Hanya pesanan online
            ->orderBy('created_at', 'desc')
            ->get();

        return view('kasir.tiket.online', compact('pemesanans'));
    }

    public function prosesPembayaranOnline($pemesananId)
    {
        try {
            \Log::info('Memproses pembayaran online', ['pemesanan_id' => $pemesananId]);
            
            $pemesanan = Pemesanan::with(['jadwal', 'kursi'])->findOrFail($pemesananId);
            
            // Update status pemesanan
            $pemesanan->update([
                'status' => 'paid',
                'metode_pembayaran' => 'cash'
            ]);

            // Update status kursi menjadi Terisi
            $pemesanan->kursi()->update(['status' => 'Terisi']);

            return redirect()->route('kasir.dashboard')
                ->with('success', 'Pembayaran berhasil diproses! Tiket sudah aktif.');

        } catch (\Exception $e) {
            \Log::error('Error proses pembayaran: ' . $e->getMessage());
            
            return redirect()->route('kasir.dashboard')
                ->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    public function cetakTiket($pemesananId)
    {
        try {
            $pemesanan = Pemesanan::with(['jadwal.film', 'kursi'])
                ->findOrFail($pemesananId);

            return view('kasir.tiket.cetak', compact('pemesanan'));

        } catch (\Exception $e) {
            \Log::error('Error cetak tiket: ' . $e->getMessage());
            
            return redirect()->route('kasir.dashboard')
                ->with('error', 'Gagal mencetak tiket: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $pemesanan = Pemesanan::findOrFail($id);
            
            // Kembalikan status kursi
            $pemesanan->kursi()->update(['status' => 'Tersedia']);
            
            $pemesanan->delete();

            return redirect()->route('kasir.tiket.online')
                ->with('success', 'Pemesanan berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->route('kasir.tiket.online')
                ->with('error', 'Gagal menghapus pemesanan: ' . $e->getMessage());
        }
    }
}