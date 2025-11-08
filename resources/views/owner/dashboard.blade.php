@extends('layouts.app')

@section('title', 'Dashboard Owner - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="card-title mb-1">
                                <i class="fas fa-chart-line me-2"></i>Dashboard Owner
                            </h2>
                            <p class="card-text mb-0">Selamat datang, <strong>{{ Auth::user()->nama }}</strong>! 
                                Ringkasan performa bisnis TIXKOM.
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <div class="h4 mb-0">
                                <i class="fas fa-calendar me-2"></i>
                                {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row mb-4">
        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Pendapatan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Pendapatan Bulan Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Transaksi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalTransaksi) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Pelanggan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalPelanggan) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                Total Film</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalFilm) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-film fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-4">
            <div class="card border-left-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                                Avg. Transaksi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp {{ $totalTransaksi > 0 ? number_format($totalPendapatan / $totalTransaksi, 0, ',', '.') : 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calculator fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Left Column - Charts -->
        <div class="col-lg-8">
            <!-- Pendapatan 7 Hari Terakhir -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Pendapatan 7 Hari Terakhir
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="100"></canvas>
                </div>
            </div>

            <!-- Film Terpopuler -->
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-trophy me-2"></i>5 Film Terpopuler
                    </h5>
                </div>
                <div class="card-body">
                    @if($filmPopuler->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Film</th>
                                        <th>Tiket Terjual</th>
                                        <th>Pendapatan</th>
                                        <th>Rata-rata per Tiket</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($filmPopuler as $film)
                                    <tr>
                                        <td>
                                            <strong>{{ $film['film']->judul }}</strong><br>
                                            <small class="text-muted">{{ $film['film']->genre }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary fs-6">{{ $film['total_tiket'] }}</span>
                                        </td>
                                        <td>
                                            <strong class="text-success">Rp {{ number_format($film['total_pendapatan'], 0, ',', '.') }}</strong>
                                        </td>
                                        <td>
                                            Rp {{ number_format($film['total_pendapatan'] / $film['total_tiket'], 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-film fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada data film terpopuler</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column - Summary & Recent -->
        <div class="col-lg-4">
            <!-- Ringkasan Metode Pembayaran -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-credit-card me-2"></i>Metode Pembayaran
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="paymentChart" height="200"></canvas>
                    <div class="mt-3">
                        @foreach($paymentMethods as $method => $amount)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-medium">{{ $method }}:</span>
                            <span class="fw-bold text-success">Rp {{ number_format($amount, 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Transaksi Terbaru -->
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history me-2"></i>Transaksi Terbaru
                    </h5>
                </div>
                <div class="card-body">
                    @if($transaksiTerbaru->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($transaksiTerbaru as $transaksi)
                            <div class="list-group-item px-0">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ $transaksi->pemesanan->jadwal->film->judul }}</h6>
                                    <small class="text-success">Rp {{ number_format($transaksi->jumlah_bayar, 0, ',', '.') }}</small>
                                </div>
                                <p class="mb-1 small">
                                    {{ $transaksi->pemesanan->kode_pemesanan }}
                                    @if($transaksi->kasir)
                                    • Kasir: {{ $transaksi->kasir->nama }}
                                    @endif
                                </p>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($transaksi->tanggal_bayar)->format('d/m H:i') }} • 
                                    {{ $transaksi->metode_pembayaran }}
                                </small>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-receipt fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">Belum ada transaksi</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Revenue Chart (7 Days)
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
const revenueChart = new Chart(revenueCtx, {
    type: 'bar',
    data: {
        labels: @json(array_column($pendapatanHarian, 'date')),
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: @json(array_column($pendapatanHarian, 'total')),
            backgroundColor: 'rgba(54, 162, 235, 0.8)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});

// Payment Methods Chart
const paymentCtx = document.getElementById('paymentChart').getContext('2d');
const paymentChart = new Chart(paymentCtx, {
    type: 'doughnut',
    data: {
        labels: @json(array_keys($paymentMethods)),
        datasets: [{
            data: @json(array_values($paymentMethods)),
            backgroundColor: [
                'rgba(255, 99, 132, 0.8)',
                'rgba(54, 162, 235, 0.8)',
                'rgba(255, 206, 86, 0.8)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>

<style>
.card {
    border: none;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
}
.border-left-primary { border-left: 0.25rem solid #4e73df !important; }
.border-left-success { border-left: 0.25rem solid #1cc88a !important; }
.border-left-info { border-left: 0.25rem solid #36b9cc !important; }
.border-left-warning { border-left: 0.25rem solid #f6c23e !important; }
.border-left-secondary { border-left: 0.25rem solid #858796 !important; }
.border-left-dark { border-left: 0.25rem solid #5a5c69 !important; }
.bg-gradient-primary {
    background: linear-gradient(45deg, #4e73df, #224abe);
}
</style>
@endsection