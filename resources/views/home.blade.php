@extends('layouts.app')

@section('title', 'Home - TIXKOM')

@section('content')
    <!-- Hero Section dengan Background Gradient Biru -->
    <section class="hero-section">
        <div class="hero-background">
            <div class="hero-pattern"></div>
        </div>
        <div class="container">
            <div class="row align-items-center min-vh-80">
                <div class="col-lg-6">
                    <div class="hero-content text-white">
                        <div class="hero-badge mb-3">
                            <span class="badge bg-white text-primary">🎬 Premium Cinema Experience</span>
                        </div>
                        <h1 class="display-4 fw-bold mb-4 animate-fade-in">
                            Experience The 
                            <span class="text-gradient">Magic</span> 
                            Of Cinema
                        </h1>
                        <p class="lead mb-4 fs-5 opacity-90">Immerse yourself in premium movie experiences with state-of-the-art technology and unparalleled comfort at TIXKOM.</p>
                        <div class="hero-buttons">
                            <a href="{{ route('film.status', 'Play-Now') }}" class="btn btn-primary-glow btn-lg me-3 px-4 py-3">
                                <i class="fas fa-play-circle me-2"></i>Book Tickets Now
                            </a>
                            <a href="#now-playing" class="btn btn-outline-light btn-lg px-4 py-3">
                                <i class="fas fa-film me-2"></i>Explore Movies
                            </a>
                        </div>
                        <div class="hero-stats mt-5">
                            <div class="row">
                                <div class="col-4">
                                    <div class="text-center">
                                        <h3 class="fw-bold text-white mb-1">{{ $playNow->count() }}+</h3>
                                        <small class="opacity-80">Now Showing</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="text-center">
                                        <h3 class="fw-bold text-white mb-1">4K</h3>
                                        <small class="opacity-80">Premium Quality</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="text-center">
                                        <h3 class="fw-bold text-white mb-1">Dolby</h3>
                                        <small class="opacity-80">Atmos Sound</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-visual">
                        <div class="floating-elements">
                            <div class="floating-card card-1">
                                <img src="https://images.unsplash.com/photo-1489599809505-fc6c1eac0c27?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                                     class="card-img" alt="Cinema Experience">
                                <div class="card-glow"></div>
                            </div>
                            <div class="floating-card card-2">
                                <img src="https://images.unsplash.com/photo-1536440136628-849c177e76a1?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                                     class="card-img" alt="Movie Theater">
                                <div class="card-glow"></div>
                            </div>
                            <div class="floating-card card-3">
                                <img src="https://images.unsplash.com/photo-1595769816263-9b910be24d5f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                                     class="card-img" alt="Premium Seats">
                                <div class="card-glow"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Now Playing Section -->
    <section id="now-playing" class="py-5 section-bg">
        <div class="container">
            <div class="section-header text-center mb-5">
                <div class="section-badge mb-3">
                    <span class="badge bg-primary-soft text-primary">NOW SHOWING</span>
                </div>
                <h2 class="fw-bold display-5 mb-3 text-gradient-reverse">Featured Movies</h2>
                <p class="lead text-muted">Experience the latest blockbusters in premium quality</p>
            </div>
            
            <div class="row g-4">
                @forelse($playNow as $film)
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="card film-card h-100 shadow-soft">
                            <div class="card-header-position">
                                <div class="film-header">
                                    <img src="{{ $film->poster ? asset('storage/' . $film->poster) : 'https://via.placeholder.com/300x400/1e40af/FFFFFF?text=No+Poster' }}" 
                                         class="film-poster" 
                                         alt="{{ $film->judul }}"
                                         loading="lazy">
                                    <div class="film-overlay">
                                        <div class="overlay-actions">
                                            <a href="{{ route('film.detail', $film->id) }}" class="btn btn-primary btn-sm rounded-pill">
                                                <i class="fas fa-info-circle me-1"></i>Details
                                            </a>
                                            @if($film->jadwal->count() > 0)
                                                <a href="{{ route('pemesanan.jadwal', $film->id) }}" class="btn btn-white btn-sm rounded-pill mt-2">
                                                    <i class="fas fa-ticket-alt me-1"></i>Book Now
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="film-badges">
                                        <span class="badge bg-primary">{{ $film->status }}</span>
                                        <span class="badge bg-dark">{{ $film->durasi }}min</span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-dark mb-2">{{ Str::limit($film->judul, 25) }}</h5>
                                <p class="card-text text-muted small mb-3">{{ Str::limit($film->sinopsis, 70) }}</p>
                                <div class="film-meta">
                                    <span class="badge bg-primary-soft text-primary">{{ $film->genre }}</span>
                                    <div class="film-price mt-3">
                                        <span class="text-primary fw-bold fs-5">Rp {{ number_format($film->harga->nominal, 0, ',', '.') }}</span>
                                        <small class="text-muted d-block">per ticket</small>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-top-0 pt-0">
                                <a href="{{ route('film.detail', $film->id) }}" class="btn btn-primary w-100 rounded-pill">
                                    <i class="fas fa-play-circle me-1"></i>View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-film fa-4x text-primary mb-4"></i>
                            <h4 class="text-muted">No Movies Currently Showing</h4>
                            <p class="text-muted">Check back later for new releases</p>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($playNow->count() > 0)
                <div class="text-center mt-5">
                    <a href="{{ route('film.status', 'Play-Now') }}" class="btn btn-outline-primary btn-lg rounded-pill">
                        View All Movies <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Coming Soon Section -->
    <section class="py-5 bg-gradient-dark">
        <div class="container">
            <div class="section-header text-center mb-5">
                <div class="section-badge mb-3">
                    <span class="badge bg-primary">COMING SOON</span>
                </div>
                <h2 class="fw-bold display-5 mb-3 text-white">Coming Soon</h2>
                <p class="lead text-light opacity-80">Get ready for these exciting upcoming releases</p>
            </div>
            
            <div class="row g-4">
                @forelse($comingSoon as $film)
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="card film-card h-100 bg-dark-soft border-0 shadow-soft">
                            <div class="card-header-position">
                                <div class="film-header">
                                    <img src="{{ $film->poster ? asset('storage/' . $film->poster) : 'https://via.placeholder.com/300x400/1e3a8a/FFFFFF?text=Coming+Soon' }}" 
                                         class="film-poster coming-soon-poster" 
                                         alt="{{ $film->judul }}"
                                         loading="lazy">
                                    <div class="film-overlay">
                                        <div class="overlay-actions">
                                            <a href="{{ route('film.detail', $film->id) }}" class="btn btn-primary btn-sm rounded-pill">
                                                <i class="fas fa-info-circle me-1"></i>Details
                                            </a>
                                        </div>
                                    </div>
                                    <div class="film-badges">
                                        <span class="badge bg-warning text-dark">Coming Soon</span>
                                        <div class="countdown-badge">
                                            <i class="fas fa-clock me-1"></i>Soon
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-white mb-2">{{ Str::limit($film->judul, 25) }}</h5>
                                <p class="card-text text-light opacity-80 small mb-3">{{ Str::limit($film->sinopsis, 70) }}</p>
                                <div class="film-meta">
                                    <span class="badge bg-primary">{{ $film->genre }}</span>
                                    <div class="film-price mt-3">
                                        <span class="text-warning fw-bold fs-5">Rp {{ number_format($film->harga->nominal, 0, ',', '.') }}</span>
                                        <small class="text-light opacity-80 d-block">per ticket</small>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-top-0 pt-0">
                                <button class="btn btn-outline-light w-100 rounded-pill" disabled>
                                    <i class="fas fa-clock me-1"></i>Coming Soon
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-hourglass-half fa-4x text-primary mb-4"></i>
                            <h4 class="text-light">No Upcoming Movies</h4>
                            <p class="text-light opacity-80">Stay tuned for exciting new releases</p>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($comingSoon->count() > 0)
                <div class="text-center mt-5">
                    <a href="{{ route('film.status', 'Coming-Soon') }}" class="btn btn-outline-light btn-lg rounded-pill">
                        View All Upcoming <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-gradient-light">
        <div class="container">
            <div class="section-header text-center mb-5">
                <div class="section-badge mb-3">
                    <span class="badge bg-primary-soft text-primary">WHY CHOOSE US</span>
                </div>
                <h2 class="fw-bold display-5 mb-3 text-gradient-reverse">Premium Experience</h2>
                <p class="lead text-muted">Discover what makes TIXKOM the ultimate cinema destination</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-4">
                            <div class="icon-wrapper bg-gradient-primary">
                                <i class="fas fa-crown fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">Premium Quality</h4>
                        <p class="text-muted">4K projection and Dolby Atmos sound for unparalleled movie experience</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-4">
                            <div class="icon-wrapper bg-gradient-primary">
                                <i class="fas fa-chair fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">Luxury Seating</h4>
                        <p class="text-muted">Recliner seats with premium comfort for the ultimate viewing experience</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-4">
                            <div class="icon-wrapper bg-gradient-primary">
                                <i class="fas fa-bolt fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">Fast Booking</h4>
                        <p class="text-muted">Quick and easy ticket booking with instant confirmation</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-4">
                            <div class="icon-wrapper bg-gradient-primary">
                                <i class="fas fa-shield-alt fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">Secure Payment</h4>
                        <p class="text-muted">Multiple secure payment options with encrypted transactions</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-4">
                            <div class="icon-wrapper bg-gradient-primary">
                                <i class="fas fa-mobile-alt fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">Mobile Access</h4>
                        <p class="text-muted">Seamless experience across all your mobile devices</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-4">
                            <div class="icon-wrapper bg-gradient-primary">
                                <i class="fas fa-star fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">VIP Treatment</h4>
                        <p class="text-muted">Exclusive benefits and priority service for our members</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-gradient-primary">
        <div class="container">
            <div class="row align-items-center text-center text-lg-start">
                <div class="col-lg-8">
                    <h2 class="fw-bold display-6 mb-3 text-white">Ready for an Unforgettable Experience?</h2>
                    <p class="lead mb-0 text-light opacity-90">Join thousands of movie lovers who choose TIXKOM for premium cinema experiences</p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="{{ route('film.status', 'Play-Now') }}" class="btn btn-white-glow btn-lg px-5 py-3 rounded-pill">
                        <i class="fas fa-ticket-alt me-2"></i>Book Your Tickets
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
<style>
:root {
    --primary: #1e40af;
    --primary-dark: #1e3a8a;
    --primary-light: #3b82f6;
    --primary-soft: #dbeafe;
    --gradient-primary: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    --gradient-dark: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
    --gradient-light: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
}

