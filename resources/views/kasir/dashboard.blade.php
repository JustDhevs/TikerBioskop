@extends('layouts.app')

@section('title', 'Dashboard Kasir - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="card-title mb-1">
                                <i class="fas fa-cash-register me-2"></i>Dashboard Kasir
                            </h2>
                            <p class="card-text mb-0">Selamat datang, <strong>{{ Auth::user()->nama }}</strong>! 
                                <span id="greeting"></span>
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <div class="h4 mb-0">
                                <i class="fas fa-calendar-day me-2"></i>
                                {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                            </div>
                            <div class="fs-6">
                                <i class="fas fa-clock me-1"></i>
                                <span id="currentTime"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Transaksi Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todayTransactions }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Pendapatan Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Menunggu Pembayaran Online</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendingOnlineOrders }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Tiket Offline Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $offlineTicketsToday }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-walking fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Left Column - Quick Actions & Jadwal -->
        <div class="col-lg-8">
            <!-- Quick Actions -->
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <div class="card h-100">
                        <div class="card-header bg-success text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-walking me-2"></i>Tiket Offline
                            </h5>
                        </div>
                        <div class="card-body text-center">
                            <p class="card-text">Buat tiket untuk pembelian langsung di loket</p>
                            <a href="{{ route('kasir.tiket.offline') }}" class="btn btn-success btn-lg w-100">
                                <i class="fas fa-plus me-2"></i>Buat Tiket Offline
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="card h-100">
                        <div class="card-header bg-info text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-laptop me-2"></i>Tiket Online
                            </h5>
                        </div>
                        <div class="card-body text-center">
                            <p class="card-text">Proses pembayaran tiket yang dipesan online</p>
                            <a href="{{ route('kasir.tiket.online') }}" class="btn btn-info btn-lg w-100">
                                <i class="fas fa-cog me-2"></i>Kelola Tiket Online
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jadwal Tayang Hari Ini -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-calendar-day me-2"></i>Jadwal Tayang Hari Ini
                    </h5>
                </div>
                <div class="card-body">
                    @if($todaySchedules->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Film</th>
                                        <th>Jam</th>
                                        <th>Studio</th>
                                        <th>Kursi Tersedia</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($todaySchedules as $schedule)
                                    @php
                                        $totalKursi = $schedule->kursi->count();
                                        $kursiTerisi = $schedule->kursi->where('status', 'Dipesan')->count();
                                        $kursiTersedia = $totalKursi - $kursiTerisi;
                                        $persentase = $totalKursi > 0 ? ($kursiTerisi / $totalKursi) * 100 : 0;
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $schedule->film->judul }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $schedule->film->genre }}</small>
                                        </td>
                                        <td>
                                            <strong>{{ $schedule->jam }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">Studio {{ $schedule->studio }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                                    <div class="progress-bar {{ $persentase > 80 ? 'bg-danger' : ($persentase > 50 ? 'bg-warning' : 'bg-success') }}" 
                                                         role="progressbar" 
                                                         style="width: {{ $persentase }}%">
                                                    </div>
                                                </div>
                                                <small>{{ $kursiTersedia }}/{{ $totalKursi }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            @if($schedule->jam > now()->format('H:i:s'))
                                                <span class="badge bg-success">Akan Tayang</span>
                                            @else
                                                <span class="badge bg-primary">Sedang Tayang</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-film fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak ada jadwal tayang hari ini</h5>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column - Ringkasan & Transaksi Terbaru -->
        <div class="col-lg-4">
            <!-- Ringkasan Pembayaran -->
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-pie me-2"></i>Ringkasan Pembayaran
                    </h5>
                </div>
                <div class="card-body">
                    @foreach($paymentSummary as $method => $amount)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-medium">{{ $method }}:</span>
                        <span class="fw-bold text-success">Rp {{ number_format($amount, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Total:</span>
                        <span class="fw-bold text-primary">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</span>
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
                    @if($recentTransactions->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentTransactions as $transaction)
                            <div class="list-group-item px-0">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ $transaction->pemesanan->jadwal->film->judul }}</h6>
                                    <small class="text-success">Rp {{ number_format($transaction->jumlah_bayar, 0, ',', '.') }}</small>
                                </div>
                                <p class="mb-1 small">
                                    {{ $transaction->pemesanan->kode_pemesanan }}
                                </p>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($transaction->tanggal_bayar)->format('H:i') }} • 
                                    {{ $transaction->metode_pembayaran }}
                                </small>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-receipt fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">Belum ada transaksi hari ini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border: none;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
}
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}
.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}
.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}
.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}
.progress {
    background-color: #eaecf4;
}
</style>

<script>
// Update waktu real-time
function updateTime() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('id-ID', { 
        hour: '2-digit', 
        minute: '2-digit', 
        second: '2-digit' 
    });
    document.getElementById('currentTime').textContent = timeString;
}

// Set greeting berdasarkan waktu
function setGreeting() {
    const hour = new Date().getHours();
    let greeting = '';
    
    if (hour < 12) greeting = 'Selamat pagi!';
    else if (hour < 15) greeting = 'Selamat siang!';
    else if (hour < 19) greeting = 'Selamat sore!';
    else greeting = 'Selamat malam!';
    
    document.getElementById('greeting').textContent = greeting;
}

// Initialize
setGreeting();
updateTime();
setInterval(updateTime, 1000);

// Auto refresh dashboard setiap 30 detik
setTimeout(() => {
    window.location.reload();
}, 30000);
</script>
@endsection