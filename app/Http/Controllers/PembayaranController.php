<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Midtrans\Snap;
use Midtrans\Notification;
use Midtrans\Config;

class PembayaranController extends Controller
{
    public function __construct()
    {
        // Setup Midtrans config
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    // ======================
    // USER AREA - ONLINE PAYMENT ONLY
    // ======================

    public function showForm($pemesananId)
    {
        $pemesanan = Pemesanan::with(['jadwal.film', 'kursi'])
                            ->findOrFail($pemesananId);

        // Setup Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        try {
            $transactionDetails = [
                'order_id' => $pemesanan->kode_pemesanan . '-' . time(),
                'gross_amount' => $pemesanan->total_harga,
            ];

            $customerDetails = [
                'first_name' => auth()->user()->name,
                'email' => auth()->user()->email,
            ];

            $transactionData = [
                'transaction_details' => $transactionDetails,
                'customer_details' => $customerDetails,
            ];

            // Get Snap Token
            $snapToken = Snap::getSnapToken($transactionData);
            
            // Update pemesanan dengan snap token
            $pemesanan->update([
                'snap_token' => $snapToken,
                'order_id' => $transactionDetails['order_id'],
            ]);

            return view('pembayaran.form', compact('pemesanan', 'snapToken'));

        } catch (\Exception $e) {
            \Log::error('Midtrans Error: ' . $e->getMessage());
            
            // Fallback ke metode manual jika Midtrans error
            return view('pembayaran.form', compact('pemesanan'))->with('error', 'Payment gateway sedang gangguan, silakan gunakan metode manual.');
        }
    }
    public function generateSnapToken($pemesananId)
{
    try {
        $pemesanan = Pemesanan::with(['jadwal.film'])->findOrFail($pemesananId);

        // Setup Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;
        
        // Force disable SSL verification
        Config::$curlOptions = [
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_RETURNTRANSFER => true,
        ];

        $transactionDetails = [
            'order_id' => $pemesanan->kode_pemesanan . '-' . time(),
            'gross_amount' => $pemesanan->total_harga,
        ];

        $customerDetails = [
            'first_name' => auth()->user()->name,
            'email' => auth()->user()->email,
        ];

        $itemDetails = [[
            'id' => $pemesanan->id,
            'price' => $pemesanan->total_harga,
            'quantity' => 1,
            'name' => 'Tiket ' . $pemesanan->jadwal->film->judul,
        ]];

        $transactionData = [
            'transaction_details' => $transactionDetails,
            'customer_details' => $customerDetails,
            'item_details' => $itemDetails,
        ];

        // Method alternatif jika masih error
        $snapToken = $this->getSnapTokenAlternative($transactionData);

        // Update pemesanan
        $pemesanan->update([
            'snap_token' => $snapToken,
            'order_id' => $transactionDetails['order_id'],
            'metode_pembayaran' => 'midtrans'
        ]);

        return response()->json([
            'success' => true,
            'snap_token' => $snapToken
        ]);

    } catch (\Exception $e) {
        \Log::error('Midtrans Error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Gagal generate payment token: ' . $e->getMessage()
        ], 500);
    }
}

// Method alternatif menggunakan Guzzle
private function getSnapTokenAlternative($transactionData)
{
    $client = new \GuzzleHttp\Client([
        'verify' => false, // Disable SSL verification
        'timeout' => 30,
    ]);

    $response = $client->post('https://app.sandbox.midtrans.com/snap/v1/transactions', [
        'headers' => [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'Authorization' => 'Basic ' . base64_encode(config('midtrans.server_key') . ':'),
        ],
        'json' => $transactionData
    ]);

    $result = json_decode($response->getBody(), true);
    return $result['token'];
}
    /**
     * Process Online Payment via Midtrans
     */
    private function processOnlinePayment($pemesanan)
    {
        try {
            Log::info('=== PROCESS ONLINE PAYMENT STARTED ===', [
                'pemesanan_id' => $pemesanan->id,
                'user_id' => Auth::id()
            ]);

            // Generate unique order ID
            $orderId = 'TIX-' . $pemesanan->kode_pemesanan . '-' . time();
            
            $params = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => $pemesanan->total_harga,
                ],
                'customer_details' => [
                    'first_name' => $pemesanan->user->nama,
                    'email' => $pemesanan->user->email,
                    'phone' => $pemesanan->user->no_hp ?? '081234567890',
                ],
                'item_details' => [
                    [
                        'id' => $pemesanan->id,
                        'price' => $pemesanan->total_harga,
                        'quantity' => 1,
                        'name' => 'Tiket ' . $pemesanan->jadwal->film->judul,
                        'brand' => 'TIXKOM',
                        'category' => 'Entertainment',
                    ]
                ],
                'callbacks' => [
                    'finish' => route('payment.finish'),
                    'error' => route('payment.error'),
                    'pending' => route('payment.pending')
                ]
            ];

            // Get Snap Token
            $snapToken = Snap::getSnapToken($params);

            // Create pending payment record
            $pembayaran = Pembayaran::create([
                'pemesanan_id' => $pemesanan->id,
                'metode_pembayaran' => 'Online',
                'tanggal_bayar' => null,
                'jumlah_bayar' => $pemesanan->total_harga,
                'status_pembayaran' => 'pending',
                'kode_pembayaran' => $orderId,
                'bukti_pembayaran' => null,
                'kasir_id' => null,
                'midtrans_snap_token' => $snapToken,
                'midtrans_order_id' => $orderId
            ]);

            $pemesanan->update(['status' => 'Menunggu']);

            Log::info('Midtrans payment created successfully', [
                'pembayaran_id' => $pembayaran->id,
                'order_id' => $orderId,
                'pemesanan_id' => $pemesanan->id
            ]);

            // Redirect to Midtrans payment page
            return view('payment.midtrans', compact('pemesanan', 'snapToken'));

        } catch (\Exception $e) {
            Log::error('Midtrans Error: ' . $e->getMessage());
            
            return redirect()->route('pemesanan.riwayat')
                ->with('error', 'Gagal membuat pembayaran online. Silakan coba lagi.');
        }
    }

    // ======================
    // MIDTRANS NOTIFICATION HANDLER
    // ======================
    
    public function handleMidtransNotification(Request $request)
    {
        try {
            $notification = new Notification();
            
            $transaction = $notification->transaction_status;
            $type = $notification->payment_type;
            $orderId = $notification->order_id;
            $fraud = $notification->fraud_status;

            Log::info('Midtrans Notification Received:', [
                'order_id' => $orderId,
                'status' => $transaction,
                'type' => $type,
                'fraud' => $fraud
            ]);

            // Find payment by order_id
            $pembayaran = Pembayaran::where('midtrans_order_id', $orderId)->first();

            if (!$pembayaran) {
                Log::error('Payment not found for order_id: ' . $orderId);
                return response()->json(['status' => 'error', 'message' => 'Payment not found']);
            }

            $pemesanan = $pembayaran->pemesanan;

            // Update status based on transaction status
            if ($transaction == 'capture') {
                if ($type == 'credit_card') {
                    if ($fraud == 'challenge') {
                        $pembayaran->update(['status_pembayaran' => 'pending']);
                        $pemesanan->update(['status' => 'Menunggu']);
                    } else {
                        $this->markPaymentSuccess($pembayaran, $pemesanan);
                    }
                }
            } elseif ($transaction == 'settlement') {
                $this->markPaymentSuccess($pembayaran, $pemesanan);
            } elseif ($transaction == 'pending') {
                $pembayaran->update(['status_pembayaran' => 'pending']);
                $pemesanan->update(['status' => 'Menunggu']);
            } elseif ($transaction == 'deny' || $transaction == 'expire' || $transaction == 'cancel') {
                $pembayaran->update(['status_pembayaran' => 'failed']);
                $pemesanan->update(['status' => 'Dibatalkan']);
            }

            Log::info('Payment status updated via notification', [
                'pembayaran_id' => $pembayaran->id,
                'new_status' => $pembayaran->status_pembayaran,
                'pemesanan_status' => $pemesanan->status
            ]);

            return response()->json(['status' => 'success']);

        } catch (\Exception $e) {
            Log::error('Notification Error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    /**
     * Mark payment as successful
     */
    private function markPaymentSuccess($pembayaran, $pemesanan)
    {
        $pembayaran->update([
            'status_pembayaran' => 'success',
            'tanggal_bayar' => now(),
            'midtrans_payment_type' => $pembayaran->midtrans_payment_type ?? 'online'
        ]);
        
        $pemesanan->update(['status' => 'Dibayar']);
        
        Log::info('Payment marked as success', [
            'pembayaran_id' => $pembayaran->id,
            'pemesanan_id' => $pemesanan->id
        ]);
    }

    // ======================
    // MIDTRANS CALLBACK PAGES
    // ======================

    public function paymentFinish(Request $request)
{
    $orderId = $request->query('order_id');
    
    \Log::info('Payment finish callback', ['order_id' => $orderId]);

    if (!$orderId) {
        return redirect()->route('pemesanan.riwayat')
            ->with('error', 'Data pembayaran tidak valid.');
    }

    try {
        // CARI PEMESANAN BERDASARKAN order_id DI TABEL pemesanan, BUKAN pembayaran
        $pemesanan = Pemesanan::where('order_id', $orderId)->first();

        if (!$pemesanan) {
            \Log::error('Pemesanan tidak ditemukan', ['order_id' => $orderId]);
            return redirect()->route('pemesanan.riwayat')
                ->with('error', 'Data pemesanan tidak ditemukan.');
        }

        \Log::info('Pemesanan ditemukan', [
            'pemesanan_id' => $pemesanan->id,
            'status_sebelum' => $pemesanan->status
        ]);

        // UPDATE STATUS PEMESANAN JADI PAID
        $pemesanan->update([
            'status' => 'paid',
            'metode_pembayaran' => 'midtrans'
        ]);

        // UPDATE STATUS KURSI JADI TERISI
        $pemesanan->kursi()->update(['status' => 'Terisi']);

        \Log::info('Status updated', [
            'pemesanan_status' => 'paid',
            'kursi_updated' => $pemesanan->kursi->count()
        ]);

        // REDIRECT KE INVOICE DENGAN SUKSES
        return redirect()->route('invoice.show', $pemesanan->id)
            ->with('success', 'Pembayaran berhasil! Tiket Anda sudah aktif.');

    } catch (\Exception $e) {
        \Log::error('Error in paymentFinish: ' . $e->getMessage());
        return redirect()->route('pemesanan.riwayat')
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}

    public function paymentPending(Request $request)
{
    $orderId = $request->query('order_id');
    
    \Log::info('Payment pending callback', ['order_id' => $orderId]);

    if (!$orderId) {
        return redirect()->route('pemesanan.riwayat')
            ->with('error', 'Data pembayaran tidak valid.');
    }

    try {
        $pemesanan = Pemesanan::where('order_id', $orderId)->first();

        if ($pemesanan) {
            $pemesanan->update(['status' => 'pending']);
        }

        return redirect()->route('invoice.show', $pemesanan->id)
            ->with('info', 'Pembayaran sedang diproses. Status akan diperbarui otomatis.');

    } catch (\Exception $e) {
        \Log::error('Error in paymentPending: ' . $e->getMessage());
        return redirect()->route('pemesanan.riwayat')
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}

public function paymentError(Request $request)
{
    $orderId = $request->query('order_id');
    
    \Log::info('Payment error callback', ['order_id' => $orderId]);

    if (!$orderId) {
        return redirect()->route('pemesanan.riwayat')
            ->with('error', 'Data pembayaran tidak valid.');
    }

    try {
        $pemesanan = Pemesanan::where('order_id', $orderId)->first();

        if ($pemesanan) {
            $pemesanan->update(['status' => 'failed']);
            
            // KEMBALIKAN STATUS KURSI JADI TERSEDIA
            $pemesanan->kursi()->update(['status' => 'Tersedia']);
        }

        return redirect()->route('invoice.show', $pemesanan->id)
            ->with('error', 'Pembayaran gagal. Silakan coba lagi.');

    } catch (\Exception $e) {
        \Log::error('Error in paymentError: ' . $e->getMessage());
        return redirect()->route('pemesanan.riwayat')
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}

    // ======================
    // MANUAL STATUS CHECK (For Development)
    // ======================
    
    public function checkPaymentStatus($pemesananId)
    {
        $pemesanan = Pemesanan::findOrFail($pemesananId);
        $pembayaran = $pemesanan->pembayaran;

        if (!$pembayaran || !$pembayaran->midtrans_order_id) {
            return back()->with('error', 'Tidak ada data pembayaran online.');
        }

        try {
            $status = \Midtrans\Transaction::status($pembayaran->midtrans_order_id);
            
            Log::info('Manual Status Check:', [
                'order_id' => $pembayaran->midtrans_order_id,
                'status' => $status->transaction_status
            ]);

            // Update local status based on Midtrans status
            if ($status->transaction_status == 'settlement') {
                $this->markPaymentSuccess($pembayaran, $pemesanan);
                return redirect()->route('invoice.show', $pemesanan->id)
                    ->with('success', 'Pembayaran berhasil! Status telah diperbarui.');
            } elseif ($status->transaction_status == 'pending') {
                return redirect()->route('invoice.show', $pemesanan->id)
                    ->with('info', 'Pembayaran masih pending: ' . $status->status_message);
            } else {
                return redirect()->route('invoice.show', $pemesanan->id)
                    ->with('error', 'Status pembayaran: ' . $status->transaction_status);
            }
            
        } catch (\Exception $e) {
            Log::error('Manual Status Check Error: ' . $e->getMessage());
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    // ======================
    // KASIR AREA (Tetap sama)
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
    public function prosesPemesanan(Request $request)
{
    try {
        $validated = $request->validate([
            'jadwal_id' => 'required|exists:jadwals,id',
            'kursi_id' => 'required|array|min:1',
            'kursi_id.*' => 'exists:kursis,id'
        ]);

        // Cek ketersediaan kursi
        foreach ($validated['kursi_id'] as $kursiId) {
            $kursi = Kursi::find($kursiId);
            if (!$kursi || $kursi->status !== 'Tersedia') {
                return response()->json([
                    'success' => false,
                    'message' => 'Kursi sudah tidak tersedia'
                ], 422);
            }
        }

        // Buat pemesanan
        $pemesanan = Pemesanan::create([
            'user_id' => auth()->id(),
            'jadwal_id' => $validated['jadwal_id'],
            'kode_pemesanan' => 'TIX' . time() . auth()->id(),
            'total_harga' => $this->calculateTotal($validated['jadwal_id'], count($validated['kursi_id'])),
            'status' => 'pending',
            'metode_pembayaran' => 'midtrans' // default
        ]);

        // Attach kursi ke pemesanan
        $pemesanan->kursi()->attach($validated['kursi_id']);

        // Update status kursi menjadi dipesan
        Kursi::whereIn('id', $validated['kursi_id'])->update(['status' => 'Dipesan']);

        return response()->json([
            'success' => true,
            'pemesanan_id' => $pemesanan->id,
            'message' => 'Pemesanan berhasil dibuat'
        ]);

    } catch (\Exception $e) {
        \Log::error('Error proses pemesanan: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ], 500);
    }
}

private function calculateTotal($jadwalId, $jumlahKursi)
{
    $jadwal = Jadwal::find($jadwalId);
    return $jadwal->film->harga->nominal * $jumlahKursi;
}

public function showManualForm($pemesananId)
{
    $pemesanan = Pemesanan::with(['jadwal.film', 'kursi'])
                        ->findOrFail($pemesananId);
    
    return view('pembayaran.manual', compact('pemesanan'));
}
}
