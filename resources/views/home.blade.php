@extends('layouts.app')

@section('title', 'Home - TIXKOM')

@section('content')
    <!-- Hero Section dengan Background Gradient Biru -->
<section class="hero-section fade-smooth">
    <div class="hero-background">
        <div class="hero-pattern"></div>
        <div class="floating-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
            <div class="shape shape-4"></div>
        </div>
    </div>

    <div class="container">
        <div class="row align-items-center min-vh-80">

            <!-- LEFT CONTENT -->
            <div class="col-lg-6">
                <div class="hero-content text-white">

                    <div class="hero-badge mb-3 fade-smooth">
                        <span class="badge bg-white text-primary shadow-soft pulse-animation">
                            🎬 Premium Cinema Experience
                        </span>
                    </div>

                    <h1 class="display-4 fw-bold mb-4 animate-fade-in">
                        Experience The 
                        <span class="text-gradient cinematic-glow">Magic</span> 
                        Of Cinema
                    </h1>

                    <p class="lead mb-4 fs-5 opacity-90 fade-smooth-delayed">
                        Immerse yourself in premium movie experiences with
                        state-of-the-art technology and unparalleled comfort
                        at <strong>TIXKOM</strong>.
                    </p>

                    <div class="hero-buttons fade-smooth-delayed">
                        <a href="{{ route('film.status', 'Play-Now') }}" 
                           class="btn btn-primary-glow btn-lg me-3 px-4 py-3">
                            <i class="fas fa-play-circle me-2"></i> Book Tickets Now
                        </a>

                        <a href="#now-playing" 
                           class="btn btn-outline-light btn-lg px-4 py-3 hover-lift">
                            <i class="fas fa-film me-2"></i> Explore Movies
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="hero-stats mt-5 fade-smooth-delayed">
                        <div class="row text-center">
                            
                            <div class="col-4">
                                <div class="stat-card">
                                    <h3 class="fw-bold text-white mb-1 glow-text counter-animation">
                                        {{ $playNow->count() }}+
                                    </h3>
                                    <small class="opacity-80">Now Showing</small>
                                </div>
                            </div>

                            <div class="col-4">
                                <div class="stat-card">
                                    <h3 class="fw-bold text-white mb-1 glow-text">4K</h3>
                                    <small class="opacity-80">Premium Quality</small>
                                </div>
                            </div>

                            <div class="col-4">
                                <div class="stat-card">
                                    <h3 class="fw-bold text-white mb-1 glow-text">Dolby</h3>
                                    <small class="opacity-80">Atmos Sound</small>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <!-- RIGHT VISUAL -->
            <div class="col-lg-6">
                <div class="hero-visual fade-smooth">
                    <div class="floating-elements">
                        <div class="movie-reel">
                            <div class="reel-circle">
                                <i class="fas fa-film fa-3x text-white"></i>
                            </div>
                        </div>
                        <div class="ticket-float ticket-1">
                            <i class="fas fa-ticket-alt fa-2x"></i>
                        </div>
                        <div class="ticket-float ticket-2">
                            <i class="fas fa-popcorn fa-2x"></i>
                        </div>
                        <div class="particle-container">
                            <div class="particle"></div>
                            <div class="particle"></div>
                            <div class="particle"></div>
                            <div class="particle"></div>
                            <div class="particle"></div>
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
                    <span class="badge bg-primary-soft text-primary badge-animated">NOW SHOWING</span>
                </div>
                <h2 class="fw-bold display-5 mb-3 text-gradient-reverse">Featured Movies</h2>
                <p class="lead text-muted">Experience the latest blockbusters in premium quality</p>
                <div class="section-divider"></div>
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
                                            <a href="{{ route('film.detail', $film->id) }}" class="btn btn-primary btn-sm rounded-pill btn-hover-scale">
                                                <i class="fas fa-info-circle me-1"></i>Details
                                            </a>
                                            @if($film->jadwal->count() > 0)
                                                <a href="{{ route('pemesanan.jadwal', $film->id) }}" class="btn btn-white btn-sm rounded-pill mt-2 btn-hover-scale">
                                                    <i class="fas fa-ticket-alt me-1"></i>Book Now
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="film-badges">
                                        <span class="badge bg-primary badge-glow">{{ $film->status }}</span>
                                        <span class="badge bg-dark">{{ $film->durasi }}min</span>
                                    </div>
                                    <div class="film-quality-badge">
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-star me-1"></i>HD
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-dark mb-2">{{ Str::limit($film->judul, 25) }}</h5>
                                <p class="card-text text-muted small mb-3">{{ Str::limit($film->sinopsis, 70) }}</p>
                                <div class="film-meta">
                                    <span class="badge bg-primary-soft text-primary genre-badge">
                                        <i class="fas fa-tag me-1"></i>{{ $film->genre }}
                                    </span>
                                    <div class="film-price mt-3">
                                        <span class="text-primary fw-bold fs-5 price-highlight">Rp {{ number_format($film->harga->nominal, 0, ',', '.') }}</span>
                                        <small class="text-muted d-block">per ticket</small>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-top-0 pt-0">
                                <a href="{{ route('film.detail', $film->id) }}" class="btn btn-primary w-100 rounded-pill btn-hover-lift">
                                    <i class="fas fa-play-circle me-1"></i>View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-film fa-4x text-primary"></i>
                            </div>
                            <h4 class="text-muted">No Movies Currently Showing</h4>
                            <p class="text-muted">Check back later for new releases</p>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($playNow->count() > 0)
                <div class="text-center mt-5">
                    <a href="{{ route('film.status', 'Play-Now') }}" class="btn btn-outline-primary btn-lg rounded-pill btn-hover-scale">
                        View All Movies <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Coming Soon Section -->
    <section class="py-5 bg-gradient-dark position-relative">
        <div class="section-bg-pattern"></div>
        <div class="container position-relative">
            <div class="section-header text-center mb-5">
                <div class="section-badge mb-3">
                    <span class="badge bg-warning text-dark badge-animated">COMING SOON</span>
                </div>
                <h2 class="fw-bold display-5 mb-3 text-white">Coming Soon</h2>
                <p class="lead text-light opacity-80">Get ready for these exciting upcoming releases</p>
                <div class="section-divider section-divider-light"></div>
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
                                            <a href="{{ route('film.detail', $film->id) }}" class="btn btn-warning btn-sm rounded-pill btn-hover-scale">
                                                <i class="fas fa-info-circle me-1"></i>Details
                                            </a>
                                        </div>
                                    </div>
                                    <div class="film-badges">
                                        <span class="badge bg-warning text-dark badge-pulse">Coming Soon</span>
                                        <div class="countdown-badge">
                                            <i class="fas fa-clock me-1"></i>Soon
                                        </div>
                                    </div>
                                    <div class="film-ribbon">
                                        <span>NEW</span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-white mb-2">{{ Str::limit($film->judul, 25) }}</h5>
                                <p class="card-text text-light opacity-80 small mb-3">{{ Str::limit($film->sinopsis, 70) }}</p>
                                <div class="film-meta">
                                    <span class="badge bg-warning text-dark genre-badge">
                                        <i class="fas fa-tag me-1"></i>{{ $film->genre }}
                                    </span>
                                    <div class="film-price mt-3">
                                        <span class="text-warning fw-bold fs-5 price-highlight">Rp {{ number_format($film->harga->nominal, 0, ',', '.') }}</span>
                                        <small class="text-light opacity-80 d-block">per ticket</small>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-top-0 pt-0">
                                <button class="btn btn-outline-warning w-100 rounded-pill" disabled>
                                    <i class="fas fa-clock me-1"></i>Coming Soon
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-hourglass-half fa-4x text-warning"></i>
                            </div>
                            <h4 class="text-light">No Upcoming Movies</h4>
                            <p class="text-light opacity-80">Stay tuned for exciting new releases</p>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($comingSoon->count() > 0)
                <div class="text-center mt-5">
                    <a href="{{ route('film.status', 'Coming-Soon') }}" class="btn btn-warning btn-lg rounded-pill text-dark btn-hover-scale">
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
                    <span class="badge bg-primary-soft text-primary badge-animated">WHY CHOOSE US</span>
                </div>
                <h2 class="fw-bold display-5 mb-3 text-gradient-reverse">Premium Experience</h2>
                <p class="lead text-muted">Discover what makes TIXKOM the ultimate cinema destination</p>
                <div class="section-divider"></div>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-4">
                            <div class="icon-wrapper bg-gradient-primary icon-bounce">
                                <i class="fas fa-crown fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">Premium Quality</h4>
                        <p class="text-muted">4K projection and Dolby Atmos sound for unparalleled movie experience</p>
                        <div class="feature-decoration"></div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-4">
                            <div class="icon-wrapper bg-gradient-primary icon-bounce">
                                <i class="fas fa-chair fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">Luxury Seating</h4>
                        <p class="text-muted">Recliner seats with premium comfort for the ultimate viewing experience</p>
                        <div class="feature-decoration"></div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-4">
                            <div class="icon-wrapper bg-gradient-primary icon-bounce">
                                <i class="fas fa-bolt fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">Fast Booking</h4>
                        <p class="text-muted">Quick and easy ticket booking with instant confirmation</p>
                        <div class="feature-decoration"></div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-4">
                            <div class="icon-wrapper bg-gradient-primary icon-bounce">
                                <i class="fas fa-shield-alt fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">Secure Payment</h4>
                        <p class="text-muted">Multiple secure payment options with encrypted transactions</p>
                        <div class="feature-decoration"></div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-4">
                            <div class="icon-wrapper bg-gradient-primary icon-bounce">
                                <i class="fas fa-mobile-alt fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">Mobile Access</h4>
                        <p class="text-muted">Seamless experience across all your mobile devices</p>
                        <div class="feature-decoration"></div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="feature-icon mb-4">
                            <div class="icon-wrapper bg-gradient-primary icon-bounce">
                                <i class="fas fa-star fa-2x text-white"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3 text-dark">VIP Treatment</h4>
                        <p class="text-muted">Exclusive benefits and priority service for our members</p>
                        <div class="feature-decoration"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-gradient-primary position-relative overflow-hidden">
        <div class="cta-pattern"></div>
        <div class="container position-relative">
            <div class="row align-items-center text-center text-lg-start">
                <div class="col-lg-8">
                    <h2 class="fw-bold display-6 mb-3 text-white">Ready for an Unforgettable Experience?</h2>
                    <p class="lead mb-0 text-light opacity-90">Join thousands of movie lovers who choose TIXKOM for premium cinema experiences</p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="{{ route('film.status', 'Play-Now') }}" class="btn btn-white-glow btn-lg px-5 py-3 rounded-pill btn-pulse">
                        <i class="fas fa-ticket-alt me-2"></i>Book Your Tickets
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

