<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SI-GIZI') }} - @yield('title', 'Dashboard')</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background-color: #f0f2f5; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #1a237e 0%, #283593 50%, #3949ab 100%);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
        }
        .sidebar .brand {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar .brand h4 {
            color: #fff;
            font-weight: 700;
            margin: 0;
        }
        .sidebar .brand small {
            color: rgba(255,255,255,0.6);
            font-size: 0.75rem;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 9px 20px;
            font-size: 0.88rem;
            border-radius: 8px;
            margin: 1px 10px;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,0.15);
        }
        .sidebar .nav-link i {
            width: 24px;
            margin-right: 10px;
            font-size: 1.1rem;
        }
        .sidebar .nav-section {
            color: rgba(255,255,255,0.4);
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 10px 20px 4px;
        }

        /* Main content */
        .main-content {
            margin-left: 260px;
            padding: 0;
            min-height: 100vh;
        }

        /* Top navbar */
        .top-navbar {
            background: #fff;
            padding: 12px 30px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        /* Content area */
        .content-area {
            padding: 25px 30px;
        }

        /* Card styles */
        .stat-card {
            border: none;
            border-radius: 12px;
            padding: 20px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        }
        .stat-card .icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }
        .stat-card .number {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a237e;
        }
        .stat-card .label {
            font-size: 0.8rem;
            color: #666;
        }

        /* Chart card */
        .chart-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .chart-card h6 {
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
        }

        /* Table */
        .table-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .table thead th {
            background: #f8f9fa;
            border: none;
            font-weight: 600;
            font-size: 0.85rem;
            color: #555;
        }
        .table td {
            font-size: 0.9rem;
            vertical-align: middle;
        }

        /* Badge status */
        .badge-gizi-baik { background: #e8f5e9; color: #2e7d32; }
        .badge-gizi-kurang { background: #fff3e0; color: #e65100; }
        .badge-gizi-buruk { background: #ffebee; color: #c62828; }
        .badge-gizi-lebih { background: #e3f2fd; color: #1565c0; }

        /* Alert modern */
        .alert-modern {
            border: none;
            border-radius: 10px;
            padding: 15px 20px;
        }

        /* Mobile toggle */
        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.4rem;
            color: #333;
            cursor: pointer;
        }
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 99;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .sidebar-toggle {
                display: inline-block;
            }
            .sidebar-overlay.show {
                display: block;
            }
            .main-content { margin-left: 0; }
            .content-area { padding: 15px; }

            /* Table → Card on mobile */
            .table-mobile-cards thead { display: none; }
            .table-mobile-cards tbody tr {
                display: block;
                background: #fff;
                border: 1px solid #e8e8e8;
                border-radius: 12px;
                padding: 14px 16px;
                margin-bottom: 12px;
                box-shadow: 0 2px 8px rgba(0,0,0,.05);
            }
            .table-mobile-cards tbody tr:hover {
                box-shadow: 0 4px 14px rgba(0,0,0,.1);
            }
            .table-mobile-cards td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 5px 0 !important;
                border: none !important;
                font-size: .88rem;
            }
            .table-mobile-cards td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #1a237e;
                font-size: .8rem;
                margin-right: 12px;
                flex-shrink: 0;
            }
            .table-mobile-cards td:last-child {
                border-bottom: none !important;
                padding-bottom: 0 !important;
            }
            .table-mobile-cards td:first-child {
                padding-top: 0 !important;
            }
            .table-responsive:has(.table-mobile-cards) {
                overflow: visible !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="brand">
            <h4><i class="bi bi-heart-pulse"></i> SI-GIZI</h4>
            <small>Monitoring Gizi Siswa</small>
        </div>
        <nav class="mt-3" style="flex:1;overflow-y:auto;">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <div class="nav-section">Data Master</div>
                <a href="{{ route('admin.kelas.index') }}" class="nav-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">
                    <i class="bi bi-building"></i> Data Kelas
                </a>
                <a href="{{ route('admin.siswa.index') }}" class="nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Data Siswa
                </a>
                <div class="nav-section">Monitoring</div>
                <a href="{{ route('admin.pengukuran.index') }}" class="nav-link {{ request()->routeIs('admin.pengukuran.*') ? 'active' : '' }}">
                    <i class="bi bi-rulers"></i> Pengukuran Fisik
                </a>
                <a href="{{ route('admin.presensi.index') }}" class="nav-link {{ request()->routeIs('admin.presensi.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i> Presensi Makan
                </a>
                <div class="nav-section">Laporan</div>
                <a href="{{ route('admin.laporan.index') }}" class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i> Laporan
                </a>
                <div class="nav-section">Pengaturan</div>
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i> Manajemen User
                </a>
            @elseif(auth()->user()->isGuru())
                <a href="{{ route('guru.dashboard') }}" class="nav-link {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <div class="nav-section">Input Data</div>
                <a href="{{ route('guru.pengukuran.index') }}" class="nav-link {{ request()->routeIs('guru.pengukuran.*') ? 'active' : '' }}">
                    <i class="bi bi-rulers"></i> Pengukuran Fisik
                </a>
                <a href="{{ route('guru.presensi.index') }}" class="nav-link {{ request()->routeIs('guru.presensi.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-check"></i> Presensi Makan
                </a>
                <div class="nav-section">Laporan</div>
                <a href="{{ route('guru.laporan.index') }}" class="nav-link {{ request()->routeIs('guru.laporan.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i> Laporan
                </a>
            @elseif(auth()->user()->isOrtu())
                <a href="{{ route('ortu.dashboard') }}" class="nav-link {{ request()->routeIs('ortu.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            @endif
        </nav>
        <div style="padding:15px 10px;border-top:1px solid rgba(255,255,255,0.1);">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start" style="color:rgba(255,255,255,0.6);">
                    <i class="bi bi-box-arrow-left"></i> Keluar
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Sidebar Overlay (mobile) -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="d-flex align-items-center gap-2">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0 fw-bold">@yield('title', 'Dashboard')</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-primary rounded-pill">{{ ucfirst(auth()->user()->role) }}</span>
                <span class="text-muted">{{ auth()->user()->name }}</span>
            </div>
        </div>

        <!-- Content -->
        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-modern alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-modern alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-modern alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Mobile sidebar toggle
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggleBtn = document.getElementById('sidebarToggle');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    }
    </script>
    @stack('scripts')
</body>
</html>
