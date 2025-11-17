<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\Jadwal;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        // Ambil semua pemesanan untuk ditampilkan
        $allOrders = Pemesanan::with(['jadwal.film', 'user', 'kursi'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Hitung statistik berdasarkan pemesanan (bukan pembayaran)
        $todayTransactions = Pemesanan::whereDate('created_at', $today)
            ->where('status', 'paid')
            ->count();

        $todayRevenue = Pemesanan::whereDate('created_at', $today)
            ->where('status', 'paid')
            ->sum('total_harga');

        $pendingOrders = Pemesanan::where('status', 'pending')->count();
        $paidOrders = Pemesanan::where('status', 'paid')->count();

        // Jadwal hari ini
        $todaySchedules = Jadwal::with(['film', 'kursi'])
            ->whereDate('tanggal', $today)
            ->orderBy('jam')
            ->get();

        // Ringkasan pembayaran berdasarkan pemesanan
        $paymentSummary = [
            'Cash' => Pemesanan::where('metode_pembayaran', 'cash')
                ->whereDate('created_at', $today)
                ->where('status', 'paid')
                ->sum('total_harga'),
            'Transfer' => Pemesanan::where('metode_pembayaran', 'transfer')
                ->whereDate('created_at', $today)
                ->where('status', 'paid')
                ->sum('total_harga'),
            'E-Wallet' => Pemesanan::where('metode_pembayaran', 'e-wallet')
                ->whereDate('created_at', $today)
                ->where('status', 'paid')
                ->sum('total_harga'),
            'Midtrans' => Pemesanan::where('metode_pembayaran', 'midtrans')
                ->whereDate('created_at', $today)
                ->where('status', 'paid')
                ->sum('total_harga'),
        ];

        return view('kasir.dashboard', compact(
            'allOrders',
            'todayTransactions', 
            'todayRevenue',
            'pendingOrders',
            'paidOrders',
            'todaySchedules',
            'paymentSummary'
        ));
    }
}