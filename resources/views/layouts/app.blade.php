<!DOCTYPE html>
<html lang="id">
<head>
    @stack('scripts')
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

    /* ================= GLOBAL STYLES ================= */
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
    }

    .film-card:hover {
        transform: translateY(-10px);
        border-color: rgba(59,130,246,0.35);
        box-shadow: 0 25px 50px rgba(30,64,175,0.25);
    }

    .film-poster {
        height: 320px;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .film-card:hover .film-poster {
        transform: scale(1.1);
    }

    /* ---------------------- HOME PAGE SPECIFIC ---------------------- */
    .hero-section {
        background: var(--gradient-primary);
        padding: 120px 0;
        position: relative;
        overflow: hidden;
    }

    .btn-primary-glow {
        background: var(--gradient-primary);
        border: none;
        color: white;
        font-weight: 600;
        padding: 0.75rem 2rem;
        border-radius: 50px;
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
        transition: all 0.3s ease;
    }

    .btn-primary-glow:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(59, 130, 246, 0.6);
    }

    .section-bg {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    }

    .bg-gradient-dark {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    }

    .bg-gradient-light {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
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

    /* ---------------------- UTILITIES ---------------------- */
    .hover-lift:hover {
        transform: translateY(-2px);
    }

    .shadow-soft {
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .opacity-80 { opacity: 0.8; }
    .opacity-90 { opacity: 0.9; }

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

    @keyframes spin { 
        to { transform: rotate(360deg); } 
    }

    /* ---------------------- RESPONSIVE ---------------------- */
    @media (max-width: 768px) {
        .navbar-brand { font-size: 1.5rem; }
        .hero-section { padding: 80px 0; }
        .btn-primary, .btn-outline-light { padding: 0.6rem 1.5rem; }
    }
    /* ================= HERO SECTION STYLES ================= */
.hero-background {
    position: absolute;
    inset: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.03)" points="0,1000 1000,0 1000,1000"/></svg>');
    background-size: cover;
}

.hero-pattern {
    position: absolute;
    inset: 0;
    background-image:
        radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(120, 119, 198, 0.1) 0%, transparent 50%);
}

/* Floating Shapes */
.floating-shapes {
    position: absolute;
    inset: 0;
    overflow: hidden;
}

.shape {
    position: absolute;
    border-radius: 50%;
    opacity: 0.1;
    animation: floatShape 20s infinite ease-in-out;
}

.shape-1 {
    width: 200px;
    height: 200px;
    background: linear-gradient(45deg, #fbbf24, #f59e0b);
    top: 10%;
    left: 10%;
    animation-delay: 0s;
}

.shape-2 {
    width: 150px;
    height: 150px;
    background: linear-gradient(45deg, #ffffff, #e2e8f0);
    top: 60%;
    right: 15%;
    animation-delay: 3s;
}

.shape-3 {
    width: 100px;
    height: 100px;
    background: linear-gradient(45deg, #60a5fa, #3b82f6);
    bottom: 20%;
    left: 20%;
    animation-delay: 6s;
}

.shape-4 {
    width: 180px;
    height: 180px;
    background: linear-gradient(45deg, #fbbf24, #ffffff);
    top: 30%;
    right: 30%;
    animation-delay: 9s;
}

@keyframes floatShape {
    0%, 100% { transform: translate(0, 0) rotate(0deg); }
    25% { transform: translate(30px, -30px) rotate(90deg); }
    50% { transform: translate(-20px, 20px) rotate(180deg); }
    75% { transform: translate(20px, 30px) rotate(270deg); }
}

.min-vh-80 { min-height: 80vh; }

/* Hero Animations */
.pulse-animation {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); }
    50% { transform: scale(1.05); box-shadow: 0 6px 20px rgba(59, 130, 246, 0.5); }
}

.text-gradient {
    background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.text-gradient-reverse {
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.cinematic-glow {
    position: relative;
}

.cinematic-glow::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #fbbf24, #f59e0b);
}

/* Stats Cards */
.stat-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 15px;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.glow-text {
    text-shadow: 0 0 20px rgba(255, 255, 255, 0.5);
}

/* Hero Visual */
.hero-visual { 
    position: relative; 
    height: 500px; 
}

.floating-elements { 
    position: relative; 
    height: 100%; 
}

.movie-reel {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

.reel-circle {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 3px solid rgba(255, 255, 255, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    animation: reelRotate 10s linear infinite;
}

@keyframes reelRotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.ticket-float {
    position: absolute;
    color: white;
    opacity: 0.7;
    animation: ticketFloat 4s ease-in-out infinite;
}

.ticket-1 {
    top: 20%;
    left: 10%;
    animation-delay: 0s;
}

.ticket-2 {
    bottom: 20%;
    right: 10%;
    animation-delay: 2s;
}

@keyframes ticketFloat {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-30px) rotate(10deg); }
}

.particle-container {
    position: absolute;
    inset: 0;
}

.particle {
    position: absolute;
    width: 6px;
    height: 6px;
    background: white;
    border-radius: 50%;
    opacity: 0.8;
    animation: particleFloat 8s infinite ease-in-out;
}

.particle:nth-child(1) { top: 10%; left: 20%; animation-delay: 0s; }
.particle:nth-child(2) { top: 30%; right: 25%; animation-delay: 1.5s; }
.particle:nth-child(3) { bottom: 25%; left: 30%; animation-delay: 3s; }
.particle:nth-child(4) { top: 60%; right: 15%; animation-delay: 4.5s; }
.particle:nth-child(5) { bottom: 15%; right: 35%; animation-delay: 6s; }

@keyframes particleFloat {
    0%, 100% { transform: translateY(0) scale(1); opacity: 0.8; }
    50% { transform: translateY(-50px) scale(1.5); opacity: 0.3; }
}

/* ================= SECTION STYLES ================= */
.section-badge .badge {
    padding: 8px 16px;
    font-weight: 600;
}

.badge-animated {
    animation: badgeFloat 3s ease-in-out infinite;
}

@keyframes badgeFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
}

.section-divider {
    width: 80px;
    height: 4px;
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    margin: 25px auto 0;
    border-radius: 2px;
}

.section-divider-light {
    background: linear-gradient(90deg, #fbbf24, #f59e0b);
}

/* Film Card Enhancements */
.card-header-position {
    position: relative;
    overflow: hidden;
}

.film-header {
    position: relative;
    overflow: hidden;
}

.film-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(30, 64, 175, 0.95) 0%, rgba(59, 130, 246, 0.95) 100%);
    opacity: 0;
    transition: all 0.4s ease;
    display: flex;
    justify-content: center;
    align-items: center;
}

.film-card:hover .film-overlay {
    opacity: 1;
}

.overlay-actions {
    transform: translateY(20px);
    transition: transform 0.4s ease;
}

.film-card:hover .overlay-actions {
    transform: translateY(0);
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

.badge-glow {
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.5);
}

.badge-pulse {
    animation: badgePulse 2s infinite;
}

@keyframes badgePulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.film-quality-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    z-index: 2;
}

.film-ribbon {
    position: absolute;
    top: 20px;
    right: -35px;
    background: linear-gradient(45deg, #f59e0b, #fbbf24);
    color: #1e3a8a;
    padding: 5px 40px;
    transform: rotate(45deg);
    font-weight: bold;
    font-size: 0.75rem;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    z-index: 3;
}

.genre-badge {
    transition: all 0.3s ease;
}

.genre-badge:hover {
    transform: scale(1.1);
}

.price-highlight {
    position: relative;
}

.price-highlight::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    right: 0;
    height: 2px;
    background: var(--gradient-primary);
}

/* Features Section */
.feature-card {
    border-radius: 20px;
    border: 1px solid rgba(59, 130, 246, 0.1);
    background: white;
    transition: all 0.4s ease;
}

.feature-card:hover {
    transform: translateY(-10px);
    border-color: rgba(59, 130, 246, 0.3);
    box-shadow: 0 25px 50px rgba(59, 130, 246, 0.2);
}

.icon-wrapper {
    width: 90px;
    height: 90px;
    border-radius: 25px;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: auto;
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
}

.icon-bounce {
    animation: iconBounce 2s ease-in-out infinite;
}

@keyframes iconBounce {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

.feature-decoration {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    transform: scaleX(0);
    transition: transform 0.4s ease;
}

.feature-card:hover .feature-decoration {
    transform: scaleX(1);
}

/* CTA Section */
.cta-pattern {
    position: absolute;
    inset: 0;
    background-image: repeating-linear-gradient(45deg, transparent, transparent 50px, rgba(255, 255, 255, 0.05) 50px, rgba(255, 255, 255, 0.05) 52px);
    opacity: 0.5;
}

.btn-white-glow {
    background: white;
    border: none;
    color: #1e40af;
    font-weight: 600;
    box-shadow: 0 8px 25px rgba(255, 255, 255, 0.3);
}

.btn-white-glow:hover {
    color: #1e40af;
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(255, 255, 255, 0.5);
}

.btn-pulse {
    animation: btnPulse 2s infinite;
}

@keyframes btnPulse {
    0%, 100% { box-shadow: 0 8px 25px rgba(255, 255, 255, 0.3); }
    50% { box-shadow: 0 12px 40px rgba(255, 255, 255, 0.6); }
}

/* Utility Classes */
.bg-primary-soft {
    background-color: #dbeafe;
}

.bg-dark-soft {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
}

.coming-soon-poster {
    filter: grayscale(20%) brightness(0.9);
}

.film-card:hover .coming-soon-poster {
    filter: grayscale(0%) brightness(1);
}

.empty-state {
    padding: 60px 20px;
}

.empty-icon {
    animation: emptyIconFloat 3s ease-in-out infinite;
}

@keyframes emptyIconFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-15px); }
}

