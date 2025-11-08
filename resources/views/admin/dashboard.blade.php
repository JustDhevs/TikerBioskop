@extends('layouts.admin')

@section('title', 'Dashboard Admin - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Admin</h1>
        <div class="d-none d-sm-inline-block">
            <span class="text-muted">Last updated: {{ now()->translatedFormat('l, d F Y H:i') }}</span>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <!-- Total Films -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Film</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalFilms }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-film fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Users -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Pelanggan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalUsers }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pemesanan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Pemesanan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPemesanan }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-ticket-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Pendapatan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <!-- Film Status Chart -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Status Film</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4 pb-2">
                        <canvas id="filmStatusChart"></canvas>
                    </div>
                    <div class="mt-4 text-center small">
                        <span class="mr-2">
                            <i class="fas fa-circle text-success"></i> Play Now
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-warning"></i> Coming Soon
                        </span>
                        <span class="mr-2">
                            <i class="fas fa-circle text-secondary"></i> History
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Pemesanan -->
<div class="col-xl-6 col-lg-6">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Pemesanan Terbaru</h6>
            <a href="{{ route('admin.pemesanan.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Film</th>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentPemesanan as $pemesanan)
                        <tr>
                            <td>{{ $pemesanan->kode_pemesanan }}</td>
                            <td>{{ Str::limit($pemesanan->jadwal->film->judul, 20) }}</td>
                            <td>
                                @if($pemesanan->status == 'Dibayar')
                                    <span class="badge bg-success">{{ $pemesanan->status }}</span>
                                @elseif($pemesanan->status == 'Menunggu')
                                    <span class="badge bg-warning text-dark">{{ $pemesanan->status }}</span>
                                @else
                                    <span class="badge bg-danger">{{ $pemesanan->status }}</span>
                                @endif
                            </td>
                            <td>Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.film.create') }}" class="btn btn-primary btn-block">
                                <i class="fas fa-plus me-2"></i>Tambah Film
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.jadwal.create') }}" class="btn btn-success btn-block">
                                <i class="fas fa-calendar-plus me-2"></i>Tambah Jadwal
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.user.index') }}" class="btn btn-info btn-block">
                                <i class="fas fa-users me-2"></i>Kelola Pelanggan
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.kasir.create') }}" class="btn btn-warning btn-block">
                                <i class="fas fa-user-plus me-2"></i>Tambah Kasir
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Film Status Chart
document.addEventListener('DOMContentLoaded', function() {
    const filmStatusCtx = document.getElementById('filmStatusChart');
    if (filmStatusCtx) {
        const filmStatusChart = new Chart(filmStatusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Play Now', 'Coming Soon', 'History'],
                datasets: [{
                    data: [
                        {{ $filmStatus['Play Now'] }}, 
                        {{ $filmStatus['Coming Soon'] }}, 
                        {{ $filmStatus['History'] }}
                    ],
                    backgroundColor: ['#1cc88a', '#f6c23e', '#858796'],
                    hoverBackgroundColor: ['#17a673', '#dda20a', '#6b6d7c'],
                    hoverBorderColor: "rgba(234, 236, 244, 1)",
                }],
            },
            options: {
                maintainAspectRatio: false,
                tooltips: {
                    backgroundColor: "rgb(255,255,255)",
                    bodyFontColor: "#858796",
                    borderColor: '#dddfeb',
                    borderWidth: 1,
                    xPadding: 15,
                    yPadding: 15,
                    displayColors: false,
                    caretPadding: 10,
                },
                legend: {
                    display: false
                },
                cutoutPercentage: 80,
            },
        });
    }
});
</script>
@endpush