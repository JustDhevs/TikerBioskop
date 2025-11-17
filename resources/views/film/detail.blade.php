@extends('layouts.app')

@section('title', $film->judul . ' - TIXKOM')

@section('content')
<div class="container py-5 film-detail-page">
    <div class="row">
        <!-- Film Poster -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <img src="{{ $film->poster ? asset('storage/' . $film->poster) : 'https://via.placeholder.com/400x500?text=No+Poster' }}" 
                     class="card-img-top" alt="{{ $film->judul }}">
            </div>
        </div>

        <!-- Film Details -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h2 class="card-title mb-0">{{ $film->judul }}</h2>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Genre:</strong>
                            <span class="badge bg-secondary">{{ $film->genre }}</span>
                        </div>
                        <div class="col-md-6">
                            <strong>Durasi:</strong>
                            <span>{{ $film->durasi }} menit</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Status:</strong>
                            <span class="badge @if($film->status == 'Play Now') bg-success @elseif($film->status == 'Coming Soon') bg-warning text-dark @else bg-secondary @endif">
                                {{ $film->status }}
                            </span>
                        </div>
                        <div class="col-md-6">
                            <strong>Harga:</strong>
                            <span class="text-success fw-bold">Rp {{ number_format($film->harga->nominal, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong>Sinopsis:</strong>
                        <p class="mt-2">{{ $film->sinopsis }}</p>
                    </div>

                    <!-- Tombol Pesan Tiket -->
                        @if($film->status == 'Play Now' && $film->jadwal->count() > 0)
                            <div class="mt-4">
                                {{-- Hapus tombol yang error --}}
                                {{--
                                <div class="row">
                                    <div class="col-md-6">
                                        <a href="{{ route('film.pilih.studio', $film->id) }}" class="btn btn-primary btn-lg w-100 mb-2">
                                            <i class="fas fa-video me-2"></i>Pilih Studio & Pesan
                                        </a>
                                    </div>
                                    <div class="col-md-6">
                                        <a href="{{ route('pemesanan.jadwal', $film->id) }}" class="btn btn-outline-primary btn-lg w-100 mb-2">
                                            <i class="fas fa-ticket-alt me-2"></i>Pesan Langsung
                                        </a>
                                    </div>
                                </div>
                                <small class="text-muted">Pilih "Pilih Studio" untuk memilih studio spesifik, atau "Pesan Langsung" untuk pilih dari semua studio</small>
                                --}}

                                {{-- Ganti dengan tombol sederhana --}}
                                <a href="{{ route('pemesanan.jadwal', $film->id) }}" class="btn btn-primary btn-lg">
                                    <i class="fas fa-ticket-alt me-2"></i>Pesan Tiket Sekarang
                                </a>
                            </div>
                        @elseif($film->status == 'Coming Soon')
                            <div class="alert alert-warning mt-4">
                                <i class="fas fa-clock me-2"></i>Film akan segera tayang. Nantikan jadwalnya!
                            </div>
                        @else
                            <div class="alert alert-secondary mt-4">
                                <i class="fas fa-info-circle me-2"></i>Film sedang tidak tayang.
                            </div>
                        @endif
                </div>
            </div>

            <!-- Jadwal Tayang -->
                @if($film->jadwal->count() > 0 && $film->status == 'Play Now')
                <div class="card mt-4">
                    <div class="card-header bg-light">
                        <h4 class="card-title mb-0"><i class="fas fa-calendar-alt me-2"></i>Jadwal Tayang</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($film->jadwal->groupBy('tanggal') as $tanggal => $jadwals)
                            <div class="col-md-6 mb-3">
                                <h6 class="text-primary">{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</h6>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($jadwals as $jadwal)
                                    <span class="badge bg-outline-primary border border-primary text-primary p-2">
                                        {{ $jadwal->jam_formatted }} - {{ $jadwal->studio }}
                                    </span>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
        </div>
    </div>
</div>
@endsection