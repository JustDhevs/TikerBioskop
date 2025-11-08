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
                    @if($pemesanan->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Kode Pemesanan</th>
                                    <th>Pelanggan</th>
                                    <th>Film</th>
                                    <th>Jadwal</th>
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
                                        <strong>{{ $pesan->kode_pemesanan }}</strong>
                                    </td>
                                    <td>
                                        {{ $pesan->user->nama }}<br>
                                        <small class="text-muted">{{ $pesan->user->email }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $pesan->jadwal->film->judul }}</strong><br>
                                        <small class="text-muted">{{ $pesan->jadwal->film->genre }}</small>
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($pesan->jadwal->tanggal)->format('d/m/Y') }}<br>
                                        <small class="text-muted">{{ $pesan->jadwal->jam }} - Studio {{ $pesan->jadwal->studio }}</small>
                                    </td>
                                    <td>
                                        @foreach($pesan->kursi as $kursi)
                                        <span class="badge bg-primary">{{ $kursi->kode_kursi }}</span>
                                        @endforeach
                                    </td>
                                    <td>
                                        <strong>Rp {{ number_format($pesan->total_harga, 0, ',', '.') }}</strong>
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($pesan->tanggal_pesan)->format('d/m/Y H:i') }}
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#prosesModal{{ $pesan->id }}">
                                                <i class="fas fa-cash-register me-1"></i>Proses
                                            </button>
                                            <a href="{{ route('kasir.tiket.cetak', $pesan->id) }}" class="btn btn-primary btn-sm" target="_blank">
                                                <i class="fas fa-print"></i>
                                            </a>
                                        </div>

                                        <!-- Modal Proses Pembayaran -->
                                        <div class="modal fade" id="prosesModal{{ $pesan->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-success text-white">
                                                        <h5 class="modal-title">Proses Pembayaran</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="{{ route('kasir.tiket.proses', $pesan->id) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label">Metode Pembayaran</label>
                                                                <select class="form-select" name="metode_pembayaran" required>
                                                                    <option value="Cash">Cash</option>
                                                                    <option value="E-Wallet">E-Wallet</option>
                                                                    <option value="Transfer">Transfer</option>
                                                                </select>
                                                            </div>
                                                            <div class="alert alert-info">
                                                                <strong>Detail Pesanan:</strong><br>
                                                                Kode: {{ $pesan->kode_pemesanan }}<br>
                                                                Film: {{ $pesan->jadwal->film->judul }}<br>
                                                                Total: Rp {{ number_format($pesan->total_harga, 0, ',', '.') }}
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-success">Konfirmasi Pembayaran</button>
                                                        </div>
                                                    </form>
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
                        <p class="text-muted">Semua tiket online sudah diproses.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection