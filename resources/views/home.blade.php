@extends('layouts.app')

@section('title', 'Home - TIXKOM')

@section('content')
    <!-- Hero Section dengan Background Slider -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-80">
                <div class="col-lg-6">
                    <div class="hero-content text-white">
                        <h1 class="display-4 fw-bold mb-4 animate-fade-in">Selamat Datang di <span class="text-warning">TIXKOM</span></h1>
                        <p class="lead mb-4 fs-5">Nikmati pengalaman menonton film terbaik dengan kualitas premium dan harga terjangkau. Pesan tiketmu sekarang!</p>
                        <div class="hero-buttons">
                            <a href="{{ route('film.status', 'Play-Now') }}" class="btn btn-warning btn-lg me-3 px-4 py-3">
                                <i class="fas fa-ticket-alt me-2"></i>Beli Tiket Sekarang
                            </a>
                            <a href="#now-playing" class="btn btn-outline-light btn-lg px-4 py-3">
                                <i class="fas fa-play-circle me-2"></i>Lihat Film
                            </a>
                        </div>
                        <div class="hero-stats mt-5">
                            <div class="row">
                                <div class="col-4">
                                    <div class="text-center">
                                        <h3 class="fw-bold text-warning mb-1">{{ $playNow->count() }}+</h3>
                                        <small>Film Tayang</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="text-center">
                                        <h3 class="fw-bold text-warning mb-1">24/7</h3>
                                        <small>Layanan</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="text-center">
                                        <h3 class="fw-bold text-warning mb-1">100%</h3>
                                        <small>Terpercaya</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image text-center">
                        <div class="floating-cards">
                            <div class="card floating-card-1">
                                <img src="https://images.unsplash.com/photo-1489599809505-fc6c1eac0c27?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                                     class="card-img-top" alt="Movie Experience">
                            </div>
                            <div class="card floating-card-2">
                                <img src="https://images.unsplash.com/photo-1536440136628-849c177e76a1?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                                     class="card-img-top" alt="Cinema">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Play Now Section -->
    <section id="now-playing" class="py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="fw-bold display-5 mb-3">🎬 Sedang Tayang</h2>
                <p class="lead text-muted">Nikmati film-film terbaru yang sedang tayang di bioskop kami</p>
            </div>
            
            <div class="row g-4">
                @forelse($playNow as $film)
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="card film-card h-100 shadow-hover">
                            <div class="position-relative overflow-hidden">
                                <img src="{{ $film->poster ? asset('storage/' . $film->poster) : 'https://via.placeholder.com/300x400/2D3748/FFFFFF?text=No+Poster' }}" 
                                     class="card-img-top film-poster" 
                                     alt="{{ $film->judul }}"
                                     loading="lazy">
                                <div class="card-overlay">
                                    <div class="overlay-content">
                                        <a href="{{ route('film.detail', $film->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-info-circle me-1"></i>Detail
                                        </a>
                                        @if($film->jadwal->count() > 0)
                                            <a href="{{ route('pemesanan.jadwal', $film->id) }}" class="btn btn-light btn-sm mt-2">
                                                <i class="fas fa-ticket-alt me-1"></i>Pesan
                                            </a>
                                        @endif
                                    </div>
                                </div>
                                <span class="badge bg-success status-badge">{{ $film->status }}</span>
                                <span class="badge bg-primary duration-badge">{{ $film->durasi }} min</span>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold">{{ Str::limit($film->judul, 25) }}</h5>
                                <p class="card-text text-muted small mb-2">{{ Str::limit($film->sinopsis, 70) }}</p>
                                <div class="film-meta">
                                    <span class="badge bg-outline-primary">{{ $film->genre }}</span>
                                    <div class="film-price mt-2">
                                        <span class="text-success fw-bold fs-5">Rp {{ number_format($film->harga->nominal, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-top-0">
                                <a href="{{ route('film.detail', $film->id) }}" class="btn btn-primary w-100">
                                    <i class="fas fa-play-circle me-1"></i>Detail & Pesan
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-film fa-4x text-muted mb-4"></i>
                            <h4 class="text-muted">Belum Ada Film yang Tayang</h4>
                            <p class="text-muted">Silakan kembali lagi nanti untuk melihat film terbaru</p>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($playNow->count() > 0)
                <div class="text-center mt-4">
                    <a href="{{ route('film.status', 'Play-Now') }}" class="btn btn-outline-primary btn-lg">
                        Lihat Semua Film Tayang <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Coming Soon Section -->
    <section class="py-5 bg-dark text-white">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="fw-bold display-5 mb-3">🚀 Segera Tayang</h2>
                <p class="lead">Film-film seru yang akan segera menghibur Anda</p>
            </div>
            
            <div class="row g-4">
                @forelse($comingSoon as $film)
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="card film-card h-100 bg-secondary border-0 shadow-hover">
                            <div class="position-relative overflow-hidden">
                                <img src="{{ $film->poster ? asset('storage/' . $film->poster) : 'https://via.placeholder.com/300x400/4A5568/FFFFFF?text=No+Poster' }}" 
                                     class="card-img-top film-poster" 
                                     alt="{{ $film->judul }}"
                                     loading="lazy"
                                     style="filter: grayscale(20%);">
                                <div class="card-overlay">
                                    <div class="overlay-content">
                                        <a href="{{ route('film.detail', $film->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-info-circle me-1"></i>Detail
                                        </a>
                                    </div>
                                </div>
                                <span class="badge bg-warning text-dark status-badge">Coming Soon</span>
                                <div class="countdown-badge">
                                    <i class="fas fa-clock me-1"></i>Soon
                                </div>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-white">{{ Str::limit($film->judul, 25) }}</h5>
                                <p class="card-text text-light small mb-2">{{ Str::limit($film->sinopsis, 70) }}</p>
                                <div class="film-meta">
                                    <span class="badge bg-outline-light">{{ $film->genre }}</span>
                                    <div class="film-price mt-2">
                                        <span class="text-warning fw-bold fs-5">Rp {{ number_format($film->harga->nominal, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-top-0">
                                <button class="btn btn-outline-light w-100" disabled>
                                    <i class="fas fa-clock me-1"></i>Segera Tayang
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-hourglass-half fa-4x text-light mb-4"></i>
                            <h4 class="text-light">Belum Ada Film Mendatang</h4>
                            <p class="text-light">Nantikan film-film terbaru yang akan segera tayang</p>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($comingSoon->count() > 0)
                <div class="text-center mt-4">
                    <a href="{{ route('film.status', 'Coming-Soon') }}" class="btn btn-outline-light btn-lg">
                        Lihat Semua Film Mendatang <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="fw-bold display-5 mb-3">✨ Kenapa Memilih TIXKOM?</h2>
                <p class="lead text-muted">Kami memberikan pengalaman terbaik untuk para pecinta film</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-4">
                            <div class="icon-wrapper bg-primary">
                                <i class="fas fa-ticket-alt fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3">Pesan Cepat & Mudah</h4>
                        <p class="text-muted">Proses pemesanan tiket yang simpel dan cepat hanya dalam beberapa langkah</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-4">
                            <div class="icon-wrapper bg-success">
                                <i class="fas fa-chair fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3">Pilih Kursi Favorit</h4>
                        <p class="text-muted">Pilih kursi terbaik sesuai keinginan Anda dengan layout studio yang interaktif</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-4">
                            <div class="icon-wrapper bg-warning">
                                <i class="fas fa-shield-alt fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3">Aman & Terpercaya</h4>
                        <p class="text-muted">Transaksi aman dengan sistem pembayaran terenkripsi dan berbagai metode pembayaran</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-4">
                            <div class="icon-wrapper bg-info">
                                <i class="fas fa-mobile-alt fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3">Akses Mobile</h4>
                        <p class="text-muted">Akses platform kami dari perangkat mobile manapun dengan tampilan responsif</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-4">
                            <div class="icon-wrapper bg-danger">
                                <i class="fas fa-headset fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3">Support 24/7</h4>
                        <p class="text-muted">Tim customer service siap membantu Anda kapan saja selama 24 jam</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-4">
                            <div class="icon-wrapper bg-purple">
                                <i class="fas fa-gift fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3">Promo Menarik</h4>
                        <p class="text-muted">Dapatkan berbagai promo dan diskon spesial untuk member setia kami</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="fw-bold display-6 mb-3">Siap Menonton Film Favorit Anda?</h2>
                    <p class="lead mb-0">Bergabunglah dengan ribuan penonton yang sudah merasakan pengalaman menonton terbaik di TIXKOM</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('film.status', 'Play-Now') }}" class="btn btn-warning btn-lg px-5 py-3">
                        <i class="fas fa-ticket-alt me-2"></i>Pesan Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
<style>
/* Hero Section */
.hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 100px 0;
    position: relative;
    overflow: hidden;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.05)" points="0,1000 1000,0 1000,1000"/></svg>');
    background-size: cover;
}

.min-vh-80 {
    min-height: 80vh;
}

/* Floating Cards */
.floating-cards {
    position: relative;
    height: 400px;
}

.floating-card-1, .floating-card-2 {
    position: absolute;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    transition: transform 0.3s ease;
}

.floating-card-1 {
    width: 250px;
    top: 50px;
    left: 0;
    transform: rotate(-5deg);
    z-index: 2;
}

.floating-card-2 {
    width: 280px;
    top: 0;
    right: 0;
    transform: rotate(3deg);
    z-index: 1;
}

.floating-card-1:hover, .floating-card-2:hover {
    transform: scale(1.05) rotate(0deg);
}

/* Film Cards */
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

/* Card Overlay */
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

/* Badges */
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

.countdown-badge {
    position: absolute;
    bottom: 10px;
    right: 10px;
    background: rgba(255,193,7,0.9);
    color: #000;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 0.8em;
    font-weight: bold;
}

.badge.bg-outline-primary {
    background: transparent;
    border: 1px solid #0d6efd;
    color: #0d6efd;
}

.badge.bg-outline-light {
    background: transparent;
    border: 1px solid #fff;
    color: #fff;
}

/* Features */
.feature-card {
    border-radius: 15px;
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.icon-wrapper {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}

.bg-purple {
    background: #6f42c1 !important;
}

/* Section Headers */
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

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    animation: fadeIn 1s ease-out;
}

/* Empty States */
.empty-state {
    padding: 60px 20px;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-section {
        padding: 60px 0;
        text-align: center;
    }
    
    .floating-cards {
        height: 300px;
        margin-top: 40px;
    }
    
    .floating-card-1, .floating-card-2 {
        position: relative;
        margin: 0 auto 20px;
        transform: none !important;
    }
    
    .hero-buttons .btn {
        display: block;
        width: 100%;
        margin-bottom: 10px;
    }
}
</style>
@endpush