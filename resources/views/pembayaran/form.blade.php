@extends('layouts.app')

@section('title', 'Pembayaran - TIXKOM')

@section('content')
<div class="container py-5 pembayaran-page">
    <div class="row">
        <div class="col-md-12">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('pemesanan.riwayat') }}">Riwayat</a></li>
                    <li class="breadcrumb-item active">Pembayaran</li>
                </ol>
            </nav>

            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h3 class="card-title mb-0">
                                <i class="fas fa-credit-card me-2"></i>Metode Pembayaran
                            </h3>
                        </div>
                        <div class="card-body">
                            @if(isset($snapToken))
                                <!-- MIDTRANS PAYMENT -->
                                <div class="text-center">
                                    <h4 class="text-success mb-3">
                                        <i class="fas fa-lock me-2"></i>Pembayaran Aman dengan Midtrans
                                    </h4>
                                    <p class="text-muted mb-4">Pilih metode pembayaran yang tersedia</p>
                                    
                                    <button id="pay-button" class="btn btn-success btn-lg">
                                        <i class="fas fa-credit-card me-2"></i>Bayar Sekarang - Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                                    </button>
                                    
                                    <div class="mt-4">
                                        <small class="text-muted">
                                            <i class="fas fa-shield-alt me-1"></i>
                                            Transaksi aman diproses oleh Midtrans
                                        </small>
                                    </div>
                                </div>

                                <!-- Manual Payment Fallback -->
                                <div class="mt-4 pt-4 border-top">
                                    <h6 class="text-center mb-3">Atau gunakan metode manual:</h6>
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('pembayaran.manual', $pemesanan->id) }}" class="btn btn-outline-primary">
                                            <i class="fas fa-money-bill-wave me-2"></i>Bayar Manual di Kasir
                                        </a>
                                    </div>
                                </div>
                            @else
                                <!-- MANUAL PAYMENT FALLBACK -->
                                <form method="POST" action="{{ route('pembayaran.proses', $pemesanan->id) }}" id="paymentForm" enctype="multipart/form-data">
                                    @csrf
                                    <!-- ... kode form manual yang sudah ada ... -->
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Order Summary Card -->
                    <div class="card sticky-top" style="top: 100px;">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">Ringkasan Pesanan</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Kode Pemesanan:</span>
                                <strong>{{ $pemesanan->kode_pemesanan }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Film:</span>
                                <span>{{ $pemesanan->jadwal->film->judul }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Kursi:</span>
                                <span>
                                    @foreach($pemesanan->kursi as $kursi)
                                        <span class="badge bg-secondary">{{ $kursi->kode_kursi }}</span>
                                    @endforeach
                                </span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold fs-5">
                                <span>Total:</span>
                                <span class="text-success">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(isset($snapToken))
@push('scripts')
<script type="text/javascript" 
        src="https://app.sandbox.midtrans.com/snap/snap.js" 
        data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
        
<script>
document.addEventListener('DOMContentLoaded', function() {
    const payButton = document.getElementById('pay-button');
    
    payButton.addEventListener('click', function() {
        payButton.disabled = true;
        payButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
        
        // Buka popup Midtrans
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) {
                console.log('Payment success:', result);
                window.location.href = '/payment/finish?order_id=' + result.order_id;
            },
            onPending: function(result) {
                console.log('Payment pending:', result);
                window.location.href = '/payment/pending?order_id=' + result.order_id;
            },
            onError: function(result) {
                console.log('Payment error:', result);
                window.location.href = '/payment/error?order_id=' + result.order_id;
            },
            onClose: function() {
                console.log('Popup ditutup tanpa pembayaran');
                payButton.disabled = false;
                payButton.innerHTML = '<i class="fas fa-credit-card me-2"></i>Bayar Sekarang - Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}';
            }
        });
    });
});
</script>
@endpush
@endif

@endsection