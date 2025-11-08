@extends('layouts.admin')

@section('title', 'Detail Pemesanan - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Pemesanan</h1>
        <a href="{{ route('admin.pemesanan.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Pemesanan</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Kode Pemesanan:</strong><br>{{ $pemesanan->kode_pemesanan }}</p>
                            <p><strong>Tanggal Pemesanan:</strong><br>{{ $pemesanan->tanggal_pesan_formatted }}</p>
                            <p><strong>Status:</strong><br>
                                @if($pemesanan->status == 'Dibayar')
                                    <span class="badge bg-success">{{ $pemesanan->status }}</span>
                                @elseif($pemesanan->status == 'Menunggu')
                                    <span class="badge bg-warning text-dark">{{ $pemesanan->status }}</span>
                                @else
                                    <span class="badge bg-danger">{{ $pemesanan->status }}</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Total Harga:</strong><br>
                                <span class="text-success fw-bold">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</span>
                            </p>
                            <p><strong>Jumlah Kursi:</strong><br>
                                <span class="badge bg-secondary">{{ $pemesanan->kursi->count() }} Kursi</span>
                            </p>
                            @if($pemesanan->pembayaran)
                            <p><strong>Metode Bayar:</strong><br>{{ $pemesanan->pembayaran->metode_pembayaran }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Film Details -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Film</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <img src="{{ $pemesanan->jadwal->film->poster ? asset('storage/' . $pemesanan->jadwal->film->poster) : 'https://via.placeholder.com/150x200?text=No+Poster' }}" 
                                 alt="{{ $pemesanan->jadwal->film->judul }}" 
                                 class="img-fluid rounded">
                        </div>
                        <div class="col-md-9">
                            <h4>{{ $pemesanan->jadwal->film->judul }}</h4>
                            <p class="text-muted">{{ $pemesanan->jadwal->film->sinopsis }}</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Genre:</strong> {{ $pemesanan->jadwal->film->genre }}<br>
                                    <strong>Durasi:</strong> {{ $pemesanan->jadwal->film->durasi }} menit
                                </div>
                                <div class="col-md-6">
                                    <strong>Studio:</strong> {{ $pemesanan->jadwal->studio }}<br>
                                    <strong>Tanggal:</strong> {{ $pemesanan->jadwal->tanggal_formatted }}<br>
                                    <strong>Jam:</strong> {{ $pemesanan->jadwal->jam_formatted }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Customer Info -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Pelanggan</h6>
                </div>
                <div class="card-body">
                    @if($pemesanan->user)
                        <p><strong>Nama:</strong><br>{{ $pemesanan->user->nama }}</p>
                        <p><strong>Email:</strong><br>{{ $pemesanan->user->email }}</p>
                        <p><strong>No. HP:</strong><br>{{ $pemesanan->user->no_hp ?? '-' }}</p>
                        <p><strong>Alamat:</strong><br>{{ $pemesanan->user->alamat ?? '-' }}</p>
                    @else
                        <p class="text-muted">Pemesanan Offline</p>
                    @endif
                </div>
            </div>

            <!-- Seat Info -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Kursi Dipilih</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($pemesanan->kursi as $kursi)
                        <span class="badge bg-primary fs-6 p-2">{{ $kursi->kode_kursi }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Payment Info -->
            @if($pemesanan->pembayaran)
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Pembayaran</h6>
                </div>
                <div class="card-body">
                    <p><strong>Metode:</strong> {{ $pemesanan->pembayaran->metode_pembayaran }}</p>
                    <p><strong>Tanggal Bayar:</strong> {{ $pemesanan->pembayaran->tanggal_bayar_formatted }}</p>
                    <p><strong>Jumlah Bayar:</strong> Rp {{ number_format($pemesanan->pembayaran->jumlah_bayar, 0, ',', '.') }}</p>
                    @if($pemesanan->pembayaran->kasir)
                    <p><strong>Kasir:</strong> {{ $pemesanan->pembayaran->kasir->nama }}</p>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection