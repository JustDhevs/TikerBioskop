<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TIXKOM - @yield('title', 'Premium Cinema Experience')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
    :root {
        --primary: #1e40af;
        --primary-dark: #1e3a8a;
        --primary-light: #3b82f6;
        --gradient-primary: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        --gradient-dark: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f8fafc;
    }

    /* ---------------------- NAVBAR ---------------------- */
    .navbar {
        background: var(--gradient-dark) !important;
        backdrop-filter: blur(10px);
        padding: 1rem 0;
        box-shadow: 0 4px 20px rgba(30, 64, 175, 0.2);
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .navbar-brand {
        font-weight: 800;
        font-size: 1.8rem;
        background: linear-gradient(135deg, #fff 0%, #e2e8f0 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .nav-link {
        font-weight: 500;
        color: rgba(255,255,255,0.9) !important;
        transition: all 0.3s ease;
        margin: 0 0.5rem;
        border-radius: 8px;
    }

    .nav-link:hover {
        color: white !important;
        background: rgba(255,255,255,0.1);
        transform: translateY(-1px);
    }

    .dropdown-menu {
        background: white;
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        margin-top: 10px;
    }

    .dropdown-item {
        font-weight: 500;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
    }

    .dropdown-item:hover {
        background: rgba(30,64,175,0.1);
        color: var(--primary);
        transform: translateX(5px);
    }

    /* ---------------------- BUTTONS ---------------------- */
    .btn-primary {
        background: var(--gradient-primary);
        border: none;
        font-weight: 600;
        padding: 0.75rem 2rem;
        border-radius: 50px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.5);
    }

    .btn-outline-light {
        border: 2px solid rgba(255,255,255,0.3);
        color: white;
        font-weight: 600;
        padding: 0.75rem 2rem;
        border-radius: 50px;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .btn-outline-light:hover {
        background: rgba(255,255,255,0.1);
        border-color: rgba(255,255,255,0.5);
        transform: translateY(-2px);
    }

    /* ---------------------- FILM CARD ---------------------- */
    .film-card {
        transition: all 0.4s ease;
        border: none;
        border-radius: 20px;
        overflow: hidden;
        background: white;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        border: 1px solid rgba(59,130,246,0.15);
        backdrop-filter: blur(5px);
    }

    .film-card:hover {
        transform: translateY(-10px);
        border-color: rgba(59,130,246,0.35);
        box-shadow: 0 35px 70px rgba(30,64,175,0.25);
    }

    .film-poster {
        height: 320px;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .film-card:hover .film-poster {
        transform: scale(1.1);
    }

    /* Shine effect */
    .film-header {
        position: relative;
        overflow: hidden;
    }

    .film-header::after {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 60%;
        height: 100%;
        background: linear-gradient(
            120deg,
            transparent 0%,
            rgba(255,255,255,0.3) 50%,
            transparent 100%
        );
        transform: skewX(-20deg);
        transition: 0.7s ease;
    }

    .film-card:hover .film-header::after {
        left: 120%;
    }

    /* Badge */
    .status-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        z-index: 2;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 12px;
        font-size: 0.8rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        backdrop-filter: blur(6px);
    }

    /* ---------------------- HERO SECTION ---------------------- */
    .hero-section {
        background: var(--gradient-primary);
        position: relative;
        overflow: hidden;
        box-shadow: inset 0 0 120px rgba(255,255,255,0.15);
    }

    .hero-section::after {
        content: "";
        position: absolute;
        bottom: -40px;
        left: 0;
        right: 0;
        height: 80px;
        background: linear-gradient(to bottom, rgba(30,64,175,0.2), transparent);
        pointer-events: none;
    }

    /* ---------------------- FADE SMOOTH ---------------------- */
    .fade-smooth {
        opacity: 0;
        animation: fadeIn 1s ease forwards;
    }

    .fade-smooth-delayed {
        opacity: 0;
        animation: fadeIn 1s ease forwards 0.3s;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ---------------------- FOOTER ---------------------- */
    footer {
        background: var(--gradient-dark) !important;
        border-top: 1px solid rgba(255,255,255,0.1);
    }

    footer h5 {
        font-weight: 700;
        background: linear-gradient(135deg, #fff 0%, #e2e8f0 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* ---------------------- RESPONSIVE ---------------------- */
    @media (max-width: 768px) {
        .navbar-brand { font-size: 1.5rem; }
        .btn-primary, .btn-outline-light { padding: 0.6rem 1.5rem; font-size: 0.9rem; }
    }

    /* ---------------------- LOADING ---------------------- */
    .loading-spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255,255,255,.3);
        border-radius: 50%;
        border-top-color: #fff;
        animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin { to { transform: rotate(360deg); } }
</style>

</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-crown me-2"></i>TIXKOM
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('film.status', 'Play-Now') }}">
                            <i class="fas fa-play-circle me-1"></i>Now Showing
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('film.status', 'Coming-Soon') }}">
                            <i class="fas fa-clock me-1"></i>Coming Soon
                        </a>
                    </li>
                </ul>
                
                <div class="navbar-nav">
                    @auth
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-2"></i>
                                <span>{{ Auth::user()->nama }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="fas fa-user-edit me-2"></i>Edit Profile
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('pemesanan.riwayat') }}">
                                        <i class="fas fa-history me-2"></i>Booking History
                                    </a>
                                </li>
                                @if(Auth::user()->role === 'kasir')
                                <li>
                                    <a class="dropdown-item" href="{{ route('kasir.dashboard') }}">
                                        <i class="fas fa-cash-register me-2"></i>Kasir Dashboard
                                    </a>
                                </li>
                                @endif
                                @if(in_array(Auth::user()->role, ['admin', 'owner']))
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                        <i class="fas fa-chart-line me-2"></i>Admin Dashboard
                                    </a>
                                </li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="d-inline w-100">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light me-2">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            <i class="fas fa-user-plus me-1"></i>Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="text-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="mb-3">
                        <i class="fas fa-crown me-2"></i>TIXKOM
                    </h5>
                    <p class="opacity-80">Premium cinema experience with state-of-the-art technology and unparalleled comfort for movie enthusiasts.</p>
                    <div class="social-links mt-3">
                        <a href="#" class="text-light me-3 opacity-80 hover-lift">
                            <i class="fab fa-facebook fa-lg"></i>
                        </a>
                        <a href="#" class="text-light me-3 opacity-80 hover-lift">
                            <i class="fab fa-twitter fa-lg"></i>
                        </a>
                        <a href="#" class="text-light me-3 opacity-80 hover-lift">
                            <i class="fab fa-instagram fa-lg"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="{{ route('home') }}" class="text-light opacity-80 text-decoration-none hover-lift">Home</a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('film.status', 'Play-Now') }}" class="text-light opacity-80 text-decoration-none hover-lift">Now Showing</a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('film.status', 'Coming-Soon') }}" class="text-light opacity-80 text-decoration-none hover-lift">Coming Soon</a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3">Support</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="#" class="text-light opacity-80 text-decoration-none hover-lift">Help Center</a>
                        </li>
                        <li class="mb-2">
                            <a href="#" class="text-light opacity-80 text-decoration-none hover-lift">Contact Us</a>
                        </li>
                        <li class="mb-2">
                            <a href="#" class="text-light opacity-80 text-decoration-none hover-lift">Privacy Policy</a>
                        </li>
                        <li class="mb-2">
                            <a href="#" class="text-light opacity-80 text-decoration-none hover-lift">Terms of Service</a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3">Contact Info</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-map-marker-alt me-2 opacity-80"></i>
                            <span class="opacity-80">Jakarta, Indonesia</span>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone me-2 opacity-80"></i>
                            <span class="opacity-80">+62 21 1234 5678</span>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-envelope me-2 opacity-80"></i>
                            <span class="opacity-80">info@tixkom.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 opacity-20">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 opacity-80">&copy; 2024 TIXKOM. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0 opacity-80">Premium Cinema Experience</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Loading states for buttons
        document.addEventListener('DOMContentLoaded', function() {
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<span class="loading-spinner me-2"></span>Processing...';
                    }
                });
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>