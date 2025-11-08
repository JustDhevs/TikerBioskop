@extends('layouts.admin')

@section('title', 'Detail Pelanggan - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Pelanggan</h1>
        <div>
            <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
            <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-user text-white fa-2x"></i>
                        </div>
                    </div>
                    <h4>{{ $user->nama }}</h4>
                    <p class="text-muted">{{ $user->email }}</p>
                    <p>
                        @if($user->role == 'admin')
                            <span class="badge bg-danger">{{ ucfirst($user->role) }}</span>
                        @elseif($user->role == 'kasir')
                            <span class="badge bg-warning text-dark">{{ ucfirst($user->role) }}</span>
                        @else
                            <span class="badge bg-primary">{{ ucfirst($user->role) }}</span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Kontak</h6>
                </div>
                <div class="card-body">
                    <p><strong>No. HP:</strong> {{ $user->no_hp ?? '-' }}</p>
                    <p><strong>Alamat:</strong> {{ $user->alamat ?? '-' }}</p>
                    <hr>
                    <p><strong>Bergabung:</strong> {{ $user->created_at->translatedFormat('d F Y H:i') }}</p>
                    <p><strong>Terakhir Update:</strong> {{ $user->updated_at->translatedFormat('d F Y H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <!-- Statistik -->
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Pemesanan</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $user->pemesanan_count }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-ticket-alt fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Total Pengeluaran</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Rata-rata Tiket</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($averageTicket, 0, ',', '.') }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Riwayat Pemesanan -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Riwayat Pemesanan Terbaru</h6>
                </div>
                <div class="card-body">
                    @if($user->pemesanan->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Film</th>
                                        <th>Tanggal</th>
                                        <th>Kursi</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($user->pemesanan->take(5) as $pemesanan)
                                    <tr>
                                        <td>{{ $pemesanan->kode_pemesanan }}</td>
                                        <td>{{ Str::limit($pemesanan->jadwal->film->judul, 25) }}</td>
                                        <td>{{ $pemesanan->jadwal->tanggal_formatted }}</td>
                                        <td>
                                            @foreach($pemesanan->kursi as $kursi)
                                                <span class="badge bg-secondary">{{ $kursi->kode_kursi }}</span>
                                            @endforeach
                                        </td>
                                        <td>Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</td>
                                        <td>
                                            @if($pemesanan->status == 'Dibayar')
                                                <span class="badge bg-success">{{ $pemesanan->status }}</span>
                                            @elseif($pemesanan->status == 'Menunggu')
                                                <span class="badge bg-warning text-dark">{{ $pemesanan->status }}</span>
                                            @else
                                                <span class="badge bg-danger">{{ $pemesanan->status }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($user->pemesanan->count() > 5)
                        <div class="text-center mt-3">
                            <a href="{{ route('admin.pemesanan.index') }}?user_id={{ $user->id }}" 
                               class="btn btn-sm btn-primary">
                                Lihat Semua Pemesanan
                            </a>
                        </div>
                        @endif
                    @else
                        <p class="text-muted text-center">Belum ada riwayat pemesanan.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection