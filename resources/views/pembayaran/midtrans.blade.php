<!-- resources/views/payment/midtrans.blade.php -->
@extends('layouts.app')

@section('title', 'Pembayaran - TIXKOM')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h2 class="mb-0"><i class="fas fa-credit-card me-2"></i>Pembayaran Online</h2>
                    <p class="mb-0 mt-2">Lanjutkan pembayaran untuk memesan tiket Anda</p>
                </div>
                <div class="card-body p-4">
                    <!-- Order Summary -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h5 class="card-title">Detail Film</h5>
                                    <p class="mb-1"><strong>{{ $pemesanan->jadwal->film->judul }}</strong></p>
                                    <p class="mb-1 text-muted small">{{ $pemesanan->jadwal->film->genre }}</p>
                                    <p class="mb-1">{{ $pemesanan->jadwal->tanggal_formatted }}</p>
                                    <p class="mb-0">{{ $pemesanan->jadwal->jam_formatted }} - Studio {{ $pemesanan->jadwal->studio }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h5 class="card-title">Detail Kursi</h5>
                                    <div class="mb-2">
                                        @foreach($pemesanan->kursi as $kursi)
                                            <span class="badge bg-primary me-1">{{ $kursi->kode_kursi }}</span>
                                        @endforeach
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold">Total:</span>
                                        <span class="text-success fw-bold fs-4">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Container -->
                    <div id="midtrans-payment" class="text-center">
                        <p>Mengarahkan ke halaman pembayaran...</p>
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>

                    <!-- Manual Check Button (for development) -->
                    @if(!config('midtrans.is_production'))
                    <div class="alert alert-warning mt-3">
                        <small>
                            <i class="fas fa-info-circle me-1"></i>
                            Development Mode: 
                            <a href="{{ route('payment.check-status', $pemesanan->id) }}" 
                               class="alert-link">Check Status Manual</a>
                            jika pembayaran tidak update otomatis
                        </small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Midtrans SDK -->
<script type="text/javascript" 
        src="https://app.sandbox.midtrans.com/snap/snap.js" 
        data-client-key="{{ config('midtrans.client_key') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Langsung embed Midtrans Snap dengan token yang sudah ada
    window.snap.pay('{{ $snapToken }}', {
        onSuccess: function(result) {
            console.log('Payment Success:', result);
            window.location.href = '{{ route("payment.finish") }}?order_id=' + result.order_id;
        },
        onPending: function(result) {
            console.log('Payment Pending:', result);
            window.location.href = '{{ route("payment.pending") }}?order_id=' + result.order_id;
        },
        onError: function(result) {
            console.log('Payment Error:', result);
            window.location.href = '{{ route("payment.error") }}';
        },
        onClose: function() {
            console.log('Customer closed the popup');
            // Optional: Redirect back to booking history
            window.location.href = '{{ route("pemesanan.riwayat") }}';
        }
    });
});
</script>
@endsection