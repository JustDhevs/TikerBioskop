@extends('layouts.admin')

@section('title', 'Detail Kasir - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Kasir</h1>
        <div>
            <a href="{{ route('admin.kasir.edit', $kasir->id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
            <a href="{{ route('admin.kasir.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="bg-warning rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-user-tie text-white fa-2x"></i>
                        </div>
                    </div>
                    <h4>{{ $kasir->nama }}</h4>
                    <p class="text-muted">{{ $kasir->email }}</p>
                    <p>
                        <span class="badge bg-warning text-dark">{{ ucfirst($kasir->role) }}</span>
                    </p>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Kontak</h6>
                </div>
                <div class="card-body">
                    <p><strong>No. HP:</strong> {{ $kasir->no_hp ?? '-' }}</p>
                    <p><strong>Alamat:</strong> {{ $kasir->alamat ?? '-' }}</p>
                    <hr>
                    <p><strong>Bergabung:</strong> {{ $kasir->created_at->translatedFormat('d F Y H:i') }}</p>
                    <p><strong>Terakhir Update:</strong> {{ $kasir->updated_at->translatedFormat('d F Y H:i') }}</p>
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
                                        Total Transaksi</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $kasir->transactions_count }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-receipt fa-2x text-gray-300"></i>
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
                                        Total Pendapatan</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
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
                                        Tiket Offline</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $offlineTickets }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-ticket-alt fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transaksi Terbaru -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Transaksi Terbaru</h6>
                </div>
                <div class="card-body">
                    @if($recentTransactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Film</th>
                                        <th>Metode</th>
                                        <th>Jumlah</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentTransactions as $transaction)
                                    <tr>
                                        <td>{{ $transaction->pemesanan->kode_pemesanan }}</td>
                                        <td>{{ Str::limit($transaction->pemesanan->jadwal->film->judul, 20) }}</td>
                                        <td>
                                            <span class="badge 
                                                @if($transaction->metode_pembayaran == 'E-Wallet') bg-primary
                                                @elseif($transaction->metode_pembayaran == 'Transfer') bg-success
                                                @else bg-info @endif">
                                                {{ $transaction->metode_pembayaran }}
                                            </span>
                                        </td>
                                        <td class="text-success fw-bold">Rp {{ number_format($transaction->jumlah_bayar, 0, ',', '.') }}</td>
                                        <td>{{ $transaction->tanggal_bayar_formatted }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">Belum ada transaksi.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection