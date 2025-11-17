@extends('layouts.app')

@section('title', $title . ' - TIXKOM')

@section('content')
<div class="container py-5 film-status-page">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
        </ol>
    </nav>

    <!-- Header Section -->
    <div class="section-header text-center mb-5">
        <h1 class="display-4 fw-bold mb-3">
            @if($title == 'Play Now')
                🎬 {{ $title }}
            @elseif($title == 'Coming Soon')
                🚀 {{ $title }}
            @else
                📚 {{ $title }}
            @endif
        </h1>
        <p class="lead text-muted">
            @if($title == 'Play Now')
                Nikmati film-film terbaru yang sedang tayang di bioskop TIXKOM
            @elseif($title == 'Coming Soon')
                Film-film seru yang akan segera menghibur Anda
            @else
                Koleksi film-film yang pernah tayang
            @endif
        </p>
    </div>

    <!-- Film Grid -->
    <div class="row g-4">
        @forelse($films as $film)
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card film-card h-100 shadow-hover">
                    <div class="position-relative overflow-hidden">
                        <img src="{{ $film->poster ? asset('storage/' . $film->poster) : 'https://via.placeholder.com/300x400/2D3748/FFFFFF?text=No+Poster' }}" 
                             class="card-img-top film-poster" 
                             alt="{{ $film->judul }}"
                             loading="lazy">
                        <div class="card-overlay">
                            <div class="overlay-content">
                                <a href="{{ route('film.detail', $film->id) }}" class="btn btn-warning btn-sm mb-2">
                                    <i class="fas fa-info-circle me-1"></i>Detail
                                </a>
                                @if($film->status == 'Play Now' && $film->jadwal->count() > 0)
                                    <a href="{{ route('pemesanan.jadwal', $film->id) }}" class="btn btn-light btn-sm">
                                        <i class="fas fa-ticket-alt me-1"></i>Pesan
                                    </a>
                                @endif
                            </div>
                        </div>
                        <span class="badge 
                            @if($film->status == 'Play Now') bg-success
                            @elseif($film->status == 'Coming Soon') bg-warning text-dark
                            @else bg-secondary @endif status-badge">
                            {{ $film->status }}
                        </span>
                        <span class="badge bg-dark duration-badge">{{ $film->durasi }} min</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ Str::limit($film->judul, 25) }}</h5>
                        <p class="card-text text-muted small mb-2">{{ Str::limit($film->sinopsis, 80) }}</p>
                        <div class="film-meta">
                            <span class="badge bg-outline-primary">{{ $film->genre }}</span>
                            <div class="film-price mt-2">
                                <span class="text-success fw-bold fs-5">Rp {{ number_format($film->harga->nominal, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top-0">
                        @if($film->status == 'Play Now' && $film->jadwal->count() > 0)
                            <a href="{{ route('pemesanan.jadwal', $film->id) }}" class="btn btn-primary w-100">
                                <i class="fas fa-ticket-alt me-1"></i>Pesan Tiket
                            </a>
                        @elseif($film->status == 'Coming Soon')
                            <button class="btn btn-outline-secondary w-100" disabled>
                                <i class="fas fa-clock me-1"></i>Segera Tayang
                            </button>
                        @else
                            <a href="{{ route('film.detail', $film->id) }}" class="btn btn-outline-primary w-100">
                                <i class="fas fa-info-circle me-1"></i>Lihat Detail
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="empty-state">
                    <i class="fas fa-film fa-4x text-muted mb-4"></i>
                    <h4 class="text-muted">Tidak Ada Film dalam Kategori Ini</h4>
                    <p class="text-muted mb-4">
                        @if($title == 'Play Now')
                            Belum ada film yang sedang tayang saat ini.
                        @elseif($title == 'Coming Soon')
                            Belum ada film yang akan datang.
                        @else
                            Belum ada film dalam histori.
                        @endif
                    </p>
                    <a href="{{ route('home') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Home
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination (optional for future) -->
    @if($films->count() > 0)
        <div class="d-flex justify-content-between align-items-center mt-5">
            <div class="text-muted">
                Menampilkan <strong>{{ $films->count() }}</strong> film
            </div>
            <div>
                <!-- Future pagination can be added here -->
            </div>
        </div>
    @endif
</div>

<style>
/* Reuse styles from home page */
.film-card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    transition: all 0.3s ease;
    background: white;
}

.film-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.shadow-hover {
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.film-poster {
    height: 300px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.film-card:hover .film-poster {
    transform: scale(1.1);
}

.card-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.7);
    opacity: 0;
    transition: opacity 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.film-card:hover .card-overlay {
    opacity: 1;
}

.overlay-content {
    text-align: center;
}

.status-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    z-index: 3;
    font-size: 0.8em;
}

.duration-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 3;
    background: rgba(0,0,0,0.7);
    color: white;
    font-size: 0.7em;
}

.badge.bg-outline-primary {
    background: transparent;
    border: 1px solid #0d6efd;
    color: #0d6efd;
}

.empty-state {
    padding: 60px 20px;
}

.section-header {
    position: relative;
}

.section-header::after {
    content: '';
    display: block;
    width: 80px;
    height: 4px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    margin: 20px auto 0;
    border-radius: 2px;
}

.breadcrumb {
    background: transparent;
    padding: 0;
}

.breadcrumb-item.active {
    color: #6c757d;
}
</style>
@endsection