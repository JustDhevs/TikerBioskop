@extends('layouts.app')

@section('title', 'Pilih Jadwal - ' . $film->judul)

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('film.detail', $film->id) }}">{{ $film->judul }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('film.pilih.studio', $film->id) }}">Pilih Studio</a></li>
            <li class="breadcrumb-item active">Pilih Jadwal</li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title mb-0">
                <i class="fas fa-calendar-alt me-2"></i>Pilih Jadwal - {{ $film->judul }}
            </h3>
            <p class="mb-0 mt-2">
                <i class="fas fa-video me-1"></i>{{ $studio->nama_studio }} • 
                <span class="badge bg-light text-dark">{{ $studio->tipe }}</span>
            </p>
        </div>
        <div class="card-body">
            @if($jadwal->count() > 0)
                <div class="row">
                    @foreach($jadwal->groupBy('tanggal') as $tanggal => $jadwals)
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="card-title mb-0 text-primary">
                                    <i class="fas fa-calendar-day me-2"></i>
                                    {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}
                                </h5>
                            </div>
                            <div class="card-body">
                                @foreach($jadwals as $jadwalItem)
                                <div class="d-flex justify-content-between align-items-center mb-3 p-3 border rounded">
                                    <div>
                                        <h6 class="mb-1">{{ \Carbon\Carbon::parse($jadwalItem->jam)->format('H:i') }}</h6>
                                        <small class="text-muted">Sisa kursi: {{ $jadwalItem->kursi->where('status', 'Tersedia')->count() }}</small>
                                    </div>
                                    <div>
                                        <span class="text-success fw-bold me-3">Rp {{ number_format($film->harga->nominal, 0, ',', '.') }}</span>
                                        <a href="{{ route('pemesanan.kursi', $jadwalItem->id) }}" class="btn btn-primary btn-sm">
                                            Pilih Kursi <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Belum ada jadwal tayang</h4>
                    <p class="text-muted">Tidak ada jadwal tersedia untuk studio ini.</p>
                    <a href="{{ route('film.pilih.studio', $film->id) }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali Pilih Studio
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection