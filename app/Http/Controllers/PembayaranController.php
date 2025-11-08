<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PembayaranController extends Controller
{
    public function showForm($pemesananId)
    {
        $pemesanan = Pemesanan::with(['jadwal.film', 'kursi'])->findOrFail($pemesananId);
        
        if ($pemesanan->user_id !== Auth::id()) {
            abort(403);
        }

        // Jika sudah ada pembayaran, redirect ke invoice
        if ($pemesanan->pembayaran) {
            return redirect()->route('invoice.show', $pemesanan->id);
        }

        return view('pembayaran.form', compact('pemesanan'));
    }

    public function prosesPembayaran(Request $request, $pemesananId)
    {
        $pemesanan = Pemesanan::with(['user', 'jadwal.film'])->findOrFail($pemesananId);

        if ($pemesanan->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'metode_pembayaran' => 'required|in:E-Wallet,Cash,Transfer,Online'
        ]);

        // Untuk semua metode, status awal adalah Pending
        return $this->processPayment($pemesanan, $request->metode_pembayaran);
    }

    private function processPayment($pemesanan, $metode)
{
    Log::info('=== PROCESS PAYMENT STARTED ===');
    Log::info('Pemesanan ID: ' . $pemesanan->id);
    Log::info('Metode: ' . $metode);

    // Simpan data pembayaran dengan status pending
    $pembayaran = Pembayaran::create([
        'pemesanan_id' => $pemesanan->id,
        'metode_pembayaran' => $metode,
        'tanggal_bayar' => null, // Belum bayar, menunggu konfirmasi kasir
        'jumlah_bayar' => $pemesanan->total_harga,
        'status_pembayaran' => 'pending', // Status pembayaran: pending, success, failed
        'kode_pembayaran' => 'PAY-' . $pemesanan->kode_pemesanan . '-' . time(),
        'kasir_id' => null // Akan diisi ketika dikonfirmasi kasir
    ]);

    // Update status pemesanan menjadi Menunggu (bukan Pending)
    $pemesanan->update(['status' => 'Menunggu']); // ⬅️ GUNAKAN 'Menunggu'

    Log::info('Pembayaran record created: ' . $pembayaran->id);

    return redirect()->route('invoice.show', $pemesanan->id)
        ->with('success', 'Pesanan berhasil dibuat! Menunggu konfirmasi kasir.');
}

    // ==================== KASIR AREA ====================

    /**
     * Show list pesanan pending untuk kasir
     */
    /**
 * Show list pesanan pending untuk kasir
 */
public function listPending()
{
    // Hanya kasir, admin, owner yang bisa akses
    if (!in_array(Auth::user()->role, ['kasir', 'admin', 'owner'])) {
        abort(403);
    }

    $pesananPending = Pemesanan::with(['user', 'jadwal.film', 'kursi', 'pembayaran'])
        ->where('status', 'Menunggu') // ⬅️ GUNAKAN 'Menunggu' BUKAN 'Pending'
        ->orderBy('created_at', 'desc')
        ->get();

    return view('pembayaran.list-pending', compact('pesananPending'));
}

    /**
     * Konfirmasi pembayaran oleh kasir
     */
    /**
 * Konfirmasi pembayaran oleh kasir
 */
public function konfirmasiPembayaran($pemesananId)
{
    if (!in_array(Auth::user()->role, ['kasir', 'admin', 'owner'])) {
        abort(403);
    }

    $pemesanan = Pemesanan::with('pembayaran')->findOrFail($pemesananId);
    
    // Pastikan status masih Menunggu
    if ($pemesanan->status !== 'Menunggu') { // ⬅️ GUNAKAN 'Menunggu'
        return redirect()->back()->with('error', 'Pesanan sudah dikonfirmasi sebelumnya.');
    }

    // Update pembayaran
    $pemesanan->pembayaran->update([
        'status_pembayaran' => 'success', // ⬅️ TAMBAH '_pembayaran'
        'tanggal_bayar' => now(),
        'kasir_id' => Auth::id() // Catat kasir yang mengkonfirmasi
    ]);

    // Update status pemesanan
    $pemesanan->update(['status' => 'Dibayar']);

    Log::info('Pembayaran dikonfirmasi oleh kasir', [
        'kasir_id' => Auth::id(),
        'pemesanan_id' => $pemesanan->id,
        'pembayaran_id' => $pemesanan->pembayaran->id
    ]);

    return redirect()->route('pembayaran.listPending')
        ->with('success', 'Pembayaran berhasil dikonfirmasi!');
}

    /**
     * Tolak pembayaran oleh kasir
     */
    /**
 * Tolak pembayaran oleh kasir
 */
