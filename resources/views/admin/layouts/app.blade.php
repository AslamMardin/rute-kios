<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Pasar Tradisional Mambi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .sidebar {
            width: 240px; min-height: 100vh;
            background: #1a3c5e; position: fixed; top: 0; left: 0;
        }
        .sidebar .brand {
            padding: 1.2rem 1.5rem; background: #122a45;
            color: #fff; font-weight: 700; font-size: 1rem;
            border-bottom: 1px solid #0d1f33;
        }
        .sidebar .nav-link {
            color: #b0c4d8; padding: .65rem 1.5rem;
            border-radius: 0; transition: all .2s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff; background: #2563a8;
        }
        .sidebar .nav-link i { width: 22px; }
        .main-content { margin-left: 240px; min-height: 100vh; }
        .topbar {
            background: #fff; padding: .85rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex; justify-content: space-between; align-items: center;
        }
        .card { border: none; box-shadow: 0 1px 6px rgba(0,0,0,.07); border-radius: 10px; }
        .stat-card { border-left: 4px solid; }
        .table th { background: #f8fafc; font-size: .85rem; text-transform: uppercase; letter-spacing: .03em; }
        .img-thumb { width: 55px; height: 55px; object-fit: cover; border-radius: 8px; }
        .badge-kategori { font-size: .75rem; }
    </style>
    @stack('styles')
</head>
<body>

{{-- Sidebar --}}
<nav class="sidebar d-flex flex-column">
    <div class="brand">
        <i class="fas fa-store-alt me-2"></i>Pasar Mambi
    </div>
    <ul class="nav flex-column mt-2">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               href="{{ route('admin.dashboard') }}">
                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.pasar.*') ? 'active' : '' }}"
               href="{{ route('admin.pasar.index') }}">
                <i class="fas fa-map-marker-alt me-2"></i>Pasar
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.kios.*') ? 'active' : '' }}"
               href="{{ route('admin.kios.index') }}">
                <i class="fas fa-th-large me-2"></i>Kios
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.pedagang.*') ? 'active' : '' }}"
               href="{{ route('admin.pedagang.index') }}">
                <i class="fas fa-user-tie me-2"></i>Pedagang
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.barang.*') ? 'active' : '' }}"
               href="{{ route('admin.barang.index') }}">
                <i class="fas fa-box-open me-2"></i>Barang
            </a>
        </li>
    </ul>
    <div class="mt-auto p-3">
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-light w-100">
                <i class="fas fa-sign-out-alt me-1"></i>Logout
            </button>
        </form>
    </div>
</nav>

{{-- Main --}}
<div class="main-content">
    <div class="topbar">
        <span class="fw-semibold text-secondary">@yield('page-title', 'Dashboard')</span>
        <span class="text-muted small">
            <i class="fas fa-user-circle me-1"></i>{{ Auth::user()->name }}
        </span>
    </div>
    <div class="p-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
