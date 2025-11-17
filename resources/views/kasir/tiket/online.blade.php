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
                        <i class="fas fa-laptop me-2"></i>Kelola Tiket Online
                    </h3>
                </div>
                <div class="card-body">
                    @if($pemesanans->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Kode Tiket</th>
                                        <th>Film</th>
                                        <th>Jadwal</th>
                                        <th>Pelanggan</th>
                                        <th>Kursi</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pemesanans as $pemesanan)
                                    <tr>
                                        <td>
                                            <strong class="text-primary">{{ $pemesanan->kode_pemesanan }}</strong>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $pemesanan->jadwal->film->judul }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $pemesanan->jadwal->film->genre }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <small>
                                                {{ \Carbon\Carbon::parse($pemesanan->jadwal->tanggal)->format('d/m/Y') }}
                                                <br>
                                                {{ \Carbon\Carbon::parse($pemesanan->jadwal->jam)->format('H:i') }}
                                            </small>
                                        </td>
                                        <td>
                                            {{ $pemesanan->user->name }}
                                            <br>
                                            <small class="text-muted">{{ $pemesanan->user->email }}</small>
                                        </td>
                                        <td>
                                            @foreach($pemesanan->kursi as $kursi)
                                                <span class="badge bg-primary">{{ $kursi->kode_kursi }}</span>
                                            @endforeach
                                        </td>
                                        <td>
                                            <strong class="text-success">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge {{ $pemesanan->status == 'pending' ? 'bg-warning' : 'bg-success' }}">
                                                {{ strtoupper($pemesanan->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                @if($pemesanan->status == 'pending')
                                                    <a href="{{ route('kasir.tiket.proses', $pemesanan->id) }}" 
                                                       class="btn btn-success btn-sm"
                                                       onclick="return confirm('Proses pembayaran {{ $pemesanan->kode_pemesanan }}?')">
                                                        <i class="fas fa-check me-1"></i>Proses
                                                    </a>
                                                @endif
                                                <a href="{{ route('kasir.tiket.cetak', $pemesanan->id) }}" 
                                                   target="_blank" 
                                                   class="btn btn-primary btn-sm">
                                                    <i class="fas fa-print me-1"></i>Cetak
                                                </a>
                                                <form action="{{ route('kasir.tiket.destroy', $pemesanan->id) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Hapus pemesanan {{ $pemesanan->kode_pemesanan }}?')">
                                                        <i class="fas fa-trash me-1"></i>Hapus
                                                    </button>
                                                </form>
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
                            <h5 class="text-muted">Tidak ada tiket online yang menunggu</h5>
                            <p class="text-muted">Semua tiket online sudah diproses</p>
                            <a href="{{ route('kasir.dashboard') }}" class="btn btn-primary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection