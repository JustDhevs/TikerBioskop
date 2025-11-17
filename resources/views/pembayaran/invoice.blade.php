@extends('layouts.app')

@section('title', 'Invoice - ' . $pemesanan->kode_pemesanan)

@section('content')
<div class="container py-5 invoice-page">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Invoice Card -->
            <div class="card shadow-lg">
                <div class="card-header bg-success text-white text-center py-4">
                    <h1 class="mb-0">
                        <i class="fas fa-receipt me-2"></i>INVOICE
                    </h1>
                    <p class="mb-0 mt-2">TIXKOM - Tiket Bioskop Online</p>
                </div>
                
                <div class="card-body p-4">
                    <!-- Header Info -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Detail Pelanggan:</h5>
                            <p class="mb-1">
                                <strong>{{ $pemesanan->user->nama }}</strong><br>
                                {{ $pemesanan->user->email }}<br>
                                {{ $pemesanan->user->no_hp ?? '-' }}
                            </p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <h5>Informasi Invoice:</h5>
                            <p class="mb-1">
                                <strong>Kode: {{ $pemesanan->kode_pemesanan }}</strong><br>
                                Tanggal: {{ $pemesanan->tanggal_pesan_formatted }}<br>
                                Status: 
                                @if($pemesanan->status == 'Dibayar')
                                    <span class="badge bg-success">{{ $pemesanan->status }}</span>
                                @elseif($pemesanan->status == 'Pending')
                                    <span class="badge bg-warning text-dark">{{ $pemesanan->status }}</span>
                                @else
                                    <span class="badge bg-danger">{{ $pemesanan->status }}</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <hr>

                    <!-- Film Details -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <img src="{{ $pemesanan->jadwal->film->poster ? asset('storage/' . $pemesanan->jadwal->film->poster) : 'https://via.placeholder.com/150x200?text=No+Poster' }}" 
                                 alt="{{ $pemesanan->jadwal->film->judul }}" 
                                 class="img-fluid rounded">
                        </div>
                        <div class="col-md-9">
                            <h4 class="text-primary">{{ $pemesanan->jadwal->film->judul }}</h4>
                            <p class="text-muted mb-2">{{ $pemesanan->jadwal->film->sinopsis }}</p>
                            
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <strong>Genre:</strong> {{ $pemesanan->jadwal->film->genre }}<br>
                                    <strong>Durasi:</strong> {{ $pemesanan->jadwal->film->durasi }} menit
                                </div>
                                <div class="col-md-6">
                                    <strong>Studio:</strong> {{ $pemesanan->jadwal->studio }}<br>
                                    <strong>Tanggal:</strong> {{ $pemesanan->jadwal->tanggal_formatted }}
                                </div>
                            </div>
                            
                            <div class="mt-2">
                                <strong>Jam Tayang:</strong> 
                                <span class="badge bg-primary">
                                    {{ $pemesanan->jadwal->jam_formatted }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Seat Details -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5>Detail Kursi:</h5>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($pemesanan->kursi as $kursi)
                                <span class="badge bg-secondary fs-6 p-2">{{ $kursi->kode_kursi }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Payment Details -->
                    @if($pemesanan->pembayaran)
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5>Detail Pembayaran:</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td><strong>Metode Pembayaran</strong></td>
                                            <td>{{ $pemesanan->pembayaran->metode_pembayaran }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status Pembayaran</strong></td>
                                            <td>
                                                @if($pemesanan->pembayaran->status_pembayaran == 'success')
                                                    <span class="badge bg-success">Berhasil</span>
                                                @elseif($pemesanan->pembayaran->status_pembayaran == 'pending')
                                                    <span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>
                                                @else
                                                    <span class="badge bg-danger">Gagal</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @if($pemesanan->pembayaran->tanggal_bayar)
                                        <tr>
                                            <td><strong>Tanggal Bayar</strong></td>
                                            <td>{{ $pemesanan->pembayaran->tanggal_bayar_formatted }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td><strong>Jumlah Bayar</strong></td>
                                            <td class="text-success fw-bold">Rp {{ number_format($pemesanan->pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                                        </tr>
                                        @if($pemesanan->pembayaran->kasir)
                                        <tr>
                                            <td><strong>Kasir</strong></td>
                                            <td>{{ $pemesanan->pembayaran->kasir->nama }}</td>
                                        </tr>
                                        @endif
                                        @if($pemesanan->pembayaran->alasan_penolakan)
                                        <tr>
                                            <td><strong>Alasan Penolakan</strong></td>
                                            <td class="text-danger">{{ $pemesanan->pembayaran->alasan_penolakan }}</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Price Summary -->
                    <div class="row">
                        <div class="col-md-6 offset-md-6">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td><strong>Harga per Tiket</strong></td>
                                            <td>Rp {{ number_format($pemesanan->jadwal->film->harga->nominal, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Jumlah Tiket</strong></td>
                                            <td>{{ $pemesanan->kursi->count() }}</td>
                                        </tr>
                                        <tr class="table-success">
                                            <td><strong>Total Pembayaran</strong></td>
                                            <td class="fw-bold">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Status Information -->
                    @if($pemesanan->status == 'Pending')
                    <div class="alert alert-info mt-4">
                        <h6><i class="fas fa-info-circle me-2"></i>Status Pending:</h6>
                        <p class="mb-2">Pesanan Anda sedang menunggu konfirmasi pembayaran oleh kasir.</p>
                        <ul class="mb-0">
                            <li>Tunjukkan invoice ini ke kasir untuk melakukan pembayaran</li>
                            <li>Pembayaran dapat dilakukan via Cash, Transfer, atau E-Wallet</li>
                            <li>Status akan berubah otomatis setelah dikonfirmasi kasir</li>
                        </ul>
                    </div>
                    @elseif($pemesanan->status == 'Dibayar')
                    <div class="alert alert-success mt-4">
                        <h6><i class="fas fa-check-circle me-2"></i>Pembayaran Berhasil:</h6>
                        <p class="mb-2">Pembayaran Anda telah dikonfirmasi. Tiket sudah aktif!</p>
                    </div>
                    @elseif($pemesanan->status == 'Dibatalkan')
                    <div class="alert alert-danger mt-4">
                        <h6><i class="fas fa-times-circle me-2"></i>Pesanan Dibatalkan:</h6>
                        <p class="mb-2">Pesanan Anda telah dibatalkan.</p>
                        @if($pemesanan->pembayaran && $pemesanan->pembayaran->alasan_penolakan)
                        <p><strong>Alasan:</strong> {{ $pemesanan->pembayaran->alasan_penolakan }}</p>
                        @endif
                    </div>
                    @endif

                    <!-- Important Notes -->
                    <div class="alert alert-warning mt-4">
                        <h6><i class="fas fa-exclamation-triangle me-2"></i>Informasi Penting:</h6>
                        <ul class="mb-0">
                            <li>Tunjukkan invoice ini saat masuk ke bioskop</li>
                            <li>Datang 30 menit sebelum film dimulai</li>
                            <li>Tiket tidak dapat dikembalikan atau diuangkan</li>
                            <li>Dilarang merekam film selama pemutaran</li>
                        </ul>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('pemesanan.riwayat') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Riwayat
                        </a>
                        <div class="btn-group">
                            <button onclick="window.print()" class="btn btn-primary">
                                <i class="fas fa-print me-2"></i>Print Invoice
                            </button>
                            <a href="{{ route('home') }}" class="btn btn-success">
                                <i class="fas fa-film me-2"></i>Pesan Lagi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .navbar, .footer, .btn {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .card-header {
        background: #198754 !important;
        -webkit-print-color-adjust: exact;
    }
}
</style>
@endsection