/* Button Variants */
.btn-hover-scale:hover {
    transform: scale(1.05);
}

.btn-hover-lift:hover {
    transform: translateY(-2px);
}

/* Animations */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.fade-smooth {
    animation: fadeInUp 1s ease-out;
}

.fade-smooth-delayed {
    animation: fadeInUp 1s ease-out 0.3s backwards;
}

.animate-fade-in {
    animation: fadeInUp 1s ease-out 0.2s backwards;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-visual { 
        height: 350px; 
        margin-top: 40px; 
    }
    
    .reel-circle {
        width: 150px;
        height: 150px;
    }
    
    .hero-buttons .btn {
        margin: 10px 5px !important;
    }
}   
    /* ================= FILM DETAIL PAGE STYLES ================= */
.film-detail-page .card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.1);
    overflow: hidden;
}

.film-detail-page .card-header {
    background: var(--gradient-primary);
    border-bottom: none;
    padding: 1.5rem;
}

.film-detail-page .card-header h2 {
    font-weight: 700;
    margin: 0;
}

.film-detail-page .card-img-top {
    border-radius: 15px;
    height: 500px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.film-detail-page .card-img-top:hover {
    transform: scale(1.02);
}

.film-detail-page .badge {
    font-size: 0.9em;
    padding: 0.5rem 1rem;
    border-radius: 8px;
}

.film-detail-page .bg-outline-primary {
    background: transparent;
    border: 2px solid var(--primary) !important;
    color: var(--primary) !important;
    transition: all 0.3s ease;
}

.film-detail-page .bg-outline-primary:hover {
    background: var(--primary) !important;
    color: white !important;
}

/* Film Info Styling */
.film-detail-page .row.mb-3 {
    border-bottom: 1px solid #e9ecef;
    padding-bottom: 1rem;
    margin-bottom: 1rem;
}

.film-detail-page .row.mb-3:last-of-type {
    border-bottom: none;
}

.film-detail-page strong {
    color: var(--primary-dark);
    font-weight: 600;
}

.film-detail-page .text-success {
    color: #28a745 !important;
    font-size: 1.2em;
}

/* Sinopsis Styling */
.film-detail-page .mb-3 p {
    line-height: 1.8;
    color: #555;
    text-align: justify;
    font-size: 1.1em;
}

/* Button Styling */
.film-detail-page .btn-lg {
    padding: 1rem 2rem;
    font-size: 1.1em;
    font-weight: 600;
    border-radius: 12px;
    transition: all 0.3s ease;
}

.film-detail-page .btn-primary {
    background: var(--gradient-primary);
    border: none;
    box-shadow: 0 5px 20px rgba(59, 130, 246, 0.4);
}

.film-detail-page .btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(59, 130, 246, 0.6);
}

/* Alert Styling */
.film-detail-page .alert {
    border: none;
    border-radius: 12px;
    padding: 1.5rem;
    font-size: 1.1em;
}

.film-detail-page .alert-warning {
    background: linear-gradient(135deg, #fff3cd, #ffeaa7);
    color: #856404;
    border-left: 4px solid #ffc107;
}

.film-detail-page .alert-secondary {
    background: linear-gradient(135deg, #e9ecef, #dee2e6);
    color: #495057;
    border-left: 4px solid #6c757d;
}

/* Jadwal Styling */
.film-detail-page .card.mt-4 {
    border: 2px solid #e9ecef;
}

.film-detail-page .card.mt-4 .card-header {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    color: var(--primary-dark);
    border-bottom: 1px solid #dee2e6;
}

.film-detail-page .card.mt-4 .card-header h4 {
    font-weight: 600;
}

.film-detail-page .text-primary {
    color: var(--primary) !important;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.film-detail-page .d-flex.flex-wrap {
    gap: 0.5rem;
}

.film-detail-page .badge.bg-outline-primary {
    font-size: 0.9em;
    padding: 0.5rem 1rem;
    border-radius: 25px;
    transition: all 0.3s ease;
    cursor: default;
}

.film-detail-page .badge.bg-outline-primary:hover {
    background: var(--primary) !important;
    color: white !important;
    transform: translateY(-2px);
}

/* Responsive Design */
@media (max-width: 768px) {
    .film-detail-page .card-img-top {
        height: 400px;
    }
    
    .film-detail-page .btn-lg {
        width: 100%;
        margin-bottom: 1rem;
    }
    
    .film-detail-page .col-md-6 {
        margin-bottom: 1rem;
    }
    
    .film-detail-page .d-flex.flex-wrap {
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .film-detail-page .card-img-top {
        height: 350px;
    }
    
    .film-detail-page .card-header {
        padding: 1rem;
    }
    
    .film-detail-page .card-body {
        padding: 1rem;
    }
    
    .film-detail-page .btn-lg {
        font-size: 1em;
        padding: 0.875rem 1.5rem;
    }
}

/* Animation for page load */
.film-detail-page .container {
    animation: fadeInUp 0.8s ease-out;
}

/* Status Badge Colors */
.film-detail-page .bg-success {
    background: linear-gradient(135deg, #28a745, #20c997) !important;
}

.film-detail-page .bg-warning {
    background: linear-gradient(135deg, #ffc107, #fd7e14) !important;
}

.film-detail-page .bg-secondary {
    background: linear-gradient(135deg, #6c757d, #495057) !important;
}

/* Price Highlight */
.film-detail-page .text-success.fw-bold {
    font-size: 1.3em;
    text-shadow: 0 2px 4px rgba(40, 167, 69, 0.3);
}

/* Genre Badge Enhancement */
.film-detail-page .badge.bg-secondary {
    background: linear-gradient(135deg, #6c757d, #495057) !important;
    color: white;
    font-size: 0.9em;
    padding: 0.5rem 1rem;
}
/* ================= PILIH JADWAL PAGE STYLES ================= */
.pilih-jadwal-page .breadcrumb {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-radius: 10px;
    padding: 1rem 1.5rem;
    margin-bottom: 2rem;
}

.pilih-jadwal-page .breadcrumb-item a {
    color: var(--primary);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.pilih-jadwal-page .breadcrumb-item a:hover {
    color: var(--primary-dark);
}

.pilih-jadwal-page .breadcrumb-item.active {
    color: #6c757d;
    font-weight: 600;
}

.pilih-jadwal-page .card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.1);
    overflow: hidden;
}

.pilih-jadwal-page .card-header {
    background: var(--gradient-primary);
    border-bottom: none;
    padding: 1.5rem;
}

.pilih-jadwal-page .card-header h3 {
    font-weight: 700;
    margin: 0;
    color: white;
}

.pilih-jadwal-page .card-header .fa-calendar-alt {
    color: rgba(255,255,255,0.9);
}

/* Date Card Styling */
.pilih-jadwal-page .col-md-6 .card {
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
    height: 100%;
}

.pilih-jadwal-page .col-md-6 .card:hover {
    border-color: var(--primary-light);
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.2);
}

.pilih-jadwal-page .col-md-6 .card-header {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-bottom: 1px solid #dee2e6;
    padding: 1.25rem;
}

.pilih-jadwal-page .col-md-6 .card-header h5 {
    color: var(--primary-dark);
    font-weight: 600;
    margin: 0;
}

.pilih-jadwal-page .col-md-6 .card-body {
    padding: 1.5rem;
}

/* Jadwal Item Styling */
.pilih-jadwal-page .border.rounded {
    border: 2px solid #e9ecef !important;
    border-radius: 12px !important;
    transition: all 0.3s ease;
    background: white;
}

.pilih-jadwal-page .border.rounded:hover {
    border-color: var(--primary) !important;
    background: #f8f9fa;
    transform: translateX(5px);
}

.pilih-jadwal-page .d-flex.justify-content-between {
    align-items: center;
}

.pilih-jadwal-page h6.mb-1 {
    color: var(--primary-dark);
    font-weight: 600;
    font-size: 1.1em;
}

.pilih-jadwal-page .text-muted {
    color: #6c757d !important;
    font-size: 0.9em;
}

.pilih-jadwal-page .text-success.fw-bold {
    color: #28a745 !important;
    font-size: 1.1em;
    font-weight: 700;
}

/* Button Styling */
.pilih-jadwal-page .btn-primary.btn-sm {
    background: var(--gradient-primary);
    border: none;
    border-radius: 8px;
    padding: 0.5rem 1rem;
    font-weight: 600;
    font-size: 0.9em;
    transition: all 0.3s ease;
    box-shadow: 0 3px 10px rgba(59, 130, 246, 0.3);
}

.pilih-jadwal-page .btn-primary.btn-sm:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(59, 130, 246, 0.4);
}

/* Empty State Styling */
.pilih-jadwal-page .text-center.py-5 {
    padding: 3rem 1rem;
}

.pilih-jadwal-page .fa-calendar-times {
    color: #6c757d;
    opacity: 0.7;
    margin-bottom: 1.5rem;
}

.pilih-jadwal-page .text-muted h4 {
    color: #6c757d;
    margin-bottom: 1rem;
    font-weight: 600;
}

.pilih-jadwal-page .text-muted p {
    color: #6c757d;
    margin-bottom: 2rem;
    font-size: 1.1em;
}

/* Responsive Design */
@media (max-width: 768px) {
    .pilih-jadwal-page .col-md-6 {
        margin-bottom: 1.5rem;
    }
    
    .pilih-jadwal-page .d-flex.justify-content-between {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .pilih-jadwal-page .d-flex.justify-content-between > div:last-child {
        display: flex;
        align-items: center;
        gap: 1rem;
        width: 100%;
        justify-content: space-between;
    }
    
    .pilih-jadwal-page .btn-primary.btn-sm {
        width: auto;
        min-width: 120px;
    }
}

@media (max-width: 576px) {
    .pilih-jadwal-page .breadcrumb {
        padding: 0.75rem 1rem;
        font-size: 0.9em;
    }
    
    .pilih-jadwal-page .card-header {
        padding: 1rem;
    }
    
    .pilih-jadwal-page .card-body {
        padding: 1rem;
    }
    
    .pilih-jadwal-page .col-md-6 .card-body {
        padding: 1rem;
    }
    
    .pilih-jadwal-page .border.rounded {
        padding: 1rem !important;
    }
}

/* Animation for cards */
.pilih-jadwal-page .col-md-6 .card {
    animation: fadeInUp 0.6s ease-out;
}

.pilih-jadwal-page .col-md-6:nth-child(odd) .card {
    animation-delay: 0.1s;
}

.pilih-jadwal-page .col-md-6:nth-child(even) .card {
    animation-delay: 0.2s;
}

/* Status indicators */
.pilih-jadwal-page .badge {
    font-size: 0.8em;
    padding: 0.4rem 0.8rem;
    border-radius: 6px;
}

/* Price highlight animation */
.pilih-jadwal-page .text-success.fw-bold {
    position: relative;
}

.pilih-jadwal-page .text-success.fw-bold::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, #28a745, transparent);
    opacity: 0.7;
}
/* ================= PILIH KURSI PAGE STYLES ================= */
.pilih-kursi-page .breadcrumb {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-radius: 10px;
    padding: 1rem 1.5rem;
    margin-bottom: 2rem;
    border: 1px solid #dee2e6;
}

.pilih-kursi-page .breadcrumb-item a {
    color: var(--primary);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.pilih-kursi-page .breadcrumb-item a:hover {
    color: var(--primary-dark);
    text-decoration: underline;
}

.pilih-kursi-page .breadcrumb-item.active {
    color: #6c757d;
    font-weight: 600;
}

.pilih-kursi-page .card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.1);
    overflow: hidden;
}

.pilih-kursi-page .card-header {
    border-bottom: none;
    padding: 1.5rem;
}

.pilih-kursi-page .card-header.bg-primary {
    background: var(--gradient-primary) !important;
}

.pilih-kursi-page .card-header h3 {
    font-weight: 700;
    margin: 0;
    color: white;
}

.pilih-kursi-page .card-header .opacity-75 {
    opacity: 0.9 !important;
}

/* Film Info Card */
.pilih-kursi-page .bg-light {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef) !important;
    border: 1px solid #dee2e6;
}

.pilih-kursi-page .bg-light .card-body {
    padding: 1.5rem;
}

.pilih-kursi-page .rounded.shadow-sm {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1) !important;
    transition: transform 0.3s ease;
}

.pilih-kursi-page .rounded.shadow-sm:hover {
    transform: scale(1.05);
}

/* Screen Styles */
.pilih-kursi-page .screen-display {
    position: relative;
    margin: 2rem 0;
}

.pilih-kursi-page .screen {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    font-weight: bold;
    letter-spacing: 3px;
    position: relative;
    border-radius: 8px;
    padding: 1rem 2rem;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.pilih-kursi-page .screen-reflection {
    width: 80%;
    height: 8px;
    background: linear-gradient(135deg, transparent 0%, rgba(102, 126, 234, 0.3) 50%, transparent 100%);
    margin: 0 auto;
    border-radius: 50%;
    filter: blur(2px);
}

/* Seat Layout Container */
.pilih-kursi-page .seat-layout-container {
    max-width: 650px;
    margin: 0 auto;
    padding: 2rem;
    background: linear-gradient(135deg, #ffffff, #f8f9fa);
    border-radius: 15px;
    border: 2px solid #e9ecef;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

/* Seat Grid System */
.pilih-kursi-page .seat-row {
    display: grid;
    grid-template-columns: repeat(10, 1fr);
    gap: 10px;
    justify-items: center;
    align-items: center;
    margin-bottom: 30px;
}

.pilih-kursi-page .row-label {
    font-size: 0.9rem;
    margin-bottom: 15px;
    text-align: center;
    font-weight: 600;
    color: var(--primary);
    background: rgba(59, 130, 246, 0.1);
    padding: 0.5rem 1rem;
    border-radius: 20px;
    display: inline-block;
}

/* Seat Styles */
.pilih-kursi-page .seat {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 45px;
    height: 45px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    position: relative;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.pilih-kursi-page .seat.available {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    border-color: #28a745;
}

.pilih-kursi-page .seat.available:hover {
    background: linear-gradient(135deg, #218838, #1e9e6e);
    transform: scale(1.15);
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.4);
}

.pilih-kursi-page .seat.occupied {
    background: linear-gradient(135deg, #dc3545, #e83e8c);
    color: white;
    cursor: not-allowed;
    opacity: 0.7;
    box-shadow: none;
}

.pilih-kursi-page .seat.selected {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    border-color: #0056b3;
    transform: scale(1.15);
    box-shadow: 0 4px 15px rgba(0, 123, 255, 0.5);
    animation: seatPulse 2s infinite;
}

@keyframes seatPulse {
    0% { transform: scale(1.15); box-shadow: 0 4px 15px rgba(0, 123, 255, 0.5); }
    50% { transform: scale(1.2); box-shadow: 0 6px 20px rgba(0, 123, 255, 0.7); }
    100% { transform: scale(1.15); box-shadow: 0 4px 15px rgba(0, 123, 255, 0.5); }
}

/* Order Summary */
.pilih-kursi-page .sticky-top {
    position: sticky;
    top: 100px;
}

.pilih-kursi-page .card-header.bg-success {
    background: linear-gradient(135deg, #28a745, #20c997) !important;
}

.pilih-kursi-page .order-details {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    padding: 1.5rem;
    border-radius: 12px;
    border: 1px solid #dee2e6;
}

.pilih-kursi-page .text-success {
    color: #28a745 !important;
    font-weight: 700;
}

/* Button Styles */
.pilih-kursi-page .btn-success {
    background: linear-gradient(135deg, #28a745, #20c997);
    border: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 1.1em;
    padding: 1rem 2rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
}

.pilih-kursi-page .btn-success:hover:not(:disabled) {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.6);
}

.pilih-kursi-page .btn-success:disabled {
    background: #6c757d;
    transform: none;
    box-shadow: none;
}

/* Legend Styles */
.pilih-kursi-page .legend-seat {
    width: 35px;
    height: 35px;
    font-size: 0.8rem;
    border-radius: 8px;
}

.pilih-kursi-page .legend-item {
    padding: 0.5rem;
    border-radius: 8px;
    transition: background 0.3s ease;
}

.pilih-kursi-page .legend-item:hover {
    background: rgba(0,0,0,0.03);
}

/* Responsive Design */
@media (max-width: 992px) {
    .pilih-kursi-page .seat-layout-container {
        padding: 1.5rem;
    }
    
    .pilih-kursi-page .seat {
        width: 40px;
        height: 40px;
        font-size: 0.85rem;
    }
}

@media (max-width: 768px) {
    .pilih-kursi-page .seat-row {
        grid-template-columns: repeat(5, 1fr);
        gap: 8px;
    }
    
    .pilih-kursi-page .seat {
        width: 35px;
        height: 35px;
        font-size: 0.8rem;
    }
    
    .pilih-kursi-page .seat-layout-container {
        padding: 1rem;
    }
    
    .pilih-kursi-page .screen {
        padding: 0.75rem 1.5rem;
        font-size: 0.9em;
    }
    
    .pilih-kursi-page .legend-seat {
        width: 30px;
        height: 30px;
    }
}

@media (max-width: 576px) {
    .pilih-kursi-page .breadcrumb {
        padding: 0.75rem 1rem;
        font-size: 0.85em;
    }
    
    .pilih-kursi-page .card-header {
        padding: 1rem;
    }
    
    .pilih-kursi-page .card-body {
        padding: 1rem;
    }
    
    .pilih-kursi-page .seat {
        width: 30px;
        height: 30px;
        font-size: 0.75rem;
    }
    
    .pilih-kursi-page .btn-success {
        font-size: 1em;
        padding: 0.875rem 1.5rem;
    }
}

/* Animation for page load */
.pilih-kursi-page .container {
    animation: fadeInUp 0.8s ease-out;
}

/* Badge Styles */
.pilih-kursi-page .badge.bg-primary {
    background: var(--gradient-primary) !important;
    font-size: 0.8em;
    padding: 0.4rem 0.8rem;
    border-radius: 6px;
}

/* Text Emphasis */
.pilih-kursi-page .fw-bold {
    color: var(--primary-dark);
}

.pilih-kursi-page .text-primary {
    color: var(--primary) !important;
}

/* Hover effects */
.pilih-kursi-page .shadow-sm:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.15) !important;
}
/* ================= RIWAYAT PEMESANAN PAGE STYLES ================= */
.riwayat-pemesanan-page .card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.1);
    overflow: hidden;
}

.riwayat-pemesanan-page .card-header {
    background: var(--gradient-primary);
    border-bottom: none;
    padding: 1.5rem;
}

.riwayat-pemesanan-page .card-header h3 {
    font-weight: 700;
    margin: 0;
    color: white;
}

.riwayat-pemesanan-page .card-header .fa-history {
    color: rgba(255,255,255,0.9);
}

/* Table Styling */
.riwayat-pemesanan-page .table-responsive {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 15px rgba(0,0,0,0.08);
}

.riwayat-pemesanan-page .table {
    margin-bottom: 0;
    border-collapse: separate;
    border-spacing: 0;
}

.riwayat-pemesanan-page .table thead th {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-bottom: 2px solid var(--primary);
    color: var(--primary-dark);
    font-weight: 600;
    padding: 1.25rem 1rem;
    text-align: center;
    font-size: 0.95em;
}

.riwayat-pemesanan-page .table tbody td {
    padding: 1.25rem 1rem;
    vertical-align: middle;
    border-bottom: 1px solid #e9ecef;
    text-align: center;
}

.riwayat-pemesanan-page .table tbody tr {
    transition: all 0.3s ease;
    background: white;
}

.riwayat-pemesanan-page .table tbody tr:hover {
    background: linear-gradient(135deg, #f8f9fa, #f1f3f4);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.riwayat-pemesanan-page .table-striped tbody tr:nth-of-type(odd) {
    background-color: rgba(0,0,0,0.02);
}

.riwayat-pemesanan-page .table-striped tbody tr:nth-of-type(odd):hover {
    background: linear-gradient(135deg, #f1f3f4, #e9ecef);
}

/* Kode Pemesanan */
.riwayat-pemesanan-page .table td:first-child {
    font-family: 'Courier New', monospace;
    font-weight: 600;
    color: var(--primary-dark);
}

/* Film Info Styling */
.riwayat-pemesanan-page .d-flex.align-items-center img {
    border-radius: 8px;
    transition: transform 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.riwayat-pemesanan-page .d-flex.align-items-center img:hover {
    transform: scale(1.05);
}

.riwayat-pemesanan-page .d-flex.align-items-center strong {
    color: var(--primary-dark);
    font-size: 0.95em;
    line-height: 1.3;
}

.riwayat-pemesanan-page .d-flex.align-items-center .text-muted {
    font-size: 0.85em;
}

/* Tanggal Tayang */
.riwayat-pemesanan-page .table td:nth-child(3) {
    font-weight: 500;
    color: #495057;
}

.riwayat-pemesanan-page .table td:nth-child(3) .text-muted {
    font-size: 0.85em;
}

/* Badge Styling */
.riwayat-pemesanan-page .badge {
    font-size: 0.8em;
    padding: 0.5rem 0.8rem;
    border-radius: 8px;
    font-weight: 600;
}

.riwayat-pemesanan-page .badge.bg-secondary {
    background: linear-gradient(135deg, #6c757d, #495057) !important;
    color: white;
}

.riwayat-pemesanan-page .badge.bg-success {
    background: linear-gradient(135deg, #28a745, #20c997) !important;
    color: white;
}

.riwayat-pemesanan-page .badge.bg-warning {
    background: linear-gradient(135deg, #ffc107, #fd7e14) !important;
    color: #212529;
}

.riwayat-pemesanan-page .badge.bg-danger {
    background: linear-gradient(135deg, #dc3545, #e83e8c) !important;
    color: white;
}

/* Harga Styling */
.riwayat-pemesanan-page .text-success {
    color: #28a745 !important;
    font-weight: 700;
    font-size: 1em;
}

/* Button Group Styling */
.riwayat-pemesanan-page .btn-group {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
}

.riwayat-pemesanan-page .btn {
    border: none;
    border-radius: 0;
    padding: 0.5rem 0.75rem;
    transition: all 0.3s ease;
}

.riwayat-pemesanan-page .btn:first-child {
    border-radius: 8px 0 0 8px;
}

.riwayat-pemesanan-page .btn:last-child {
    border-radius: 0 8px 8px 0;
}

.riwayat-pemesanan-page .btn-outline-primary {
    background: white;
    color: var(--primary);
    border: 1px solid var(--primary);
}

.riwayat-pemesanan-page .btn-outline-primary:hover {
    background: var(--primary);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.riwayat-pemesanan-page .btn-success {
    background: linear-gradient(135deg, #28a745, #20c997);
    color: white;
    border: 1px solid #28a745;
}

.riwayat-pemesanan-page .btn-success:hover {
    background: linear-gradient(135deg, #218838, #1e9e6e);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
}

/* Empty State Styling */
.riwayat-pemesanan-page .text-center.py-5 {
    padding: 4rem 2rem;
}

.riwayat-pemesanan-page .fa-ticket-alt {
    color: #6c757d;
    opacity: 0.6;
    margin-bottom: 1.5rem;
}

.riwayat-pemesanan-page .text-muted h4 {
    color: #6c757d;
    margin-bottom: 1rem;
    font-weight: 600;
}

.riwayat-pemesanan-page .text-muted p {
    color: #6c757d;
    margin-bottom: 2rem;
    font-size: 1.1em;
}

.riwayat-pemesanan-page .btn-primary {
    background: var(--gradient-primary);
    border: none;
    border-radius: 12px;
    padding: 0.75rem 2rem;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
}

.riwayat-pemesanan-page .btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(59, 130, 246, 0.6);
}

/* Responsive Design */
@media (max-width: 992px) {
    .riwayat-pemesanan-page .table-responsive {
        font-size: 0.9em;
    }
    
    .riwayat-pemesanan-page .table thead th,
    .riwayat-pemesanan-page .table tbody td {
        padding: 1rem 0.75rem;
    }
    
    .riwayat-pemesanan-page .d-flex.align-items-center img {
        width: 35px;
        height: 50px;
    }
}

@media (max-width: 768px) {
    .riwayat-pemesanan-page .table-responsive {
        border-radius: 8px;
    }
    
    .riwayat-pemesanan-page .table thead {
        display: none;
    }
    
    .riwayat-pemesanan-page .table tbody tr {
        display: block;
        margin-bottom: 1.5rem;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 1rem;
        background: white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }
    
    .riwayat-pemesanan-page .table tbody td {
        display: block;
        text-align: left;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f8f9fa;
    }
    
    .riwayat-pemesanan-page .table tbody td:before {
        content: attr(data-label);
        font-weight: 600;
        color: var(--primary);
        display: block;
        margin-bottom: 0.25rem;
        font-size: 0.85em;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .riwayat-pemesanan-page .table tbody td:last-child {
        border-bottom: none;
        text-align: center;
        padding-top: 1rem;
    }
    
    .riwayat-pemesanan-page .btn-group {
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .riwayat-pemesanan-page .card-header {
        padding: 1rem;
    }
    
    .riwayat-pemesanan-page .card-body {
        padding: 1rem;
    }
    
    .riwayat-pemesanan-page .text-center.py-5 {
        padding: 3rem 1rem;
    }
    
    .riwayat-pemesanan-page .btn-primary {
        width: 100%;
        padding: 0.875rem 1.5rem;
    }
}

/* Animation for table rows */
.riwayat-pemesanan-page .table tbody tr {
    animation: fadeInUp 0.5s ease-out;
}

.riwayat-pemesanan-page .table tbody tr:nth-child(1) { animation-delay: 0.1s; }
.riwayat-pemesanan-page .table tbody tr:nth-child(2) { animation-delay: 0.2s; }
.riwayat-pemesanan-page .table tbody tr:nth-child(3) { animation-delay: 0.3s; }
.riwayat-pemesanan-page .table tbody tr:nth-child(4) { animation-delay: 0.4s; }

/* Status indicator animation */
.riwayat-pemesanan-page .badge.bg-warning {
    animation: pulseWarning 2s infinite;
}

@keyframes pulseWarning {
    0% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.4); }
    70% { box-shadow: 0 0 0 10px rgba(255, 193, 7, 0); }
    100% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0); }
}
/* ================= INVOICE PAGE STYLES ================= */
.invoice-page .card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    overflow: hidden;
}

.invoice-page .card-header {
    background: linear-gradient(135deg, #198754, #20c997) !important;
    border-bottom: none;
    padding: 2rem;
    text-align: center;
}

.invoice-page .card-header h1 {
    font-weight: 800;
    margin: 0;
    color: white;
    font-size: 2.5rem;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

.invoice-page .card-header p {
    font-size: 1.1em;
    opacity: 0.9;
    margin: 0.5rem 0 0 0;
}

.invoice-page .card-body {
    padding: 2.5rem;
}

/* Header Info Styling */
.invoice-page .row.mb-4 {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    padding: 1.5rem;
    border-radius: 12px;
    margin-bottom: 2rem !important;
}

.invoice-page h5 {
    color: var(--primary-dark);
    font-weight: 600;
    margin-bottom: 1rem;
}

.invoice-page .text-md-end {
    border-left: 2px solid #dee2e6;
    padding-left: 2rem;
}

/* Film Details Styling */
.invoice-page .img-fluid.rounded {
    border-radius: 12px !important;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    transition: transform 0.3s ease;
}

.invoice-page .img-fluid.rounded:hover {
    transform: scale(1.05);
}

.invoice-page .text-primary {
    color: var(--primary-dark) !important;
    font-weight: 700;
    margin-bottom: 1rem;
}

.invoice-page .text-muted.mb-2 {
    line-height: 1.6;
    font-size: 0.95em;
}

/* Badge Styling */
.invoice-page .badge {
    font-size: 0.9em;
    padding: 0.6rem 1rem;
    border-radius: 8px;
    font-weight: 600;
}

.invoice-page .badge.bg-success {
    background: linear-gradient(135deg, #28a745, #20c997) !important;
}

.invoice-page .badge.bg-warning {
    background: linear-gradient(135deg, #ffc107, #fd7e14) !important;
    color: #212529 !important;
}

.invoice-page .badge.bg-danger {
    background: linear-gradient(135deg, #dc3545, #e83e8c) !important;
}

.invoice-page .badge.bg-primary {
    background: var(--gradient-primary) !important;
}

.invoice-page .badge.bg-secondary {
    background: linear-gradient(135deg, #6c757d, #495057) !important;
    font-size: 1em !important;
    padding: 0.75rem 1rem;
}

/* Seat Badges */
.invoice-page .d-flex.flex-wrap.gap-2 {
    margin-top: 0.5rem;
}

/* Table Styling */
.invoice-page .table {
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.invoice-page .table-bordered {
    border: 1px solid #dee2e6;
}

.invoice-page .table-bordered td {
    padding: 1rem;
    border-color: #e9ecef;
}

.invoice-page .table-bordered tr:first-child td {
    border-top: none;
}

.invoice-page .table-success {
    background: linear-gradient(135deg, #d4edda, #c3e6cb);
}

.invoice-page .table-success td {
    font-size: 1.1em;
    font-weight: 700;
    color: #155724;
}

.invoice-page .text-success {
    color: #198754 !important;
    font-weight: 700;
}

/* Alert Styling */
.invoice-page .alert {
    border: none;
    border-radius: 12px;
    padding: 1.5rem;
    border-left: 4px solid;
}

.invoice-page .alert-info {
    background: linear-gradient(135deg, #d1ecf1, #bee5eb);
    border-left-color: #17a2b8;
    color: #0c5460;
}

.invoice-page .alert-success {
    background: linear-gradient(135deg, #d4edda, #c3e6cb);
    border-left-color: #28a745;
    color: #155724;
}

.invoice-page .alert-danger {
    background: linear-gradient(135deg, #f8d7da, #f1b0b7);
    border-left-color: #dc3545;
    color: #721c24;
}

.invoice-page .alert-warning {
    background: linear-gradient(135deg, #fff3cd, #ffeaa7);
    border-left-color: #ffc107;
    color: #856404;
}

.invoice-page .alert h6 {
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.invoice-page .alert ul {
    margin-bottom: 0;
    padding-left: 1.5rem;
}

.invoice-page .alert li {
    margin-bottom: 0.25rem;
}

/* Button Styling */
.invoice-page .btn {
    border-radius: 10px;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
}

.invoice-page .btn-outline-secondary {
    background: white;
    color: #6c757d;
    border: 2px solid #6c757d;
}

.invoice-page .btn-outline-secondary:hover {
    background: #6c757d;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
}

.invoice-page .btn-primary {
    background: var(--gradient-primary);
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
}

.invoice-page .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(59, 130, 246, 0.6);
}

.invoice-page .btn-success {
    background: linear-gradient(135deg, #28a745, #20c997);
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
}

.invoice-page .btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.6);
}

.invoice-page .btn-group {
    gap: 0.5rem;
}

/* Print Styles */
@media print {
    .invoice-page .navbar,
    .invoice-page .footer,
    .invoice-page .btn {
        display: none !important;
    }
    
    .invoice-page .card {
        border: none !important;
        box-shadow: none !important;
        margin: 0 !important;
    }
    
    .invoice-page .card-header {
        background: #198754 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    .invoice-page .card-body {
        padding: 1rem !important;
    }
    
    .invoice-page .alert {
        background: #f8f9fa !important;
        border: 1px solid #dee2e6 !important;
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .invoice-page .card-header {
        padding: 1.5rem;
    }
    
    .invoice-page .card-header h1 {
        font-size: 2rem;
    }
    
    .invoice-page .card-body {
        padding: 1.5rem;
    }
    
    .invoice-page .text-md-end {
        border-left: none;
        border-top: 2px solid #dee2e6;
        padding-left: 0;
        padding-top: 1.5rem;
        margin-top: 1.5rem;
        text-align: left !important;
    }
    
    .invoice-page .row.mb-4 {
        padding: 1rem;
    }
    
    .invoice-page .d-flex.justify-content-between {
        flex-direction: column;
        gap: 1rem;
    }
    
    .invoice-page .btn-group {
        width: 100%;
        justify-content: center;
    }
    
    .invoice-page .btn {
        width: 100%;
        margin-bottom: 0.5rem;
    }
}

@media (max-width: 576px) {
    .invoice-page .card-header {
        padding: 1rem;
    }
    
    .invoice-page .card-body {
        padding: 1rem;
    }
    
    .invoice-page .card-header h1 {
        font-size: 1.75rem;
    }
    
    .invoice-page .badge.bg-secondary {
        font-size: 0.9em !important;
        padding: 0.5rem 0.75rem;
    }
}

/* Animation for invoice load */
.invoice-page .card {
    animation: fadeInUp 0.8s ease-out;
}

/* Status badge animations */
.invoice-page .badge.bg-warning {
    animation: pulseWarning 2s infinite;
}

.invoice-page .badge.bg-success {
    animation: pulseSuccess 2s infinite;
}

@keyframes pulseWarning {
    0% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.4); }
    70% { box-shadow: 0 0 0 10px rgba(255, 193, 7, 0); }
    100% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0); }
}

@keyframes pulseSuccess {
    0% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.4); }
    70% { box-shadow: 0 0 0 10px rgba(40, 167, 69, 0); }
    100% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0); }
}

/* Hover effects */
.invoice-page .table-bordered tr:hover {
    background: rgba(0,0,0,0.02);
}

.invoice-page .badge.bg-secondary:hover {
    transform: scale(1.05);
    transition: transform 0.2s ease;
}
/* ================= PEMBAYARAN PAGE STYLES ================= */
.pembayaran-page .breadcrumb {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-radius: 10px;
    padding: 1rem 1.5rem;
    margin-bottom: 2rem;
    border: 1px solid #dee2e6;
}

.pembayaran-page .breadcrumb-item a {
    color: var(--primary);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.pembayaran-page .breadcrumb-item a:hover {
    color: var(--primary-dark);
    text-decoration: underline;
}

.pembayaran-page .breadcrumb-item.active {
    color: #6c757d;
    font-weight: 600;
}

.pembayaran-page .card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.1);
    overflow: hidden;
}

.pembayaran-page .card-header {
    border-bottom: none;
    padding: 1.5rem;
}

.pembayaran-page .card-header.bg-primary {
    background: var(--gradient-primary) !important;
}

.pembayaran-page .card-header h3 {
    font-weight: 700;
    margin: 0;
    color: white;
}

/* Alert Styling */
.pembayaran-page .alert {
    border: none;
    border-radius: 12px;
    padding: 1.5rem;
    border-left: 4px solid;
}

.pembayaran-page .alert-info {
    background: linear-gradient(135deg, #d1ecf1, #bee5eb);
    border-left-color: #17a2b8;
    color: #0c5460;
}

.pembayaran-page .alert-warning {
    background: linear-gradient(135deg, #fff3cd, #ffeaa7);
    border-left-color: #ffc107;
    color: #856404;
}

.pembayaran-page .alert-heading {
    font-weight: 600;
    margin-bottom: 1rem;
    color: #0c5460;
}

/* Payment Method Selection */
.pembayaran-page .border.rounded {
    border: 2px solid #e9ecef !important;
    border-radius: 12px !important;
    background: linear-gradient(135deg, #ffffff, #f8f9fa);
    transition: all 0.3s ease;
}

.pembayaran-page .border.rounded:hover {
    border-color: var(--primary-light) !important;
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.1);
}

.pembayaran-page .form-check {
    padding: 1rem;
    border-bottom: 1px solid #f1f3f4;
    transition: background 0.3s ease;
    border-radius: 8px;
    margin-bottom: 0.5rem;
}

.pembayaran-page .form-check:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.pembayaran-page .form-check:hover {
    background: rgba(59, 130, 246, 0.05);
}

.pembayaran-page .form-check-input {
    width: 1.2em;
    height: 1.2em;
    margin-top: 0.2em;
    border: 2px solid #6c757d;
    transition: all 0.3s ease;
}

.pembayaran-page .form-check-input:checked {
    background-color: var(--primary);
    border-color: var(--primary);
    box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
}

.pembayaran-page .form-check-label {
    font-weight: 500;
    color: #495057;
    cursor: pointer;
    margin-left: 0.5rem;
}

.pembayaran-page .form-check-input:checked + .form-check-label {
    color: var(--primary-dark);
    font-weight: 600;
}

/* Payment Method Icons */
.pembayaran-page .fa-money-bill-wave.text-success {
    color: #28a745 !important;
}

.pembayaran-page .fa-exchange-alt.text-info {
    color: #17a2b8 !important;
}

.pembayaran-page .fa-mobile-alt.text-warning {
    color: #ffc107 !important;
}

/* Upload Section */
.pembayaran-page #uploadBuktiWrapper {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    padding: 1.5rem;
    border-radius: 12px;
    border: 2px dashed #dee2e6;
    transition: all 0.3s ease;
}

.pembayaran-page #uploadBuktiWrapper.active {
    border-color: var(--primary);
    background: linear-gradient(135deg, #e3f2fd, #bbdefb);
}

.pembayaran-page .form-control {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
}

.pembayaran-page .form-control:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
}

.pembayaran-page .text-muted {
    font-size: 0.9em;
    margin-top: 0.5rem;
}

/* Payment Instructions */
.pembayaran-page #paymentInstructions .card {
    border: 2px solid #e9ecef;
}

.pembayaran-page #paymentInstructions .card-header {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef) !important;
    border-bottom: 1px solid #dee2e6;
    padding: 1.25rem;
}

.pembayaran-page #paymentInstructions .card-header h6 {
    color: var(--primary-dark);
    font-weight: 600;
    margin: 0;
}

.pembayaran-page #paymentInstructions .card-body {
    padding: 1.5rem;
}

.pembayaran-page #paymentInstructions ol,
.pembayaran-page #paymentInstructions ul {
    margin-bottom: 1rem;
    padding-left: 1.5rem;
}

.pembayaran-page #paymentInstructions li {
    margin-bottom: 0.5rem;
    line-height: 1.5;
}

/* Button Styling */
.pembayaran-page .btn {
    border-radius: 12px;
    padding: 0.875rem 2rem;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
}

.pembayaran-page .btn-success {
    background: linear-gradient(135deg, #28a745, #20c997);
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
}

.pembayaran-page .btn-success:hover:not(:disabled) {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.6);
}

.pembayaran-page .btn-success:disabled {
    background: #6c757d;
    transform: none;
    box-shadow: none;
    cursor: not-allowed;
}

.pembayaran-page .btn-outline-secondary {
    background: white;
    color: #6c757d;
    border: 2px solid #6c757d;
}

.pembayaran-page .btn-outline-secondary:hover {
    background: #6c757d;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
}

/* Order Summary Card */
.pembayaran-page .sticky-top {
    position: sticky;
    top: 100px;
}

.pembayaran-page .card-header.bg-light {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef) !important;
    border-bottom: 1px solid #dee2e6;
}

.pembayaran-page .bg-light.rounded {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef) !important;
    border: 1px solid #e9ecef;
}

.pembayaran-page .border.rounded {
    border: 1px solid #e9ecef !important;
    background: white;
}

/* Badge Styling */
.pembayaran-page .badge {
    font-size: 0.8em;
    padding: 0.5rem 0.8rem;
    border-radius: 8px;
    font-weight: 600;
}

.pembayaran-page .badge.bg-secondary {
    background: linear-gradient(135deg, #6c757d, #495057) !important;
    color: white;
}

.pembayaran-page .badge.bg-warning {
    background: linear-gradient(135deg, #ffc107, #fd7e14) !important;
    color: #212529;
}

/* Text Styling */
.pembayaran-page .text-success {
    color: #28a745 !important;
    font-weight: 700;
}

.pembayaran-page .fw-bold.fs-5 {
    font-size: 1.25em !important;
}

/* Responsive Design */
@media (max-width: 768px) {
    .pembayaran-page .breadcrumb {
        padding: 0.75rem 1rem;
        font-size: 0.9em;
    }
    
    .pembayaran-page .card-header {
        padding: 1rem;
    }
    
    .pembayaran-page .card-body {
        padding: 1rem;
    }
    
    .pembayaran-page .form-check {
        padding: 0.75rem;
    }
    
    .pembayaran-page .alert {
        padding: 1rem;
    }
    
    .pembayaran-page #paymentInstructions .card-body {
        padding: 1rem;
    }
    
    .pembayaran-page .btn {
        padding: 0.75rem 1.5rem;
        font-size: 0.95em;
    }
    
    .pembayaran-page .sticky-top {
        position: static;
        margin-top: 2rem;
    }
}

@media (max-width: 576px) {
    .pembayaran-page .container.py-5 {
        padding: 1rem 0 !important;
    }
    
    .pembayaran-page .row {
        margin: 0;
    }
    
    .pembayaran-page .col-md-8,
    .pembayaran-page .col-md-4 {
        padding: 0.5rem;
    }
    
    .pembayaran-page .form-check-label {
        font-size: 0.9em;
    }
    
    .pembayaran-page .d-grid.gap-2 {
        gap: 0.5rem !important;
    }
}

/* Animation for payment methods */
.pembayaran-page .form-check-input {
    animation: fadeIn 0.5s ease-out;
}

.pembayaran-page #paymentInstructions {
    animation: slideDown 0.5s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Loading animation for submit button */
.pembayaran-page .fa-spinner {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* File input styling */
.pembayaran-page input[type="file"]::file-selector-button {
    background: var(--gradient-primary);
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    margin-right: 1rem;
    transition: all 0.3s ease;
    font-weight: 500;
}

.pembayaran-page input[type="file"]::file-selector-button:hover {
    background: var(--primary-dark);
    transform: translateY(-1px);
}

/* Status info box */
.pembayaran-page .border.rounded .badge {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

/* Form validation styling */
.pembayaran-page .text-danger {
    font-size: 0.875em;
    margin-top: 0.25rem;
    font-weight: 500;
}

.pembayaran-page .form-check-input:invalid {
    border-color: #dc3545;
}

.pembayaran-page .form-check-input:invalid + .form-check-label {
    color: #dc3545;
}
/* ================= FILM LIST PAGE STYLES ================= */
.film-list-page .breadcrumb {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-radius: 10px;
    padding: 1rem 1.5rem;
    margin-bottom: 2rem;
    border: 1px solid #dee2e6;
}

.film-list-page .breadcrumb-item a {
    color: var(--primary);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.film-list-page .breadcrumb-item a:hover {
    color: var(--primary-dark);
    text-decoration: underline;
}

.film-list-page .breadcrumb-item.active {
    color: #6c757d;
    font-weight: 600;
}

/* Section Header */
.film-list-page .section-header {
    position: relative;
    padding-bottom: 2rem;
    margin-bottom: 3rem;
}

.film-list-page .display-4 {
    font-weight: 800;
    background: linear-gradient(135deg, var(--primary-dark), var(--primary));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.film-list-page .lead.text-muted {
    font-size: 1.25rem;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
}

.film-list-page .section-header::after {
    content: '';
    display: block;
    width: 100px;
    height: 6px;
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    margin: 25px auto 0;
    border-radius: 3px;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

/* Film Card Styles */
.film-list-page .film-card {
    border: none;
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    background: white;
    position: relative;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    border: 1px solid rgba(59,130,246,0.1);
}

.film-list-page .film-card:hover {
    transform: translateY(-15px) scale(1.02);
    box-shadow: 0 30px 60px rgba(59, 130, 246, 0.2);
    border-color: rgba(59,130,246,0.3);
}

.film-list-page .shadow-hover {
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

/* Film Poster */
.film-list-page .film-poster {
    height: 320px;
    object-fit: cover;
    transition: all 0.5s ease;
    position: relative;
}

.film-list-page .film-card:hover .film-poster {
    transform: scale(1.15);
    filter: brightness(0.8);
}

/* Card Overlay */
.film-list-page .card-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(30, 64, 175, 0.9) 0%, rgba(59, 130, 246, 0.9) 100%);
    opacity: 0;
    transition: all 0.4s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2;
}

.film-list-page .film-card:hover .card-overlay {
    opacity: 1;
}

.film-list-page .overlay-content {
    text-align: center;
    transform: translateY(20px);
    transition: transform 0.4s ease;
}

.film-list-page .film-card:hover .overlay-content {
    transform: translateY(0);
}

/* Badge Styles */
.film-list-page .status-badge {
    position: absolute;
    top: 15px;
    left: 15px;
    z-index: 3;
    font-size: 0.75em;
    padding: 0.5rem 1rem;
    border-radius: 10px;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    backdrop-filter: blur(10px);
}

.film-list-page .duration-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    z-index: 3;
    background: rgba(0,0,0,0.8);
    color: white;
    font-size: 0.7em;
    padding: 0.4rem 0.8rem;
    border-radius: 8px;
    font-weight: 600;
    backdrop-filter: blur(10px);
}

.film-list-page .badge.bg-success {
    background: linear-gradient(135deg, #28a745, #20c997) !important;
}

.film-list-page .badge.bg-warning {
    background: linear-gradient(135deg, #ffc107, #fd7e14) !important;
    color: #212529 !important;
}

.film-list-page .badge.bg-secondary {
    background: linear-gradient(135deg, #6c757d, #495057) !important;
}

/* Genre Badge */
.film-list-page .badge.bg-outline-primary {
    background: transparent !important;
    border: 2px solid var(--primary) !important;
    color: var(--primary) !important;
    font-size: 0.8em;
    padding: 0.4rem 0.8rem;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.film-list-page .badge.bg-outline-primary:hover {
    background: var(--primary) !important;
    color: white !important;
    transform: scale(1.05);
}

/* Card Body */
.film-list-page .card-body {
    padding: 1.5rem;
    position: relative;
    z-index: 1;
}

.film-list-page .card-title {
    color: var(--primary-dark);
    font-weight: 700;
    margin-bottom: 0.75rem;
    line-height: 1.3;
    font-size: 1.1em;
}

.film-list-page .card-text {
    color: #6c757d;
    line-height: 1.5;
    margin-bottom: 1rem;
    font-size: 0.9em;
}

/* Film Meta */
.film-list-page .film-meta {
    margin-top: 1rem;
}

.film-list-page .film-price {
    text-align: center;
    padding-top: 0.5rem;
    border-top: 1px solid #e9ecef;
}

.film-list-page .text-success {
    color: #28a745 !important;
    font-weight: 700;
    font-size: 1.2em;
    text-shadow: 0 2px 4px rgba(40, 167, 69, 0.2);
}

/* Card Footer */
.film-list-page .card-footer {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-top: 1px solid #e9ecef;
    padding: 1.25rem 1.5rem;
}

.film-list-page .btn {
    border-radius: 12px;
    font-weight: 600;
    padding: 0.75rem 1.5rem;
    transition: all 0.3s ease;
    border: none;
}

.film-list-page .btn-primary {
    background: var(--gradient-primary);
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
}

.film-list-page .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(59, 130, 246, 0.6);
}

.film-list-page .btn-outline-secondary {
    background: transparent;
    border: 2px solid #6c757d;
    color: #6c757d;
}

.film-list-page .btn-outline-secondary:hover {
    background: #6c757d;
    color: white;
    transform: translateY(-2px);
}

.film-list-page .btn-outline-primary {
    background: transparent;
    border: 2px solid var(--primary);
    color: var(--primary);
}

.film-list-page .btn-outline-primary:hover {
    background: var(--primary);
    color: white;
    transform: translateY(-2px);
}

.film-list-page .btn-warning {
    background: linear-gradient(135deg, #ffc107, #fd7e14);
    border: none;
    color: #212529;
    box-shadow: 0 4px 15px rgba(255, 193, 7, 0.4);
}

.film-list-page .btn-warning:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 193, 7, 0.6);
}

.film-list-page .btn-light {
    background: white;
    border: 2px solid white;
    color: var(--primary-dark);
    box-shadow: 0 4px 15px rgba(255, 255, 255, 0.4);
}

.film-list-page .btn-light:hover {
    background: var(--primary);
    border-color: var(--primary);
    color: white;
    transform: translateY(-2px);
}

/* Empty State */
.film-list-page .empty-state {
    padding: 4rem 2rem;
    text-align: center;
}

.film-list-page .fa-film {
    color: #6c757d;
    opacity: 0.6;
    margin-bottom: 1.5rem;
}

.film-list-page .empty-state h4 {
    color: #6c757d;
    margin-bottom: 1rem;
    font-weight: 600;
}

.film-list-page .empty-state p {
    color: #6c757d;
    margin-bottom: 2rem;
    font-size: 1.1em;
    line-height: 1.6;
}

/* Pagination Info */
.film-list-page .d-flex.justify-content-between {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    padding: 1.5rem;
    border-radius: 12px;
    border: 1px solid #dee2e6;
    margin-top: 3rem;
}

.film-list-page .text-muted strong {
    color: var(--primary-dark);
}

/* Responsive Design */
@media (max-width: 1200px) {
    .film-list-page .film-poster {
        height: 280px;
    }
}

@media (max-width: 992px) {
    .film-list-page .display-4 {
        font-size: 2.5rem;
    }
    
    .film-list-page .film-poster {
        height: 250px;
    }
    
    .film-list-page .col-xl-3 {
        margin-bottom: 2rem;
    }
}

@media (max-width: 768px) {
    .film-list-page .breadcrumb {
        padding: 0.75rem 1rem;
        font-size: 0.9em;
    }
    
    .film-list-page .display-4 {
        font-size: 2rem;
    }
    
    .film-list-page .lead.text-muted {
        font-size: 1.1rem;
    }
    
    .film-list-page .film-poster {
        height: 300px;
    }
    
    .film-list-page .card-body {
        padding: 1.25rem;
    }
    
    .film-list-page .card-footer {
        padding: 1rem 1.25rem;
    }
}

@media (max-width: 576px) {
    .film-list-page .container.py-5 {
        padding: 1rem 0 !important;
    }
    
    .film-list-page .section-header {
        margin-bottom: 2rem;
    }
    
    .film-list-page .display-4 {
        font-size: 1.75rem;
    }
    
    .film-list-page .film-poster {
        height: 280px;
    }
    
    .film-list-page .empty-state {
        padding: 3rem 1rem;
    }
}

/* Animation for film cards */
.film-list-page .film-card {
    animation: fadeInUp 0.6s ease-out;
}

.film-list-page .film-card:nth-child(1) { animation-delay: 0.1s; }
.film-list-page .film-card:nth-child(2) { animation-delay: 0.2s; }
.film-list-page .film-card:nth-child(3) { animation-delay: 0.3s; }
.film-list-page .film-card:nth-child(4) { animation-delay: 0.4s; }

/* Hover effects for overlay buttons */
.film-list-page .overlay-content .btn {
    margin: 0.25rem;
    transform: scale(0.9);
    transition: all 0.3s ease;
}

.film-list-page .film-card:hover .overlay-content .btn {
    transform: scale(1);
}

/* Status badge animations */
.film-list-page .badge.bg-warning {
    animation: pulseWarning 2s infinite;
}

@keyframes pulseWarning {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

/* Price highlight effect */
.film-list-page .text-success {
    position: relative;
}

.film-list-page .text-success::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, #28a745, transparent);
    opacity: 0.7;
}
/* ================= LOGIN PAGE STYLES ================= */
.login-page {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
}

.login-page .container {
    padding: 2rem 0;
}

.login-page .card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    overflow: hidden;
    backdrop-filter: blur(10px);
    background: rgba(255,255,255,0.95);
    min-width: 850px;
}

.login-page .card-header {
    background: var(--gradient-primary) !important;
    border-bottom: none;
    padding: 2.5rem 2rem;
    text-align: center;
}

.login-page .card-header h2 {
    font-weight: 800;
    margin: 0;
    color: white;
    font-size: 2.2rem;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

.login-page .card-header p {
    font-size: 1.1em;
    opacity: 0.9;
    margin: 0.75rem 0 0 0;
    color: rgba(255,255,255,0.95);
}

.login-page .card-body {
    padding: 3rem;
}

/* Form Styling */
.login-page .form-label {
    font-weight: 600;
    color: var(--primary-dark);
    margin-bottom: 0.75rem;
    font-size: 1em;
}

.login-page .input-group {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.login-page .input-group:focus-within {
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
    transform: translateY(-2px);
}

.login-page .input-group-text {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border: none;
    border-right: 1px solid #e9ecef;
    color: var(--primary);
    font-size: 1.1em;
    padding: 0.875rem 1rem;
    min-width: 50px;
    justify-content: center;
}

.login-page .form-control {
    border: none;
    padding: 0.875rem 1rem;
    font-size: 1em;
    background: white;
    transition: all 0.3s ease;
}

.login-page .form-control:focus {
    background: #f8f9fa;
    box-shadow: none;
}

.login-page .form-control::placeholder {
    color: #6c757d;
    opacity: 0.7;
}

/* Error Styling */
.login-page .is-invalid {
    border-color: #dc3545 !important;
    background: #fff5f5;
}

.login-page .invalid-feedback {
    font-size: 0.875em;
    font-weight: 500;
    margin-top: 0.5rem;
    padding: 0.5rem 0.75rem;
    background: #f8d7da;
    color: #721c24;
    border-radius: 8px;
    border-left: 4px solid #dc3545;
}

/* Checkbox Styling */
.login-page .form-check {
    margin: 1.5rem 0;
    padding-left: 2.5rem;
}

.login-page .form-check-input {
    width: 1.2em;
    height: 1.2em;
    margin-left: -2.5rem;
    margin-top: 0.2em;
    border: 2px solid #6c757d;
    border-radius: 4px;
    transition: all 0.3s ease;
}

.login-page .form-check-input:checked {
    background-color: var(--primary);
    border-color: var(--primary);
    box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
}

.login-page .form-check-input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
}

.login-page .form-check-label {
    color: #495057;
    font-weight: 500;
    cursor: pointer;
}

/* Button Styling */
.login-page .btn-primary {
    background: var(--gradient-primary);
    border: none;
    border-radius: 12px;
    padding: 1rem 2rem;
    font-weight: 600;
    font-size: 1.1em;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
    margin-top: 1rem;
}

.login-page .btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(59, 130, 246, 0.6);
}

.login-page .btn-primary:active {
    transform: translateY(-1px);
}

/* Register Link */
.login-page .text-center.mt-3 {
    margin-top: 2rem !important;
    padding-top: 1.5rem;
    border-top: 1px solid #e9ecef;
}

.login-page .text-center.mt-3 p {
    color: #6c757d;
    margin-bottom: 0;
}

.login-page .text-primary {
    color: var(--primary) !important;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.login-page .text-primary:hover {
    color: var(--primary-dark) !important;
    text-decoration: underline;
}

/* Demo Accounts Card */
.login-page .card.mt-4 {
    border: 2px solid #e9ecef;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    background: rgba(255,255,255,0.95);
}

.login-page .card.mt-4 .card-body {
    padding: 1.5rem;
}

.login-page .card.mt-4 .card-title {
    color: var(--primary-dark);
    font-weight: 600;
    margin-bottom: 1rem;
    font-size: 1.1em;
}

.login-page .card.mt-4 .text-muted {
    font-size: 0.9em;
    line-height: 1.6;
}

.login-page .card.mt-4 strong {
    color: var(--primary);
}

/* Responsive Design */
@media (max-width: 768px) {
    .login-page .container {
        padding: 1rem;
    }
    
    .login-page .card-body {
        padding: 2rem;
    }
    
    .login-page .card-header {
        padding: 2rem 1.5rem;
    }
    
    .login-page .card-header h2 {
        font-size: 1.8rem;
    }
}

@media (max-width: 576px) {
    .login-page .card-body {
        padding: 1.5rem;
    }
    
    .login-page .card-header {
        padding: 1.5rem 1rem;
    }
    
    .login-page .card-header h2 {
        font-size: 1.6rem;
    }
    
    .login-page .btn-primary {
        padding: 0.875rem 1.5rem;
        font-size: 1em;
    }
    
    .login-page .input-group-text {
        min-width: 45px;
        padding: 0.75rem 0.875rem;
    }
    
    .login-page .form-control {
        padding: 0.75rem 0.875rem;
    }
}

/* Animation for form elements */
.login-page .card {
    animation: slideUp 0.8s ease-out;
}

.login-page .form-control {
    animation: fadeIn 0.6s ease-out;
}

.login-page .btn-primary {
    animation: fadeIn 0.8s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

/* Loading state for button */
.login-page .btn-primary:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none !important;
}

/* Success state animation */
.login-page .form-control.is-valid {
    border-color: #28a745;
    background: #f8fff9;
}

/* Focus states for accessibility */
.login-page .form-control:focus {
    outline: 2px solid var(--primary-light);
    outline-offset: 2px;
}

.login-page .btn-primary:focus {
    outline: 2px solid var(--primary-light);
    outline-offset: 2px;
}

/* Background pattern */
.login-page::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(120, 119, 198, 0.2) 0%, transparent 50%);
    z-index: -1;
}

/* Password visibility toggle (future enhancement) */
.password-toggle {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #6c757d;
    cursor: pointer;
    z-index: 5;
}

.password-toggle:hover {
    color: var(--primary);
}
/* ================= REGISTER PAGE STYLES ================= */
.register-page {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
}

.register-page .container {
    padding: 2rem 0;
}

.register-page .card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    overflow: hidden;
    backdrop-filter: blur(10px);
    background: rgba(255,255,255,0.95);
    min-width: 900px;
}

.register-page .card-header {
    background: linear-gradient(135deg, #198754, #20c997) !important;
    border-bottom: none;
    padding: 2.5rem 2rem;
    text-align: center;
}

.register-page .card-header h2 {
    font-weight: 800;
    margin: 0;
    color: white;
    font-size: 2.2rem;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

.register-page .card-header p {
    font-size: 1.1em;
    opacity: 0.9;
    margin: 0.75rem 0 0 0;
    color: rgba(255,255,255,0.95);
}

.register-page .card-body {
    padding: 3rem;
}

/* Form Styling */
.register-page .form-label {
    font-weight: 600;
    color: var(--primary-dark);
    margin-bottom: 0.75rem;
    font-size: 1em;
}

.register-page .input-group {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.register-page .input-group:focus-within {
    box-shadow: 0 4px 15px rgba(25, 135, 84, 0.3);
    transform: translateY(-2px);
}

.register-page .input-group-text {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border: none;
    border-right: 1px solid #e9ecef;
    color: #198754;
    font-size: 1.1em;
    padding: 0.875rem 1rem;
    min-width: 50px;
    justify-content: center;
}

.register-page .form-control {
    border: none;
    padding: 0.875rem 1rem;
    font-size: 1em;
    background: white;
    transition: all 0.3s ease;
}

.register-page .form-control:focus {
    background: #f8f9fa;
    box-shadow: none;
}

.register-page .form-control::placeholder {
    color: #6c757d;
    opacity: 0.7;
}

/* Textarea specific styling */
.register-page textarea.form-control {
    resize: vertical;
    min-height: 45px;
}

/* Error Styling */
.register-page .is-invalid {
    border-color: #dc3545 !important;
    background: #fff5f5;
}

.register-page .invalid-feedback {
    font-size: 0.875em;
    font-weight: 500;
    margin-top: 0.5rem;
    padding: 0.5rem 0.75rem;
    background: #f8d7da;
    color: #721c24;
    border-radius: 8px;
    border-left: 4px solid #dc3545;
}

/* Checkbox Styling */
.register-page .form-check {
    margin: 1.5rem 0;
    padding-left: 2.5rem;
}

.register-page .form-check-input {
    width: 1.2em;
    height: 1.2em;
    margin-left: -2.5rem;
    margin-top: 0.2em;
    border: 2px solid #6c757d;
    border-radius: 4px;
    transition: all 0.3s ease;
}

.register-page .form-check-input:checked {
    background-color: #198754;
    border-color: #198754;
    box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
}

.register-page .form-check-input:focus {
    border-color: #198754;
    box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
}

.register-page .form-check-label {
    color: #495057;
    font-weight: 500;
    cursor: pointer;
    line-height: 1.4;
}

.register-page .form-check-label a {
    color: #198754;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.3s ease;
}

.register-page .form-check-label a:hover {
    color: #146c43;
    text-decoration: underline;
}

/* Button Styling */
.register-page .btn-success {
    background: linear-gradient(135deg, #198754, #20c997);
    border: none;
    border-radius: 12px;
    padding: 1rem 2rem;
    font-weight: 600;
    font-size: 1.1em;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(25, 135, 84, 0.4);
    margin-top: 1rem;
}

.register-page .btn-success:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(25, 135, 84, 0.6);
}

.register-page .btn-success:active {
    transform: translateY(-1px);
}

/* Register Link */
.register-page .text-center.mt-3 {
    margin-top: 2rem !important;
    padding-top: 1.5rem;
    border-top: 1px solid #e9ecef;
}

.register-page .text-center.mt-3 p {
    color: #6c757d;
    margin-bottom: 0;
}

.register-page .text-success {
    color: #198754 !important;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.register-page .text-success:hover {
    color: #146c43 !important;
    text-decoration: underline;
}

/* Responsive Design */
@media (max-width: 768px) {
    .register-page .container {
        padding: 1rem;
    }
    
    .register-page .card-body {
        padding: 2rem;
    }
    
    .register-page .card-header {
        padding: 2rem 1.5rem;
    }
    
    .register-page .card-header h2 {
        font-size: 1.8rem;
    }
    
    .register-page .row .col-md-6 {
        margin-bottom: 1rem;
    }
}

@media (max-width: 576px) {
    .register-page .card-body {
        padding: 1.5rem;
    }
    
    .register-page .card-header {
        padding: 1.5rem 1rem;
    }
    
    .register-page .card-header h2 {
        font-size: 1.6rem;
    }
    
    .register-page .btn-success {
        padding: 0.875rem 1.5rem;
        font-size: 1em;
    }
    
    .register-page .input-group-text {
        min-width: 45px;
        padding: 0.75rem 0.875rem;
    }
    
    .register-page .form-control {
        padding: 0.75rem 0.875rem;
    }
    
    .register-page .form-check {
        padding-left: 2rem;
    }
    
    .register-page .form-check-input {
        margin-left: -2rem;
    }
}

/* Animation for form elements */
.register-page .card {
    animation: slideUp 0.8s ease-out;
}

.register-page .form-control {
    animation: fadeIn 0.6s ease-out;
}

.register-page .btn-success {
    animation: fadeIn 0.8s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

/* Loading state for button */
.register-page .btn-success:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none !important;
}

/* Success state animation */
.register-page .form-control.is-valid {
    border-color: #198754;
    background: #f8fff9;
}

/* Focus states for accessibility */
.register-page .form-control:focus {
    outline: 2px solid #20c997;
    outline-offset: 2px;
}

.register-page .btn-success:focus {
    outline: 2px solid #20c997;
    outline-offset: 2px;
}

/* Background pattern */
.register-page::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(120, 119, 198, 0.2) 0%, transparent 50%);
    z-index: -1;
}

/* Password strength indicator (future enhancement) */
.password-strength {
    margin-top: 0.5rem;
    font-size: 0.875em;
}

.password-strength.weak { color: #dc3545; }
.password-strength.medium { color: #ffc107; }
.password-strength.strong { color: #198754; }

/* Real-time validation feedback */
.register-page .form-control:valid {
    border-left: 3px solid #198754;
}

.register-page .form-control:invalid:not(:focus):not(:placeholder-shown) {
    border-left: 3px solid #dc3545;
}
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