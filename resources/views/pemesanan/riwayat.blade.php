@extends('layouts.app')

@section('title', 'Riwayat Pemesanan - TIXKOM')

@section('content')
<div class="container py-5 riwayat-pemesanan-page">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-history me-2"></i>Riwayat Pemesanan
                    </h3>
                </div>
                <div class="card-body">
                    @if($pemesanan->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Kode Pemesanan</th>
                                        <th>Film</th>
                                        <th>Tanggal Tayang</th>
                                        <th>Jumlah Kursi</th>
                                        <th>Total Harga</th>
                                        <th>Status</th>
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
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $pesan->jadwal->film->poster ? asset('storage/' . $pesan->jadwal->film->poster) : 'https://via.placeholder.com/60x80?text=No+Poster' }}" 
                                                     alt="{{ $pesan->jadwal->film->judul }}" 
                                                     class="rounded me-3" 
                                                     width="40" 
                                                     height="55"
                                                     style="object-fit: cover;">
                                                <div>
                                                    <strong>{{ $pesan->jadwal->film->judul }}</strong><br>
                                                    <small class="text-muted">{{ $pesan->jadwal->film->genre }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            {{ $pesan->jadwal->tanggal_formatted }}<br>
                                                <small class="text-muted">{{ $pesan->jadwal->jam_formatted }} - {{ $pesan->jadwal->studio }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $pesan->kursi->count() }} Kursi</span>
                                        </td>
                                        <td>
                                            <strong class="text-success">Rp {{ number_format($pesan->total_harga, 0, ',', '.') }}</strong>
                                        </td>
                                        <td>
                                            @if($pesan->status == 'Dibayar')
                                                <span class="badge bg-success">{{ $pesan->status }}</span>
                                            @elseif($pesan->status == 'Menunggu')
                                                <span class="badge bg-warning text-dark">{{ $pesan->status }}</span>
                                            @else
                                                <span class="badge bg-danger">{{ $pesan->status }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('invoice.show', $pesan->id) }}" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   title="Lihat Invoice">
                                                    <i class="fas fa-receipt"></i>
                                                </a>
                                                @if($pesan->status == 'Menunggu')
                                                <a href="{{ route('pembayaran.form', $pesan->id) }}" 
                                                   class="btn btn-sm btn-success" 
                                                   title="Bayar Sekarang">
                                                    <i class="fas fa-credit-card"></i>
                                                </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-ticket-alt fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">Belum Ada Riwayat Pemesanan</h4>
                            <p class="text-muted">Anda belum melakukan pemesanan tiket.</p>
                            <a href="{{ route('home') }}" class="btn btn-primary">
                                <i class="fas fa-film me-2"></i>Pesan Tiket Sekarang
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection