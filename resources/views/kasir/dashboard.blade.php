@extends('layouts.app')

@section('title', 'Dashboard Kasir - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-primary text-white shadow">
                <div class="card-body py-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="card-title mb-2">
                                <i class="fas fa-cash-register me-2"></i>Dashboard Kasir
                            </h2>
                            <p class="card-text mb-0 fs-5">Selamat datang, <strong>{{ Auth::user()->name }}</strong>! 
                                <span id="greeting" class="fw-bold"></span>
                            </p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <div class="h4 mb-1">
                                <i class="fas fa-calendar-day me-2"></i>
                                {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                            </div>
                            <div class="fs-5">
                                <i class="fas fa-clock me-2"></i>
                                <span id="currentTime" class="fw-bold"></span>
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
                                <i class="fas fa-receipt me-1"></i>Transaksi Hari Ini
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todayTransactions }}</div>
                            <div class="text-xs text-muted mt-1">Total transaksi berhasil</div>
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
                                <i class="fas fa-money-bill-wave me-1"></i>Pendapatan Hari Ini
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
                            <div class="text-xs text-muted mt-1">Total pendapatan kotor</div>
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
                                <i class="fas fa-clock me-1"></i>Menunggu Konfirmasi
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendingOrders }}</div>
                            <div class="text-xs text-muted mt-1">Pesanan pending</div>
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
                                <i class="fas fa-check-circle me-1"></i>Tiket Terbayar
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $paidOrders }}</div>
                            <div class="text-xs text-muted mt-1">Tiket sudah dibayar</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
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
                    <div class="card border-success shadow h-100">
                        <div class="card-header bg-success text-white py-3">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-walking me-2"></i>Tiket Offline
                            </h5>
                        </div>
                        <div class="card-body text-center py-4">
                            <div class="mb-3">
                                <i class="fas fa-ticket-alt fa-3x text-success mb-3"></i>
                                <p class="card-text">Buat tiket untuk pembelian langsung di loket</p>
                            </div>
                            <a href="{{ route('kasir.tiket.offline') }}" class="btn btn-success btn-lg w-100 py-2">
                                <i class="fas fa-plus me-2"></i>Buat Tiket Offline
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="card border-info shadow h-100">
                        <div class="card-header bg-info text-white py-3">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-laptop me-2"></i>Tiket Online
                            </h5>
                        </div>
                        <div class="card-body text-center py-4">
                            <div class="mb-3">
                                <i class="fas fa-mobile-alt fa-3x text-info mb-3"></i>
                                <p class="card-text">Konfirmasi pembayaran tiket yang dipesan online</p>
                            </div>
                            <a href="{{ route('kasir.tiket.online') }}" class="btn btn-info btn-lg w-100 py-2">
                                <i class="fas fa-cog me-2"></i>Kelola Tiket Online
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jadwal Tayang Hari Ini -->
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-calendar-day me-2"></i>Jadwal Tayang Hari Ini
                        <span class="badge bg-light text-primary ms-2">{{ $todaySchedules->count() }}</span>
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($todaySchedules->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0">Film</th>
                                        <th class="border-0">Jam</th>
                                        <th class="border-0">Studio</th>
                                        <th class="border-0">Kursi Tersedia</th>
                                        <th class="border-0">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($todaySchedules as $schedule)
                                    @php
                                        $totalKursi = $schedule->kursi->count();
                                        $kursiTerisi = $schedule->kursi->where('status', 'Terisi')->count();
                                        $kursiTersedia = $totalKursi - $kursiTerisi;
                                        $persentase = $totalKursi > 0 ? ($kursiTerisi / $totalKursi) * 100 : 0;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div>
                                                <strong class="text-primary">{{ $schedule->film->judul }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $schedule->film->genre }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-dark fs-6">{{ \Carbon\Carbon::parse($schedule->jam)->format('H:i') }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary fs-6">Studio {{ $schedule->studio }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="progress flex-grow-1 me-2" style="height: 10px;">
                                                    <div class="progress-bar {{ $persentase > 80 ? 'bg-danger' : ($persentase > 50 ? 'bg-warning' : 'bg-success') }}" 
                                                         role="progressbar" 
                                                         style="width: {{ $persentase }}%"
                                                         title="{{ $persentase }}% terisi">
                                                    </div>
                                                </div>
                                                <small class="fw-bold">{{ $kursiTersedia }}/{{ $totalKursi }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            @if($schedule->status == 'active')
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-film fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak ada jadwal tayang hari ini</h5>
                            <p class="text-muted">Silakan cek jadwal untuk hari lainnya</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column - Ringkasan & Pesanan -->
        <div class="col-lg-4">
            <!-- Ringkasan Pembayaran -->
            <div class="card shadow mb-4">
                <div class="card-header bg-warning text-dark py-3">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-pie me-2"></i>Ringkasan Pembayaran
                    </h5>
                </div>
                <div class="card-body">
                    @if(array_sum($paymentSummary) > 0)
                        @foreach($paymentSummary as $method => $amount)
                            @if($amount > 0)
                            <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-light rounded">
                                <span class="fw-medium">
                                    <i class="fas fa-{{ $method == 'Cash' ? 'money-bill' : ($method == 'Transfer' ? 'exchange-alt' : 'mobile-alt') }} me-2 text-primary"></i>
                                    {{ $method }}
                                </span>
                                <span class="fw-bold text-success">Rp {{ number_format($amount, 0, ',', '.') }}</span>
                            </div>
                            @endif
                        @endforeach
                        <hr class="my-3">
                        <div class="d-flex justify-content-between align-items-center p-2 bg-primary text-white rounded">
                            <span class="fw-bold">TOTAL:</span>
                            <span class="fw-bold fs-5">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</span>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-chart-pie fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-0">Belum ada transaksi hari ini</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Semua Pesanan -->
            <div class="card shadow">
                <div class="card-header bg-secondary text-white py-3">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-shopping-bag me-2"></i>Semua Pesanan
                        <span class="badge bg-light text-dark ms-2">{{ $allOrders->count() }}</span>
                    </h5>
                </div>
                <div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
                    @if($allOrders->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($allOrders as $order)
                            <div class="list-group-item border-0">
                                <div class="d-flex w-100 justify-content-between align-items-start mb-2">
                                    <h6 class="mb-0 text-primary">{{ $order->jadwal->film->judul }}</h6>
                                    <span class="badge {{ $order->status == 'pending' ? 'bg-warning' : ($order->status == 'paid' ? 'bg-success' : 'bg-secondary') }}">
                                        {{ strtoupper($order->status) }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-user me-1"></i>{{ $order->user->name ?? 'Customer Offline' }}
                                    </small>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>{{ \Carbon\Carbon::parse($order->created_at)->format('H:i') }}
                                    </small>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-ticket-alt me-1"></i>
                                        {{ $order->kode_pemesanan }}
                                    </small>
                                    <small class="fw-bold text-success">
                                        Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                    </small>
                                </div>
                                
                                <div class="d-flex justify-content-end mt-2">
                                    @if($order->status == 'pending')
                                        <a href="{{ route('kasir.tiket.proses', $order->id) }}" class="btn btn-sm btn-success me-2" 
                                           onclick="return confirm('Proses pembayaran untuk {{ $order->kode_pemesanan }}?')">
                                            <i class="fas fa-check me-1"></i>Proses
                                        </a>
                                    @endif
                                    <a href="{{ route('kasir.tiket.cetak', $order->id) }}" target="_blank" class="btn btn-sm btn-primary">
                                        <i class="fas fa-print me-1"></i>Cetak
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">Belum ada pesanan</h6>
                            <p class="text-muted small">Pesanan akan muncul di sini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript tetap sama -->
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
    
    if (hour < 12) greeting = 'Selamat pagi! 🌅';
    else if (hour < 15) greeting = 'Selamat siang! ☀️';
    else if (hour < 19) greeting = 'Selamat sore! 🌇';
    else greeting = 'Selamat malam! 🌙';
    
    document.getElementById('greeting').textContent = greeting;
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    setGreeting();
    updateTime();
    setInterval(updateTime, 1000);
});
</script>
@endsection