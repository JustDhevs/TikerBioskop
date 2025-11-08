@extends('layouts.admin')

@section('title', 'Detail Jadwal - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Jadwal</h1>
        <div>
            <a href="{{ route('admin.jadwal.edit', $jadwal->id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
            <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Jadwal</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-3">
                            <img src="{{ $jadwal->film->poster ? asset('storage/' . $jadwal->film->poster) : 'https://via.placeholder.com/150x200?text=No+Poster' }}" 
                                 alt="{{ $jadwal->film->judul }}" 
                                 class="img-fluid rounded"
                                 style="max-height: 200px;">
                        </div>
                        <div class="col-md-8">
                            <h4>{{ $jadwal->film->judul }}</h4>
                            <p class="text-muted">{{ $jadwal->film->genre }} • {{ $jadwal->film->durasi }} menit</p>
                            <p><strong>Status Film:</strong> 
                                @if($jadwal->film->status == 'Play Now')
                                    <span class="badge bg-success">{{ $jadwal->film->status }}</span>
                                @elseif($jadwal->film->status == 'Coming Soon')
                                    <span class="badge bg-warning text-dark">{{ $jadwal->film->status }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ $jadwal->film->status }}</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Tanggal:</strong> {{ $jadwal->tanggal_formatted }}</p>
                            <p><strong>Jam:</strong> {{ $jadwal->jam_formatted }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Studio:</strong> {{ $jadwal->studio }}</p>
                            <p><strong>Harga:</strong> Rp {{ number_format($jadwal->film->harga->nominal, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Status Kursi</h6>
                    <span class="badge bg-primary">{{ $jadwal->kursi->where('status', 'Tersedia')->count() }}/{{ $jadwal->kursi->count() }} Tersedia</span>
                </div>
                <div class="card-body">
                    <div class="seat-layout">
                        <div class="text-center mb-3">
                            <div class="screen bg-primary text-white py-2 mb-3 rounded">
                                LAYAR - STUDIO {{ $jadwal->studio }}
                            </div>
                            
                            @php
                                $rows = ['A', 'B', 'C', 'D', 'E'];
                                $seatsPerRow = 10;
                            @endphp
                            
                            @foreach($rows as $row)
                            <div class="row mb-2 justify-content-center">
                                <div class="col-auto">
                                    <strong class="me-2">{{ $row }}</strong>
                                </div>
                                @for($i = 1; $i <= $seatsPerRow; $i++)
                                    @php
                                        $kodeKursi = $row . $i;
                                        $kursi = $jadwal->kursi->firstWhere('kode_kursi', $kodeKursi);
                                        $isAvailable = $kursi && $kursi->status == 'Tersedia';
                                    @endphp
                                    <div class="col-auto">
                                        <span class="seat-label {{ $isAvailable ? 'available' : 'occupied' }}">
                                            {{ $i }}
                                        </span>
                                    </div>
                                @endfor
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="text-center">
                        <div class="d-flex justify-content-center gap-3 mb-3">
                            <div class="d-flex align-items-center">
                                <div class="seat-label available me-2"></div>
                                <small>Tersedia</small>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="seat-label occupied me-2"></div>
                                <small>Terisi</small>
                            </div>
                        </div>
                        <a href="{{ route('admin.kursi.index') }}?jadwal_id={{ $jadwal->id }}" 
                           class="btn btn-primary btn-sm">
                            <i class="fas fa-cog me-1"></i>Kelola Kursi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pemesanan Terkait -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pemesanan Terkait</h6>
                </div>
                <div class="card-body">
                    @if($jadwal->pemesanan->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Kode Pemesanan</th>
                                        <th>Pelanggan</th>
                                        <th>Kursi</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($jadwal->pemesanan as $pemesanan)
                                    <tr>
                                        <td>{{ $pemesanan->kode_pemesanan }}</td>
                                        <td>{{ $pemesanan->user ? $pemesanan->user->nama : 'Offline' }}</td>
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
                                        <td>{{ $pemesanan->tanggal_pesan_formatted }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">Belum ada pemesanan untuk jadwal ini.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.seat-label {
    display: inline-block;
    width: 25px;
    height: 25px;
    background: #28a745;
    color: white;
    text-align: center;
    line-height: 25px;
    border-radius: 3px;
    font-size: 0.7rem;
    margin: 1px;
}

.seat-label.available {
    background: #28a745;
}

.seat-label.occupied {
    background: #dc3545;
    cursor: not-allowed;
}

.screen {
    background: linear-gradient(to bottom, #007bff, #0056b3);
    font-weight: bold;
    letter-spacing: 1px;
    font-size: 0.9rem;
}

.seat-layout {
    max-width: 400px;
    margin: 0 auto;
}
</style>
@endsection