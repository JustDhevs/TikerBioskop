@extends('layouts.app')

@section('title', 'Tiket Online - TIXKOM')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('kasir.dashboard') }}">Dashboard Kasir</a></li>
                    <li class="breadcrumb-item active">Tiket Online</li>
                </ol>
            </nav>

            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-laptop me-2"></i>Tiket Online - Menunggu Pembayaran
                    </h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($pemesanan->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kode Pemesanan</th>
                                    <th>Pelanggan</th>
                                    <th>Film & Jadwal</th>
                                    <th>Kursi</th>
                                    <th>Total</th>
                                    <th>Tanggal Pesan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pemesanan as $pesan)
                                <tr>
                                    <td>
                                        <strong class="text-primary">{{ $pesan->kode_pemesanan }}</strong>
                                        <br>
                                        <small class="text-muted">ID: {{ $pesan->id }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $pesan->user->nama }}</strong><br>
                                        <small class="text-muted">{{ $pesan->user->email }}</small>
                                        @if($pesan->user->no_hp)
                                        <br>
                                        <small class="text-muted">{{ $pesan->user->no_hp }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-bold text-primary">{{ $pesan->jadwal->film->judul }}</div>
                                        <div class="small">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ \Carbon\Carbon::parse($pesan->jadwal->tanggal)->format('d/m/Y') }}
                                            • {{ $pesan->jadwal->jam }}
                                        </div>
                                        <div class="small text-muted">
                                            <i class="fas fa-theater-masks me-1"></i>
                                            {{ $pesan->jadwal->film->genre }} • 
                                            Studio {{ $pesan->jadwal->studio }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach($pesan->kursi as $kursi)
                                            <span class="badge bg-primary">{{ $kursi->kode_kursi }}</span>
                                            @endforeach
                                        </div>
                                        <small class="text-muted">{{ $pesan->kursi->count() }} kursi</small>
                                    </td>
                                    <td>
                                        <strong class="text-success">Rp {{ number_format($pesan->total_harga, 0, ',', '.') }}</strong>
                                    </td>
                                    <td>
                                        <div class="small">
                                            {{ \Carbon\Carbon::parse($pesan->tanggal_pesan)->format('d/m/Y') }}<br>
                                            <span class="text-muted">{{ \Carbon\Carbon::parse($pesan->tanggal_pesan)->format('H:i') }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <!-- Tombol Proses Pembayaran -->
                                            <button type="button" class="btn btn-success" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#prosesModal{{ $pesan->id }}"
                                                    title="Proses Pembayaran">
                                                <i class="fas fa-cash-register"></i>
                                            </button>

                                            <!-- Tombol Cetak Tiket (Preview) -->
                                            <a href="{{ route('kasir.tiket.cetak', $pesan->id) }}" 
                                               class="btn btn-primary" 
                                               target="_blank"
                                               title="Cetak Tiket">
                                                <i class="fas fa-print"></i>
                                            </a>

                                            <!-- Tombol Detail -->
                                            <button type="button" class="btn btn-info" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#detailModal{{ $pesan->id }}"
                                                    title="Detail Pemesanan">
                                                <i class="fas fa-info-circle"></i>
                                            </button>
                                        </div>

                                        <!-- Modal Proses Pembayaran -->
                                        <div class="modal fade" id="prosesModal{{ $pesan->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-success text-white">
                                                        <h5 class="modal-title">
                                                            <i class="fas fa-cash-register me-2"></i>
                                                            Proses Pembayaran
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="{{ route('kasir.tiket.proses', $pesan->id) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="alert alert-info">
                                                                <h6 class="alert-heading">Detail Pesanan</h6>
                                                                <hr>
                                                                <div class="row">
                                                                    <div class="col-6">
                                                                        <strong>Kode:</strong><br>
                                                                        <strong>Pelanggan:</strong><br>
                                                                        <strong>Film:</strong><br>
                                                                        <strong>Total:</strong>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        {{ $pesan->kode_pemesanan }}<br>
                                                                        {{ $pesan->user->nama }}<br>
                                                                        {{ $pesan->jadwal->film->judul }}<br>
                                                                        <span class="text-success">Rp {{ number_format($pesan->total_harga, 0, ',', '.') }}</span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Pilih Metode Pembayaran</label>
                                                                <div class="border rounded p-3">
                                                                    <div class="form-check mb-2">
                                                                        <input class="form-check-input" type="radio" 
                                                                               name="metode_pembayaran" id="cash{{ $pesan->id }}" 
                                                                               value="Cash" checked>
                                                                        <label class="form-check-label" for="cash{{ $pesan->id }}">
                                                                            <i class="fas fa-money-bill-wave me-2 text-success"></i>
                                                                            <strong>Cash</strong> - Pembayaran tunai di loket
                                                                        </label>
                                                                    </div>
                                                                    <div class="form-check mb-2">
                                                                        <input class="form-check-input" type="radio" 
                                                                               name="metode_pembayaran" id="ewallet{{ $pesan->id }}" 
                                                                               value="E-Wallet">
                                                                        <label class="form-check-label" for="ewallet{{ $pesan->id }}">
                                                                            <i class="fas fa-wallet me-2 text-primary"></i>
                                                                            <strong>E-Wallet</strong> - Transfer digital
                                                                        </label>
                                                                    </div>
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" 
                                                                               name="metode_pembayaran" id="transfer{{ $pesan->id }}" 
                                                                               value="Transfer">
                                                                        <label class="form-check-label" for="transfer{{ $pesan->id }}">
                                                                            <i class="fas fa-exchange-alt me-2 text-info"></i>
                                                                            <strong>Transfer Bank</strong> - Transfer rekening
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                                <i class="fas fa-times me-1"></i>Batal
                                                            </button>
                                                            <button type="submit" class="btn btn-success">
                                                                <i class="fas fa-check me-1"></i>Konfirmasi Pembayaran
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Modal Detail Pemesanan -->
                                        <div class="modal fade" id="detailModal{{ $pesan->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-primary text-white">
                                                        <h5 class="modal-title">
                                                            <i class="fas fa-info-circle me-2"></i>
                                                            Detail Pemesanan - {{ $pesan->kode_pemesanan }}
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <h6>Informasi Pelanggan</h6>
                                                                <table class="table table-sm">
                                                                    <tr>
                                                                        <td><strong>Nama</strong></td>
                                                                        <td>{{ $pesan->user->nama }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><strong>Email</strong></td>
                                                                        <td>{{ $pesan->user->email }}</td>
                                                                    </tr>
                                                                    @if($pesan->user->no_hp)
                                                                    <tr>
                                                                        <td><strong>No. HP</strong></td>
                                                                        <td>{{ $pesan->user->no_hp }}</td>
                                                                    </tr>
                                                                    @endif
                                                                </table>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <h6>Informasi Film</h6>
                                                                <table class="table table-sm">
                                                                    <tr>
                                                                        <td><strong>Film</strong></td>
                                                                        <td>{{ $pesan->jadwal->film->judul }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><strong>Tanggal</strong></td>
                                                                        <td>{{ \Carbon\Carbon::parse($pesan->jadwal->tanggal)->format('d F Y') }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><strong>Jam</strong></td>
                                                                        <td>{{ $pesan->jadwal->jam }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><strong>Studio</strong></td>
                                                                        <td>{{ $pesan->jadwal->studio }}</td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="row mt-3">
                                                            <div class="col-12">
                                                                <h6>Kursi yang Dipesan</h6>
                                                                <div class="d-flex flex-wrap gap-2">
                                                                    @foreach($pesan->kursi as $kursi)
                                                                    <span class="badge bg-primary fs-6">{{ $kursi->kode_kursi }}</span>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row mt-3">
                                                            <div class="col-12">
                                                                <div class="alert alert-success">
                                                                    <div class="d-flex justify-content-between">
                                                                        <strong>Total Pembayaran:</strong>
                                                                        <strong class="fs-5">Rp {{ number_format($pesan->total_harga, 0, ',', '.') }}</strong>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                            <i class="fas fa-times me-1"></i>Tutup
                                                        </button>
                                                        <a href="{{ route('kasir.tiket.cetak', $pesan->id) }}" 
                                                           class="btn btn-primary" target="_blank">
                                                            <i class="fas fa-print me-1"></i>Cetak Tiket
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <h4 class="text-success">Tidak ada tiket yang menunggu pembayaran</h4>
                        <p class="text-muted">Semua tiket online sudah diproses atau belum ada pemesanan online.</p>
                        <a href="{{ route('kasir.dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Statistik -->
            @if($pemesanan->count() > 0)
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Statistik
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="border rounded p-3">
                                <h3 class="text-primary mb-0">{{ $pemesanan->count() }}</h3>
                                <small class="text-muted">Total Menunggu</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3">
                                <h3 class="text-success mb-0">Rp {{ number_format($pemesanan->sum('total_harga'), 0, ',', '.') }}</h3>
                                <small class="text-muted">Total Nilai</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3">
                                <h3 class="text-info mb-0">{{ $pemesanan->pluck('user_id')->unique()->count() }}</h3>
                                <small class="text-muted">Pelanggan Berbeda</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3">
                                <h3 class="text-warning mb-0">{{ $pemesanan->sum(function($pesan) { return $pesan->kursi->count(); }) }}</h3>
                                <small class="text-muted">Total Kursi</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.table th {
    border-top: none;
    font-weight: 600;
}
.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}
</style>

<script>
// Auto refresh halaman setiap 30 detik jika ada pemesanan menunggu
@if($pemesanan->count() > 0)
setTimeout(function() {
    window.location.reload();
}, 30000);
@endif
</script>
@endsection