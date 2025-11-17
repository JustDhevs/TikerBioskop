<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PembayaranController extends Controller
{
    // ======================
    // USER AREA
    // ======================

    public function showForm($pemesananId)
    {
        $pemesanan = Pemesanan::with(['jadwal.film', 'kursi'])->findOrFail($pemesananId);

        if ($pemesanan->user_id !== Auth::id()) {
            abort(403);
        }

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

        // VALIDASI METODE
        $request->validate([
            'metode_pembayaran' => 'required|in:E-Wallet,Cash,Transfer,Online',
        ]);

        return $this->processPayment($pemesanan, $request);
    }

    private function processPayment($pemesanan, Request $request)
{
    $metode = $request->metode_pembayaran;

    Log::info('=== PROCESS PAYMENT STARTED ===', [
        'pemesanan_id' => $pemesanan->id,
        'metode' => $metode,
    ]);

    // ======================
    // VALIDASI FILE SESUAI METODE
    // ======================
    if ($metode !== 'Cash') {
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);
    } else {
        $request->validate([
            'bukti_pembayaran' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);
    }

    // ======================
    // UPLOAD FILE
    // ======================
    $pathBukti = null;

    if ($request->hasFile('bukti_pembayaran')) {
        $file = $request->file('bukti_pembayaran');

        // nama unik
        $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

        // simpan di disk 'public' -> storage/app/public/bukti
        $file->storeAs('bukti', $fileName, 'public');

        // path untuk database & Blade (relatif)
        $pathBukti = 'bukti/' . $fileName;
    }

    // ======================
    // SIMPAN PEMBAYARAN
    // ======================
    $pembayaran = Pembayaran::create([
        'pemesanan_id' => $pemesanan->id,
        'metode_pembayaran' => $metode,
        'tanggal_bayar' => null,
        'jumlah_bayar' => $pemesanan->total_harga,
        'status_pembayaran' => 'pending',
        'kode_pembayaran' => 'PAY-' . $pemesanan->kode_pemesanan . '-' . time(),
        'bukti_pembayaran' => $pathBukti,
        'kasir_id' => null
    ]);

    $pemesanan->update(['status' => 'Menunggu']);

    Log::info('Pembayaran berhasil dibuat', [
        'pembayaran_id' => $pembayaran->id,
        'bukti' => $pathBukti
    ]);

    return redirect()->route('invoice.show', $pemesanan->id)
        ->with('success', 'Pesanan berhasil dibuat! Menunggu konfirmasi kasir.');
}






    // ======================
    // KASIR AREA
    // ======================

    public function listPending()
    {
        if (!in_array(Auth::user()->role, ['kasir', 'admin', 'owner'])) {
            abort(403);
        }

        $pesananPending = Pemesanan::with(['user', 'jadwal.film', 'kursi', 'pembayaran'])
            ->where('status', 'Menunggu')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pembayaran.list-pending', compact('pesananPending'));
    }

    public function konfirmasiPembayaran($pemesananId)
    {
        if (!in_array(Auth::user()->role, ['kasir', 'admin', 'owner'])) {
            abort(403);
        }

        $pemesanan = Pemesanan::with('pembayaran')->findOrFail($pemesananId);

        if ($pemesanan->status !== 'Menunggu') {
            return redirect()->back()->with('error', 'Pesanan sudah dikonfirmasi sebelumnya.');
        }

        $pemesanan->pembayaran->update([
            'status_pembayaran' => 'success',
            'tanggal_bayar' => now(),
            'kasir_id' => Auth::id()
        ]);

        $pemesanan->update(['status' => 'Dibayar']);

        Log::info('Pembayaran dikonfirmasi oleh kasir', [
            'kasir_id' => Auth::id(),
            'pemesanan_id' => $pemesanan->id
        ]);

        return redirect()->route('pembayaran.listPending')
            ->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    public function tolakPembayaran(Request $request, $pemesananId)
    {
        if (!in_array(Auth::user()->role, ['kasir', 'admin', 'owner'])) {
            abort(403);
        }

        $request->validate([
            'alasan_penolakan' => 'required|string|max:255'
        ]);

        $pemesanan = Pemesanan::with('pembayaran')->findOrFail($pemesananId);

        if ($pemesanan->status !== 'Menunggu') {
            return redirect()->back()->with('error', 'Pesanan sudah diproses sebelumnya.');
        }

        $pemesanan->pembayaran->update([
            'status_pembayaran' => 'failed',
            'alasan_penolakan' => $request->alasan_penolakan,
            'kasir_id' => Auth::id()
        ]);

        $pemesanan->update(['status' => 'Dibatalkan']);

        Log::info('Pembayaran ditolak', [
            'kasir_id' => Auth::id(),
            'pemesanan_id' => $pemesanan->id
        ]);

        return redirect()->route('pembayaran.listPending')
            ->with('success', 'Pembayaran berhasil ditolak!');
    }

    // ======================
    // INVOICE
    // ======================

    public function showInvoice($pemesananId)
    {
        $pemesanan = Pemesanan::with(['user', 'jadwal.film', 'kursi', 'pembayaran'])
            ->findOrFail($pemesananId);

        if ($pemesanan->user_id !== Auth::id() && !in_array(Auth::user()->role, ['admin', 'owner', 'kasir'])) {
            abort(403);
        }

        return view('pembayaran.invoice', compact('pemesanan'));
    }

    // ======================
    // MIDTRANS CALLBACK SIMULASI
    // ======================

    public function paymentFinish(Request $request)
    {
        $orderId = $request->order_id;

        if (!$orderId) {
            return redirect()->route('pemesanan.riwayat')
                ->with('error', 'Data pembayaran tidak valid.');
        }

        $pembayaran = Pembayaran::where('kode_pembayaran', $orderId)->first();

        if ($pembayaran && $pembayaran->pemesanan) {
            if ($pembayaran->status_pembayaran === 'pending') {
                return redirect()->route('invoice.show', $pembayaran->pemesanan_id)
                    ->with('info', 'Pembayaran sedang menunggu konfirmasi kasir.');
            }
        }

        return redirect()->route('pemesanan.riwayat')
            ->with('error', 'Pembayaran tidak ditemukan.');
    }

    public function paymentError(Request $request)
    {
        return redirect()->route('pemesanan.riwayat')
            ->with('error', 'Terjadi kesalahan dalam proses pembayaran.');
    }

    public function paymentPending(Request $request)
    {
        return redirect()->route('pemesanan.riwayat')
            ->with('info', 'Pembayaran sedang menunggu konfirmasi kasir.');
    }
    

}
