<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Aset Muhammadiyah') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --muh-green: #016236;
            --muh-green-light: #028348;
            --text-dark: #1a1d1f;
            --text-gray: #6f767e;
            --bg-body: #f4f4f4; /* Subtle gray like in the image to make white cards pop */
            --bg-white: #ffffff;
            --border-color: #efefef;
            --sidebar-width: 260px;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-dark);
            overflow: hidden; /* We will scroll the content area instead */
        }

        /* Layout */
        #app-layout {
            display: flex;
            height: 100vh;
            width: 100vw;
        }

        /* Sidebar Styling */
        #sidebar {
            width: var(--sidebar-width);
            min-width: var(--sidebar-width);
            background-color: var(--bg-white);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .sidebar-brand {
            height: 80px;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--text-dark);
            text-decoration: none;
        }
        .sidebar-brand i {
            color: var(--muh-green);
            font-size: 1.5rem;
        }
        .sidebar-brand:hover {
            color: var(--text-dark);
        }

        .sidebar-menu {
            padding: 1rem;
            flex-grow: 1;
            overflow-y: auto;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: var(--text-gray);
            text-decoration: none;
            font-weight: 500;
            border-radius: 10px;
            margin-bottom: 0.25rem;
            transition: all 0.2s ease;
            font-size: 0.95rem;
        }
        .menu-item i {
            width: 24px;
            font-size: 1.1rem;
            margin-right: 0.75rem;
            text-align: center;
        }
        
        .menu-item:hover {
            background-color: #f8f9fa;
            color: var(--text-dark);
        }

        .menu-item.active {
            background-color: var(--muh-green);
            color: var(--bg-white);
        }

        .menu-section-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #999;
            font-weight: 600;
            margin: 1.5rem 0 0.5rem 1rem;
        }

        /* Main Content Area */
        #main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Topbar */
        .topbar {
            height: 80px;
            min-height: 80px;
            background-color: var(--bg-white);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
        }

        .menu-toggle {
            cursor: pointer;
            font-size: 1.25rem;
            color: var(--text-gray);
            background: none;
            border: none;
            padding: 0;
            display: none; /* Hidden on desktop */
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            text-decoration: none;
            color: var(--text-dark);
        }
        .user-avatar {
            width: 38px;
            height: 38px;
            background-color: #e9ecef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-gray);
            font-weight: 600;
        }
        .user-info {
            display: flex;
            flex-direction: column;
        }
        .user-name {
            font-weight: 600;
            font-size: 0.9rem;
            line-height: 1.2;
        }
        .user-role {
            font-size: 0.75rem;
            color: var(--text-gray);
        }

        /* Page Content Scrollable Area */
        .page-content {
            flex-grow: 1;
            overflow-y: auto;
            padding: 2rem;
        }

        /* Custom UI Elements overrides based on the design */
        .card {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02) !important;
            background-color: var(--bg-white);
        }
        .card-header {
            background-color: var(--bg-white);
            border-bottom: 1px solid var(--border-color);
            border-top-left-radius: 12px !important;
            border-top-right-radius: 12px !important;
            padding: 1.25rem 1.5rem;
        }
        .card-header h5 {
            color: var(--text-dark);
            font-weight: 600;
            margin: 0;
            font-size: 1.1rem;
        }
        
        .btn-primary {
            background-color: var(--muh-green);
            border-color: var(--muh-green);
            border-radius: 8px;
            font-weight: 500;
            padding: 0.5rem 1.25rem;
        }
        .btn-primary:hover {
            background-color: var(--muh-green-light);
            border-color: var(--muh-green-light);
        }

        .table thead th {
            background-color: transparent;
            color: var(--text-gray);
            border-bottom: 1px solid var(--border-color);
            font-weight: 500;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 1rem;
        }
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-dark);
            font-size: 0.95rem;
        }
        .table-striped>tbody>tr:nth-of-type(odd)>* {
            background-color: #fafafa;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid var(--border-color);
            padding: 0.6rem 1rem;
            box-shadow: none;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--muh-green);
            box-shadow: 0 0 0 0.15rem rgba(1, 98, 54, 0.1);
        }
        .form-label {
            font-weight: 500;
            font-size: 0.9rem;
            color: var(--text-dark);
        }

        /* Mobile Responsive */
        @media (max-width: 991px) {
            #sidebar {
                position: fixed;
                left: calc(var(--sidebar-width) * -1);
                height: 100vh;
            }
            #sidebar.show {
                left: 0;
            }
            .menu-toggle {
                display: block;
            }
            .page-content {
                padding: 1rem;
            }
        }
        
        /* Dropdown fix for topbar */
        .dropdown-menu {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            margin-top: 10px;
        }
        .dropdown-item {
            padding: 0.6rem 1.5rem;
            font-weight: 500;
            font-size: 0.9rem;
        }
        .dropdown-item:hover {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div id="app-layout">
        <!-- Sidebar -->
        @auth
        <div id="sidebar">
            <a href="{{ url('/') }}" class="sidebar-brand">
                <i class="fas fa-mosque me-2"></i>
                AsetMuh.
            </a>
            <div class="sidebar-menu">
                <div class="menu-section-title">Menu Utama</div>
                
                <a href="{{ route('home') }}" class="menu-item {{ request()->routeIs('home') ? 'active' : '' }}">
                    <i class="fas fa-border-all"></i> Dashboard
                </a>
                
                @if(auth()->user()->role == 'admin_pusat')
                <a href="{{ route('pcms.index') }}" class="menu-item {{ request()->routeIs('pcms.*') ? 'active' : '' }}">
                    <i class="fas fa-users-rectangle"></i> Data PCM
                </a>
                @endif
                
                @if(in_array(auth()->user()->role, ['admin_pusat', 'admin_pcm']))
                <a href="{{ route('aums.index') }}" class="menu-item {{ request()->routeIs('aums.*') ? 'active' : '' }}">
                    <i class="fas fa-school"></i> Data AUM
                </a>
                @endif
                
                @if(auth()->user()->role == 'admin_pusat')
                <a href="{{ route('status_tanahs.index') }}" class="menu-item {{ request()->routeIs('status_tanahs.*') ? 'active' : '' }}">
                    <i class="fas fa-tags"></i> Status Tanah
                </a>
                
                <a href="{{ route('jenis_tanahs.index') }}" class="menu-item {{ request()->routeIs('jenis_tanahs.*') ? 'active' : '' }}">
                    <i class="fas fa-layer-group"></i> Jenis Tanah
                </a>
                @endif
                
                <a href="{{ route('tanahs.index') }}" class="menu-item {{ request()->routeIs('tanahs.*') ? 'active' : '' }}">
                    <i class="fas fa-map"></i> Data Tanah
                </a>
                
                <a href="{{ route('gedungs.index') }}" class="menu-item {{ request()->routeIs('gedungs.*') ? 'active' : '' }}">
                    <i class="fas fa-building"></i> Data Gedung
                </a>

                <div class="menu-section-title mt-4">Laporan</div>
                <a href="{{ route('laporan.index') }}" class="menu-item {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i> Laporan Aset
                </a>

                <div class="menu-section-title mt-4">Pengaturan</div>
                @if(auth()->user()->role == 'admin_pusat')
                <a href="{{ route('users.index') }}" class="menu-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="fas fa-users-cog"></i> Kelola Pengguna
                </a>
                @endif
                <a href="{{ route('settings.index') }}" class="menu-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <i class="fas fa-cog"></i> Settings
                </a>
            </div>
        </div>
        @endauth

        <!-- Main Content -->
        <div id="main-content">
            <!-- Topbar -->
            <div class="topbar">
                <div class="d-flex align-items-center">
                    @auth
                    <button class="menu-toggle" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    @endauth
                    
                    @guest
                    <a href="{{ url('/') }}" class="text-dark text-decoration-none fw-bold fs-4">
                        <i class="fas fa-mosque text-success me-2"></i> Aset Muhammadiyah
                    </a>
                    @endguest
                    
                    <!-- Optional: Breadcrumb or Title can go here -->
                </div>
                
                <div class="d-flex align-items-center">
                    @guest
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="btn btn-outline-dark me-2 border-0 fw-bold">Login</a>
                        @endif
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary fw-bold">Register</a>
                        @endif
                    @else
                        <!-- Notifications icon (optional mockup) -->
                        <div class="me-4 text-secondary" style="cursor: pointer;">
                            <i class="fas fa-bell fs-5"></i>
                        </div>
                        
                        <!-- User Profile Dropdown -->
                        <div class="dropdown">
                            <div class="user-profile" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="user-info text-end d-none d-sm-block">
                                    <span class="user-name">{{ Auth::user()->name }}</span>
                                    <span class="user-role">
                                        @if(Auth::user()->role == 'admin_pusat') Admin Pusat
                                        @elseif(Auth::user()->role == 'admin_pcm') Admin PCM
                                        @elseif(Auth::user()->role == 'aum') Amal Usaha
                                        @elseif(Auth::user()->role == 'pdm') PDM
                                        @else {{ Auth::user()->role }} @endif
                                    </span>
                                </div>
                                <div class="user-avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                                <i class="fas fa-chevron-down ms-1" style="font-size: 0.7rem; color: #999;"></i>
                            </div>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="#">
                                        <i class="fas fa-user-circle me-2"></i> My Profile
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </a>
                                </li>
                            </ul>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    @endauth
                </div>
            </div>

            <!-- Page Content Scrollable -->
            <div class="page-content">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Sidebar Toggle Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var toggleBtn = document.getElementById("sidebarToggle");
            var sidebar = document.getElementById("sidebar");
            
            if(toggleBtn && sidebar) {
                toggleBtn.addEventListener("click", function() {
                    sidebar.classList.toggle("show");
                });
            }
        });
    </script>
</body>
</html>
