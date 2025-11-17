<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\Jadwal;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $allOrders = Pemesanan::with('jadwal.film', 'user')->orderBy('created_at', 'desc')->get();
        $todayTransactions = Pembayaran::where('kasir_id', auth()->id())
            ->whereDate('tanggal_bayar', $today)
            ->count();

        $todayRevenue = Pembayaran::where('kasir_id', auth()->id())
            ->whereDate('tanggal_bayar', $today)
            ->sum('jumlah_bayar');

        $pendingOnlineOrders = Pemesanan::where('status', 'Menunggu')
            ->whereNotNull('user_id')
            ->count();

        $offlineTicketsToday = Pemesanan::where('status', 'Dibayar')
            ->whereNull('user_id')
            ->whereDate('created_at', $today)
            ->count();

        $todaySchedules = Jadwal::with(['film', 'kursi'])
            ->whereDate('tanggal', $today)
            ->orderBy('jam')
            ->get();

        $recentTransactions = Pembayaran::with(['pemesanan.jadwal.film'])
            ->where('kasir_id', auth()->id())
            ->whereDate('tanggal_bayar', $today)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $paymentSummary = [
            'E-Wallet' => Pembayaran::where('kasir_id', auth()->id())
                ->where('metode_pembayaran', 'E-Wallet')
                ->whereDate('tanggal_bayar', $today)
                ->sum('jumlah_bayar'),
            'Transfer' => Pembayaran::where('kasir_id', auth()->id())
                ->where('metode_pembayaran', 'Transfer')
                ->whereDate('tanggal_bayar', $today)
                ->sum('jumlah_bayar'),
            'Cash' => Pembayaran::where('kasir_id', auth()->id())
                ->where('metode_pembayaran', 'Cash')
                ->whereDate('tanggal_bayar', $today)
                ->sum('jumlah_bayar'),
        ];

        return view('kasir.dashboard', compact(
            'todayTransactions',
            'todayRevenue',
            'pendingOnlineOrders',
            'offlineTicketsToday',
            'todaySchedules',
            'recentTransactions',
            'paymentSummary',
            'allOrders' 
        ));
    }
}