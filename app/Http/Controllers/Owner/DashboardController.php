<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\User;
use App\Models\Film;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Statistics
        $totalPendapatan = Pembayaran::sum('jumlah_bayar');
        $pendapatanBulanIni = Pembayaran::whereMonth('tanggal_bayar', now()->month)
            ->whereYear('tanggal_bayar', now()->year)
            ->sum('jumlah_bayar');
        
        $totalTransaksi = Pemesanan::where('status', 'Dibayar')->count();
        $totalPelanggan = User::where('role', 'user')->count();
        $totalFilm = Film::count();

        // Pendapatan 7 hari terakhir untuk chart
        $pendapatanHarian = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $total = Pembayaran::whereDate('tanggal_bayar', $date)->sum('jumlah_bayar');
            $pendapatanHarian[] = [
                'date' => $date->format('d M'),
                'total' => $total
            ];
        }

        // Metode Pembayaran Summary
        $paymentMethods = [
            'E-Wallet' => Pembayaran::where('metode_pembayaran', 'E-Wallet')->sum('jumlah_bayar'),
            'Transfer' => Pembayaran::where('metode_pembayaran', 'Transfer')->sum('jumlah_bayar'),
            'Cash' => Pembayaran::where('metode_pembayaran', 'Cash')->sum('jumlah_bayar'),
        ];

        // Film Terpopuler (berdasarkan jumlah tiket terjual)
        $filmPopuler = Pemesanan::where('status', 'Dibayar')
            ->with('jadwal.film')
            ->get()
            ->groupBy('jadwal.film_id')
            ->map(function ($item) {
                return [
                    'film' => $item->first()->jadwal->film,
                    'total_tiket' => $item->sum(function ($pemesanan) {
                        return $pemesanan->kursi->count();
                    }),
                    'total_pendapatan' => $item->sum('total_harga')
                ];
            })
            ->sortByDesc('total_tiket')
            ->take(5);

        // Transaksi Terbaru
        $transaksiTerbaru = Pembayaran::with(['pemesanan.jadwal.film', 'kasir'])
            ->orderBy('tanggal_bayar', 'desc')
            ->take(10)
            ->get();

        return view('owner.dashboard', compact(
            'totalPendapatan',
            'pendapatanBulanIni',
            'totalTransaksi',
            'totalPelanggan',
            'totalFilm',
            'pendapatanHarian',
            'paymentMethods',
            'filmPopuler',
            'transaksiTerbaru'
        ));
    }
}