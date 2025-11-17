<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TIXKOM Admin')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
        }
        .sidebar .nav-item .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 1rem;
        }
        .sidebar .nav-item .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.1);
        }
        .sidebar .nav-item .nav-link.active {
            color: #fff;
            background: rgba(255, 255, 255, 0.2);
        }
        .sidebar .sidebar-brand {
            color: #fff;
            font-size: 1.5rem;
            font-weight: bold;
            padding: 1.5rem 1rem;
            text-align: center;
        }
        #wrapper {
            display: flex;
        }
        #content-wrapper {
            width: 100%;
            overflow-x: hidden;
        }
        .topbar {
            background: #fff;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
    </style>
</head>
<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <!-- Sidebar Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('home') }}">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-film"></i>
                </div>
                <div class="sidebar-brand-text mx-3">TIXKOM</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Items -->
            @if(Auth::user()->role == 'admin')
            <!-- Admin Menu -->
            <li class="nav-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item {{ request()->is('admin/film*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.film.index') }}">
                    <i class="fas fa-fw fa-film"></i>
                    <span>Kelola Film</span>
                </a>
            </li>

            <li class="nav-item {{ request()->is('admin/jadwal*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.jadwal.index') }}">
                    <i class="fas fa-fw fa-calendar-alt"></i>
                    <span>Kelola Jadwal</span>
                </a>
            </li>

            <li class="nav-item {{ request()->is('admin/user*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.user.index') }}">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Kelola Pelanggan</span>
                </a>
            </li>

            <li class="nav-item {{ request()->is('admin/harga*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.harga.index') }}">
                    <i class="fas fa-fw fa-tags"></i>
                    <span>Kelola Harga</span>
                </a>
            </li>

            <li class="nav-item {{ request()->is('admin/kasir*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.kasir.index') }}">
                    <i class="fas fa-fw fa-user-tie"></i>
                    <span>Kelola Kasir</span>
                </a>
            </li>

            <li class="nav-item {{ request()->is('admin/kursi*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.kursi.index') }}">
                    <i class="fas fa-fw fa-chair"></i>
                    <span>Kelola Kursi</span>
                </a>
            </li>
            <li class="nav-item {{ request()->is('admin/promo*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.promo.index') }}">
                    <i class="fas fa-fw fa-chair"></i>
                    <span>Kelola promo</span>
                </a>
            </li>

            @elseif(Auth::user()->role == 'owner')
            <!-- Owner Menu -->
            <li class="nav-item {{ request()->is('owner/dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('owner.dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item {{ request()->is('owner/laporan*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('owner.laporan') }}">
                    <i class="fas fa-fw fa-chart-bar"></i>
                    <span>Laporan Keuangan</span>
                </a>
            </li>

            @elseif(Auth::user()->role == 'kasir')
            <!-- Kasir Menu -->
            <li class="nav-item {{ request()->is('kasir/dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('kasir.dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item {{ request()->is('kasir/tiket/offline*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('kasir.tiket.offline') }}">
                    <i class="fas fa-fw fa-plus-circle"></i>
                    <span>Tiket Offline</span>
                </a>
            </li>

            <li class="nav-item {{ request()->is('kasir/tiket/online*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('kasir.tiket.online') }}">
                    <i class="fas fa-fw fa-desktop"></i>
                    <span>Tiket Online</span>
                </a>
            </li>
            @endif

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user()->nama }}</span>
                                <img class="img-profile rounded-circle" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->nama) }}&background=4e73df&color=ffffff&size=32">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <a class="dropdown-item" href="{{ route('home') }}">
                                    <i class="fas fa-film fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Website
                                </a>
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </li>
                    </ul>
                </nav>

                <!-- Page Content -->
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; TIXKOM {{ date('Y') }}</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar Toggle
        document.getElementById('sidebarToggle').addEventListener('click', function(e) {
            e.preventDefault();
            document.body.classList.toggle('sidebar-toggled');
            document.querySelector('.sidebar').classList.toggle('toggled');
        });

        // Sidebar Toggle for mobile
        document.getElementById('sidebarToggleTop').addEventListener('click', function(e) {
            e.preventDefault();
            document.body.classList.toggle('sidebar-toggled');
            document.querySelector('.sidebar').classList.toggle('toggled');
        });
    </script>
    @stack('scripts')
</body>
</html>