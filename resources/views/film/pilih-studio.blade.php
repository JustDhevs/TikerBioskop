@extends('layouts.app')

@section('title', 'Pilih Studio - ' . $film->judul)

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('film.detail', $film->id) }}">{{ $film->judul }}</a></li>
            <li class="breadcrumb-item active">Pilih Studio</li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title mb-0">
                <i class="fas fa-video me-2"></i>Pilih Studio - {{ $film->judul }}
            </h3>
        </div>
        <div class="card-body">
            @if($studios->count() > 0)
                <div class="row g-4">
                    @foreach($studios as $studio)
                    <div class="col-md-6 col-lg-4">
                        <div class="card studio-card h-100 shadow-hover">
                            <div class="card-header bg-light">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-theater-masks me-2"></i>{{ $studio->nama_studio }}
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="studio-info mb-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Tipe:</span>
                                        <span class="badge bg-primary">{{ $studio->tipe }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Kapasitas:</span>
                                        <span class="fw-bold">{{ $studio->kapasitas }} kursi</span>
                                    </div>
                                    <div class="mb-2">
                                        <small class="text-muted">Fasilitas:</small>
                                        <p class="mb-0 small">{{ $studio->fasilitas }}</p>
                                    </div>
                                </div>
                                
                                <div class="jadwal-count">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        {{ $studio->jadwal->where('film_id', $film->id)->count() }} jadwal tersedia
                                    </small>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <a href="{{ route('film.jadwal.studio', ['filmId' => $film->id, 'studioId' => $studio->id]) }}" 
                                   class="btn btn-primary w-100">
                                    <i class="fas fa-clock me-1"></i>Pilih Jadwal
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-video-slash fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Belum Ada Studio Tersedia</h4>
                    <p class="text-muted">Studio untuk film ini sedang tidak tersedia.</p>
                    <a href="{{ route('film.detail', $film->id) }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Detail Film
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.studio-card {
    border: none;
    border-radius: 15px;
    transition: all 0.3s ease;
}

.studio-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.shadow-hover {
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}
</style>
@endsection