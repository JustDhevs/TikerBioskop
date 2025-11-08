<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $totalPemasukan = Pembayaran::sum('jumlah_bayar');
        $totalPemesanan = Pemesanan::where('status', 'Dibayar')->count();
        $pemasukanBulanIni = Pembayaran::whereMonth('tanggal_bayar', now()->month)
            ->whereYear('tanggal_bayar', now()->year)
            ->sum('jumlah_bayar');

        // Statistik bulanan untuk chart
        $pendapatanBulanan = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $total = Pembayaran::whereYear('tanggal_bayar', $date->year)
                ->whereMonth('tanggal_bayar', $date->month)
                ->sum('jumlah_bayar');
            $pendapatanBulanan[] = [
                'bulan' => $date->translatedFormat('M Y'),
                'total' => $total
            ];
        }

        return view('owner.laporan.index', compact(
            'totalPemasukan', 
            'totalPemesanan', 
            'pemasukanBulanIni',
            'pendapatanBulanan'
        ));
    }

    public function pemasukan(Request $request)
    {
        $query = Pembayaran::with(['pemesanan.jadwal.film', 'kasir']);

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);
            $query->whereBetween('tanggal_bayar', [$startDate, $endDate]);
        } else {
            // Default to current month
            $startDate = now()->startOfMonth();
            $endDate = now()->endOfMonth();
            $query->whereBetween('tanggal_bayar', [$startDate, $endDate]);
        }

        $pemasukan = $query->orderBy('tanggal_bayar', 'desc')->get();
        $totalPemasukan = $pemasukan->sum('jumlah_bayar');

        // Summary by payment method
        $paymentSummary = [
            'E-Wallet' => $pemasukan->where('metode_pembayaran', 'E-Wallet')->sum('jumlah_bayar'),
            'Transfer' => $pemasukan->where('metode_pembayaran', 'Transfer')->sum('jumlah_bayar'),
            'Cash' => $pemasukan->where('metode_pembayaran', 'Cash')->sum('jumlah_bayar'),
        ];

        return view('owner.laporan.pemasukan', compact(
            'pemasukan', 
            'totalPemasukan', 
            'paymentSummary',
            'startDate',
            'endDate'
        ));
    }

    public function pengeluaran(Request $request)
    {
        // Untuk pengeluaran, kita bisa menggunakan tabel terpisah atau menganggap biaya operasional
        // Saat ini kita akan return view dengan data statis/demo
        
        $pengeluaran = [];
        $totalPengeluaran = 0;

        // Demo data - dalam implementasi real, ini akan dari database
        $demoPengeluaran = [
            ['kategori' => 'Gaji Karyawan', 'jumlah' => 15000000, 'tanggal' => now()->format('Y-m-d')],
            ['kategori' => 'Sewa Tempat', 'jumlah' => 5000000, 'tanggal' => now()->format('Y-m-d')],
            ['kategori' => 'Listrik & Air', 'jumlah' => 2000000, 'tanggal' => now()->format('Y-m-d')],
            ['kategori' => 'Maintenance', 'jumlah' => 3000000, 'tanggal' => now()->format('Y-m-d')],
        ];

        $totalPengeluaran = array_sum(array_column($demoPengeluaran, 'jumlah'));

        return view('owner.laporan.pengeluaran', compact(
            'pengeluaran', 
            'totalPengeluaran',
            'demoPengeluaran'
        ));
    }

    // Export Laporan
    public function exportPemasukan(Request $request)
    {
        // Implementasi export Excel/PDF bisa ditambahkan di sini
        return back()->with('info', 'Fitur export akan segera tersedia.');
    }
}