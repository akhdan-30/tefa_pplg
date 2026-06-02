<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab TEFA PPLG - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
            min-height: 100vh;
            width: 250px;
            min-width: 250px;
            background: linear-gradient(180deg, #1a1f36 0%, #2d3561 100%);
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
        }
        .sidebar .brand {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 10px 20px;
            border-radius: 8px;
            margin: 2px 10px;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: #fff;
        }
        .sidebar .nav-link i { margin-right: 8px; width: 20px; }
        .sidebar .nav-section {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.3);
            padding: 12px 20px 4px;
        }
        .main-wrapper {
            margin-left: 250px;
            min-height: 100vh;
        }
        .topbar {
            background: #fff;
            padding: 12px 24px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 99;
        }
        .main-content {
            padding: 24px;
        }
        .content-body {
            max-width: 860px;
            margin: 0 auto;
        }
        .editor-panel {
            max-width: 700px;
            margin: 0 auto;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }
        @media (max-width: 992px) {
            .main-wrapper {
                margin-left: 0;
            }
            .sidebar {
                position: relative;
                width: 100%;
                min-width: auto;
            }
        }
        .card-header {
            border-radius: 12px 12px 0 0 !important;
            font-weight: 600;
        }
        .stat-card {
            border-radius: 12px;
            padding: 20px;
            color: #fff;
            border: none;
        }
        .table thead th {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
            background: #f8f9fa;
            border-bottom: 2px solid #e9ecef;
        }
        .btn { border-radius: 8px; }
        .badge { font-size: 12px; padding: 5px 10px; border-radius: 6px; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column">
        <div class="brand">
            <h6 class="text-white fw-bold mb-0">
                <i class="bi bi-pc-display me-2"></i>Lab TEFA PPLG
            </h6>
            <small class="text-white-50">Sistem Peminjaman</small>
        </div>

        <nav class="nav flex-column mt-3 flex-grow-1">
            <p class="nav-section">Menu</p>
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <p class="nav-section mt-2">Data Master</p>
            <a href="{{ route('pengguna.index') }}"
               class="nav-link {{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Pengguna
            </a>
            <a href="{{ route('peralatan.index') }}"
               class="nav-link {{ request()->routeIs('peralatan.*') ? 'active' : '' }}">
                <i class="bi bi-tools"></i> Peralatan
            </a>

            <p class="nav-section mt-2">Transaksi</p>
            <a href="{{ route('peminjaman.index') }}"
               class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check"></i> Peminjaman
            </a>
        </nav>

        <div class="p-3 border-top border-secondary">
            <div class="text-white-50 small mb-2">
                <i class="bi bi-person-circle me-1"></i>
                {{ auth()->user()->name }}
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100">
                    <i class="bi bi-box-arrow-left me-1"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <div class="topbar">
            <h6 class="mb-0 fw-semibold text-dark">@yield('title')</h6>
            <span class="badge bg-primary">Admin</span>
        </div>

        <div class="main-content">
            <div class="content-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>