<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\ProfileController;

// Admin Controllers
use App\Http\Controllers\Admin\FilmController as AdminFilmController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwalController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\HargaController as AdminHargaController;
use App\Http\Controllers\Admin\KasirController as AdminKasirController;
use App\Http\Controllers\Admin\KursiController as AdminKursiController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PemesananController as AdminPemesananController;

// Owner Controllers
use App\Http\Controllers\Owner\LaporanController as OwnerLaporanController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;

// Kasir Controllers
use App\Http\Controllers\Kasir\TiketController as KasirTiketController;
use App\Http\Controllers\Kasir\DashboardController as KasirDashboardController;

use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/film/{id}', [HomeController::class, 'showFilm'])->name('film.detail');
Route::get('/film/status/{status}', [HomeController::class, 'filmByStatus'])->name('film.status');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes - User
Route::middleware(['auth'])->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Pemesanan
    Route::get('/pemesanan/jadwal/{filmId}', [PemesananController::class, 'pilihJadwal'])->name('pemesanan.jadwal');
    Route::get('/pemesanan/kursi/{jadwalId}', [PemesananController::class, 'pilihKursi'])->name('pemesanan.kursi');
    Route::post('/pemesanan/proses', [PemesananController::class, 'prosesPemesanan'])->name('pemesanan.proses');
    Route::get('/pemesanan/riwayat', [PemesananController::class, 'riwayat'])->name('pemesanan.riwayat');

    // Pembayaran
    Route::get('/pembayaran/{pemesananId}', [PembayaranController::class, 'showForm'])->name('pembayaran.form');
    Route::post('/pembayaran/{pemesananId}', [PembayaranController::class, 'prosesPembayaran'])->name('pembayaran.proses');
    Route::get('/invoice/{pemesananId}', [PembayaranController::class, 'showInvoice'])->name('invoice.show');

    // Callback Routes untuk simulasi
    Route::get('/pembayaran/finish', [PembayaranController::class, 'paymentFinish'])->name('pembayaran.finish');
    Route::get('/pembayaran/error', [PembayaranController::class, 'paymentError'])->name('pembayaran.error');
    Route::get('/pembayaran/pending', [PembayaranController::class, 'paymentPending'])->name('pembayaran.pending');

    // Route untuk manual update status (testing di localhost)
    Route::get('/payment/manual-update/{order_id}/{status}', [PembayaranController::class, 'manualUpdate'])
        ->name('payment.manual.update');
});

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // Resource Routes
    Route::resource('film', AdminFilmController::class)->names('admin.film');
    Route::resource('jadwal', AdminJadwalController::class)->names('admin.jadwal');
    Route::resource('user', AdminUserController::class)->names('admin.user');
    Route::resource('harga', AdminHargaController::class)->names('admin.harga');
    Route::resource('kasir', AdminKasirController::class)->names('admin.kasir');
    Route::resource('kursi', AdminKursiController::class)->names('admin.kursi');
    
    // Pemesanan Routes - MANUAL ROUTES
    Route::get('/pemesanan', [AdminPemesananController::class, 'index'])->name('admin.pemesanan.index');
    Route::get('/pemesanan/{id}', [AdminPemesananController::class, 'show'])->name('admin.pemesanan.show');
    Route::get('/pemesanan/{id}/edit', [AdminPemesananController::class, 'edit'])->name('admin.pemesanan.edit');
    Route::put('/pemesanan/{id}', [AdminPemesananController::class, 'update'])->name('admin.pemesanan.update');
    Route::delete('/pemesanan/{id}', [AdminPemesananController::class, 'destroy'])->name('admin.pemesanan.destroy');
});

// Owner Routes
Route::prefix('owner')->middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('owner.dashboard');

    Route::get('/laporan', [OwnerLaporanController::class, 'index'])->name('owner.laporan');
    Route::get('/laporan/pemasukan', [OwnerLaporanController::class, 'pemasukan'])->name('owner.laporan.pemasukan');
    Route::get('/laporan/pengeluaran', [OwnerLaporanController::class, 'pengeluaran'])->name('owner.laporan.pengeluaran');
    Route::get('/laporan/export', [OwnerLaporanController::class, 'exportPemasukan'])->name('owner.laporan.export');
});

// Kasir Routes
Route::prefix('kasir')->middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/dashboard', [KasirDashboardController::class, 'index'])->name('kasir.dashboard');

    // Tiket Offline
    Route::get('/tiket/offline', [KasirTiketController::class, 'createOffline'])->name('kasir.tiket.offline');
    Route::post('/tiket/offline', [KasirTiketController::class, 'storeOffline'])->name('kasir.tiket.offline.store');
    
    // Tiket Online - Konfirmasi pembayaran
    Route::get('/tiket/online', [KasirTiketController::class, 'indexOnline'])->name('kasir.tiket.online');
    Route::get('/tiket/cetak/{pemesananId}', [KasirTiketController::class, 'cetakTiket'])->name('kasir.tiket.cetak');
    
    // Konfirmasi pembayaran oleh kasir
    Route::get('/pesanan-pending', [PembayaranController::class, 'listPending'])->name('pembayaran.listPending');
    Route::post('/konfirmasi/{pemesananId}', [PembayaranController::class, 'konfirmasiPembayaran'])->name('pembayaran.konfirmasi');
    Route::post('/tolak/{pemesananId}', [PembayaranController::class, 'tolakPembayaran'])->name('pembayaran.tolak');
});