/* Hero Section */
.hero-section {
    background: var(--gradient-primary);
    padding: 120px 0;
    position: relative;
    overflow: hidden;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.03)" points="0,1000 1000,0 1000,1000"/></svg>');
    background-size: cover;
}

.hero-pattern {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: 
        radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(120, 119, 198, 0.1) 0%, transparent 50%);
}

.min-vh-80 {
    min-height: 80vh;
}

.hero-badge {
    animation: fadeInDown 1s ease-out;
}

.text-gradient {
    background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.text-gradient-reverse {
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Buttons */
.btn-primary-glow {
    background: var(--gradient-primary);
    border: none;
    color: white;
    font-weight: 600;
    box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
    transition: all 0.3s ease;
}

.btn-primary-glow:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 35px rgba(59, 130, 246, 0.6);
    color: white;
}

.btn-white-glow {
    background: white;
    border: none;
    color: var(--primary);
    font-weight: 600;
    box-shadow: 0 8px 25px rgba(255, 255, 255, 0.3);
    transition: all 0.3s ease;
}

.btn-white-glow:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 35px rgba(255, 255, 255, 0.5);
    color: var(--primary);
}

/* Floating Elements */
.hero-visual {
    position: relative;
    height: 500px;
}

.floating-elements {
    position: relative;
    height: 100%;
}

