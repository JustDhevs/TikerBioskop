@extends('layouts.app')

@section('title', 'Simulasi Pembayaran - TIXKOM')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-warning text-dark text-center py-4">
                    <h2 class="mb-0">
                        <i class="fas fa-vial me-2"></i>Simulasi Pembayaran
                    </h2>
                    <p class="mb-0 mt-2">Development Mode - Localhost</p>
                </div>
                <div class="card-body p-5">
                    
                    <!-- Order Summary -->
                    <div class="alert alert-info mb-4">
                        <h5 class="alert-heading">Detail Pesanan</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Kode Pemesanan:</strong><br>
                                <strong>Film:</strong><br>
                                <strong>Tanggal Tayang:</strong><br>
                                <strong>Studio:</strong><br>
                                <strong>Kursi:</strong>
                            </div>
                            <div class="col-md-6">
                                {{ $pemesanan->kode_pemesanan }}<br>
                                <strong>{{ $pemesanan->jadwal->film->judul }}</strong><br>
                                {{ \Carbon\Carbon::parse($pemesanan->jadwal->tanggal)->format('d F Y') }} - {{ $pemesanan->jadwal->jam }}<br>
                                Studio {{ $pemesanan->jadwal->studio }}<br>
                                @foreach($pemesanan->kursi as $kursi)
                                    <span class="badge bg-primary">{{ $kursi->kode_kursi }}</span>
                                @endforeach
                            </div>
                        </div>
                        <hr>
                        <div class="text-center">
                            <h4 class="text-success mb-0">
                                Total: Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                            </h4>
                        </div>
                    </div>

                    <!-- Simulation Options -->
                    <div class="text-center mb-4">
                        <h5 class="text-primary mb-3">Pilih Simulasi Status Pembayaran:</h5>
                        <p class="text-muted">Pilih salah satu skenario untuk menguji flow pembayaran</p>
                    </div>
                    
                    <div class="row g-3">
                        <!-- Success Simulation -->
                        <div class="col-md-4">
                            <div class="card h-100 border-success">
                                <div class="card-header bg-success text-white text-center">
                                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                                    <h6 class="mb-0">Pembayaran Berhasil</h6>
                                </div>
                                <div class="card-body text-center">
                                    <p class="small text-muted">Simulasikan pembayaran yang berhasil dan tiket aktif</p>
                                    <a href="{{ route('payment.manual.update', ['order_id' => $orderId, 'status' => 'success']) }}" 
                                       class="btn btn-success btn-sm w-100">
                                        <i class="fas fa-play me-1"></i>Test Berhasil
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Simulation -->
                        <div class="col-md-4">
                            <div class="card h-100 border-warning">
                                <div class="card-header bg-warning text-dark text-center">
                                    <i class="fas fa-clock fa-2x mb-2"></i>
                                    <h6 class="mb-0">Pembayaran Pending</h6>
                                </div>
                                <div class="card-body text-center">
                                    <p class="small text-muted">Simulasikan pembayaran yang masih menunggu konfirmasi</p>
                                    <a href="{{ route('payment.manual.update', ['order_id' => $orderId, 'status' => 'pending']) }}" 
                                       class="btn btn-warning btn-sm w-100">
                                        <i class="fas fa-play me-1"></i>Test Pending
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Failed Simulation -->
                        <div class="col-md-4">
                            <div class="card h-100 border-danger">
                                <div class="card-header bg-danger text-white text-center">
                                    <i class="fas fa-times-circle fa-2x mb-2"></i>
                                    <h6 class="mb-0">Pembayaran Gagal</h6>
                                </div>
                                <div class="card-body text-center">
                                    <p class="small text-muted">Simulasikan pembayaran yang gagal atau dibatalkan</p>
                                    <a href="{{ route('payment.manual.update', ['order_id' => $orderId, 'status' => 'cancel']) }}" 
                                       class="btn btn-danger btn-sm w-100">
                                        <i class="fas fa-play me-1"></i>Test Gagal
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Test Scenarios -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border-info">
                                <div class="card-header bg-info text-white text-center">
                                    <h6 class="mb-0">Skenario Testing Tambahan</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row g-2">
                                        <div class="col-md-3">
                                            <a href="{{ route('payment.manual.update', ['order_id' => $orderId, 'status' => 'challenge']) }}" 
                                               class="btn btn-outline-info btn-sm w-100">
                                                Challenge
                                            </a>
                                        </div>
                                        <div class="col-md-3">
                                            <a href="{{ route('payment.manual.update', ['order_id' => $orderId, 'status' => 'deny']) }}" 
                                               class="btn btn-outline-danger btn-sm w-100">
                                                Deny
                                            </a>
                                        </div>
                                        <div class="col-md-3">
                                            <a href="{{ route('payment.manual.update', ['order_id' => $orderId, 'status' => 'expire']) }}" 
                                               class="btn btn-outline-secondary btn-sm w-100">
                                                Expire
                                            </a>
                                        </div>
                                        <div class="col-md-3">
                                            <a href="{{ route('pemesanan.riwayat') }}" 
                                               class="btn btn-outline-dark btn-sm w-100">
                                                Kembali
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Development Info -->
                    <div class="mt-4 alert alert-secondary">
                        <div class="d-flex">
                            <i class="fas fa-info-circle fa-2x me-3 text-info"></i>
                            <div>
                                <h6 class="alert-heading">Informasi Development</h6>
                                <p class="mb-2 small">
                                    Ini adalah halaman simulasi untuk testing di lingkungan development. 
                                    Di production, sistem akan menggunakan Midtrans asli untuk processing pembayaran.
                                </p>
                                <p class="mb-0 small">
                                    <strong>Order ID:</strong> <code>{{ $orderId }}</code><br>
                                    <strong>Environment:</strong> <span class="badge bg-warning text-dark">Localhost</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 15px;
    transition: transform 0.2s ease;
}
.card:hover {
    transform: translateY(-5px);
}
.btn {
    border-radius: 20px;
    font-weight: 600;
}
</style>
@endsection