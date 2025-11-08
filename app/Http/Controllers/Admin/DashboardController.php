<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\User;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalFilms = Film::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalPemesanan = Pemesanan::count();
        $totalRevenue = Pembayaran::sum('jumlah_bayar');

        $filmStatus = [
            'Play Now' => Film::where('status', 'Play Now')->count(),
            'Coming Soon' => Film::where('status', 'Coming Soon')->count(),
            'History' => Film::where('status', 'History')->count(),
        ];

        $recentPemesanan = Pemesanan::with(['jadwal.film'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalFilms',
            'totalUsers', 
            'totalPemesanan',
            'totalRevenue',
            'filmStatus',
            'recentPemesanan'
        ));
    }
}