.floating-card {
    position: absolute;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 25px 50px rgba(0,0,0,0.3);
    transition: all 0.5s ease;
    border: 2px solid rgba(255,255,255,0.1);
}

.floating-card .card-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.card-glow {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: var(--gradient-primary);
    opacity: 0;
    transition: opacity 0.3s ease;
    mix-blend-mode: overlay;
}

.floating-card:hover .card-glow {
    opacity: 0.3;
}

.card-1 {
    width: 220px;
    top: 50px;
    left: 0;
    transform: rotate(-8deg);
    z-index: 3;
    animation: float 6s ease-in-out infinite;
}

.card-2 {
    width: 260px;
    top: 0;
    right: 20px;
    transform: rotate(5deg);
    z-index: 2;
    animation: float 7s ease-in-out infinite 1s;
}

.card-3 {
    width: 200px;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%) rotate(-3deg);
    z-index: 1;
    animation: float 8s ease-in-out infinite 2s;
}

.floating-card:hover {
    transform: scale(1.05) rotate(0deg) !important;
    z-index: 10 !important;
}

@keyframes float {
    0%, 100% { transform: translateY(0) rotate(var(--rotation, 0deg)); }
    50% { transform: translateY(-20px) rotate(var(--rotation, 0deg)); }
}

.card-1 { --rotation: -8deg; }
.card-2 { --rotation: 5deg; }
.card-3 { --rotation: -3deg; }