public function tolakPembayaran(Request $request, $pemesananId)
{
    if (!in_array(Auth::user()->role, ['kasir', 'admin', 'owner'])) {
        abort(403);
    }

    $request->validate([
        'alasan_penolakan' => 'required|string|max:255'
    ]);

    $pemesanan = Pemesanan::with('pembayaran')->findOrFail($pemesananId);
    
    if ($pemesanan->status !== 'Menunggu') { // ⬅️ GUNAKAN 'Menunggu'
        return redirect()->back()->with('error', 'Pesanan sudah diproses sebelumnya.');
    }

    // Update pembayaran
    $pemesanan->pembayaran->update([
        'status_pembayaran' => 'failed', // ⬅️ TAMBAH '_pembayaran'
        'alasan_penolakan' => $request->alasan_penolakan,
        'kasir_id' => Auth::id()
    ]);

    // Update status pemesanan
    $pemesanan->update(['status' => 'Dibatalkan']);

    Log::info('Pembayaran ditolak oleh kasir', [
        'kasir_id' => Auth::id(),
        'pemesanan_id' => $pemesanan->id,
        'alasan' => $request->alasan_penolakan
    ]);

    return redirect()->route('pembayaran.listPending')
        ->with('success', 'Pembayaran berhasil ditolak!');
}

    // ==================== INVOICE & CALLBACKS ====================

    public function showInvoice($pemesananId)
    {
        $pemesanan = Pemesanan::with(['user', 'jadwal.film', 'kursi', 'pembayaran'])
            ->findOrFail($pemesananId);

        // User hanya bisa lihat invoice sendiri, kecuali staff
        if ($pemesanan->user_id !== Auth::id() && !in_array(Auth::user()->role, ['admin', 'owner', 'kasir'])) {
            abort(403);
        }

        return view('pembayaran.invoice', compact('pemesanan'));
    }

    // Callback untuk simulasi (jika masih diperlukan)
    // Callback untuk simulasi (jika masih diperlukan)
public function paymentFinish(Request $request)
{
    $orderId = $request->order_id;
    
    if (!$orderId) {
        return redirect()->route('pemesanan.riwayat')
            ->with('error', 'Data pembayaran tidak valid.');
    }

    // ⬅️ GUNAKAN kode_pembayaran BUKAN order_id
    $pembayaran = Pembayaran::where('kode_pembayaran', $orderId)->first();

    if ($pembayaran && $pembayaran->pemesanan) {
        // Untuk sistem kasir, tetap status pending sampai dikonfirmasi
        if ($pembayaran->status_pembayaran === 'pending') { // ⬅️ GUNAKAN status_pembayaran
            return redirect()->route('invoice.show', $pembayaran->pemesanan_id)
                ->with('info', 'Pembayaran sedang menunggu konfirmasi kasir. Silakan tunjukkan invoice ini ke kasir.');
        }
    }

    return redirect()->route('pemesanan.riwayat')
        ->with('error', 'Pembayaran tidak ditemukan.');
}

    public function paymentError(Request $request)
    {
        return redirect()->route('pemesanan.riwayat')
            ->with('error', 'Terjadi kesalahan dalam proses pembayaran. Silakan hubungi kasir.');
    }

    public function paymentPending(Request $request)
    {
        return redirect()->route('pemesanan.riwayat')
            ->with('info', 'Pembayaran Anda sedang menunggu konfirmasi kasir.');
    }
}