/* Film Cards */
.section-bg {
    background: var(--gradient-light);
}

.bg-gradient-dark {
    background: var(--gradient-dark);
}

.bg-gradient-light {
    background: var(--gradient-light);
}

.bg-gradient-primary {
    background: var(--gradient-primary);
}

.film-card {
    border: none;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.4s ease;
    background: white;
}

.bg-dark-soft {
    background: rgba(30, 58, 138, 0.05);
    backdrop-filter: blur(10px);
}

.shadow-soft {
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

.film-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 50px rgba(59, 130, 246, 0.15);
}

.card-header-position {
    position: relative;
}

.film-header {
    position: relative;
    overflow: hidden;
    border-radius: 20px 20px 0 0;
}

.film-poster {
    height: 320px;
    width: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.coming-soon-poster {
    filter: brightness(0.8);
}

.film-card:hover .film-poster {
    transform: scale(1.1);
}

.film-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(30, 64, 175, 0.9);
    opacity: 0;
    transition: opacity 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.film-card:hover .film-overlay {
    opacity: 1;
}

.overlay-actions {
    text-align: center;
}

.film-badges {
    position: absolute;
    top: 15px;
    left: 15px;
    right: 15px;
    display: flex;
    justify-content: space-between;
    z-index: 2;
}

.badge {
    font-size: 0.75em;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 12px;
}

.bg-primary-soft {
    background: var(--primary-soft);
    color: var(--primary);
}

.countdown-badge {
    background: rgba(251, 191, 36, 0.95);
    color: #000;
    padding: 6px 12px;
    border-radius: 12px;
    font-size: 0.75em;
    font-weight: 600;
}

/* Features */
.feature-card {
    border-radius: 20px;
    transition: all 0.3s ease;
    border: 1px solid rgba(59, 130, 246, 0.1);
    background: white;
}

.feature-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(59, 130, 246, 0.15);
    border-color: rgba(59, 130, 246, 0.3);
}

.icon-wrapper {
    width: 90px;
    height: 90px;
    border-radius: 25px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    transition: transform 0.3s ease;
}

.feature-card:hover .icon-wrapper {
    transform: scale(1.1);
}

/* Section Headers */
.section-header {
    position: relative;
}

.section-badge {
    animation: fadeInUp 0.8s ease-out;
}

.section-header::after {
    content: '';
    display: block;
    width: 100px;
    height: 4px;
    background: var(--gradient-primary);
    margin: 20px auto 0;
    border-radius: 2px;
}

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    animation: fadeIn 1s ease-out;
}

/* Empty States */
.empty-state {
    padding: 80px 20px;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-section {
        padding: 80px 0;
        text-align: center;
    }
    
    .hero-visual {
        height: 400px;
        margin-top: 40px;
    }
    
    .floating-card {
        position: relative;
        margin: 0 auto 20px;
        transform: none !important;
        animation: none !important;
    }
    
    .hero-buttons .btn {
        display: block;
        width: 100%;
        margin-bottom: 15px;
    }
    
    .film-poster {
        height: 280px;
    }
}

/* Utility Classes */
.opacity-90 { opacity: 0.9; }
.opacity-80 { opacity: 0.8; }
.rounded-pill { border-radius: 50px !important; }
</style>
@endpush