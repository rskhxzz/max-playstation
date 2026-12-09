<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#172554">
    <title>@yield('title', 'Admin') — Maxibox Playstation</title>
    <link rel="icon" type="image/png" href="{{ asset('images/tab-max.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/maxibox-ui.css') }}?v={{ @filemtime(public_path('css/maxibox-ui.css')) }}">
    @stack('styles')
</head>

<body class="mx-admin">
    @include('components.sidebar-admin')
    <div class="mx-backdrop" id="mxBackdrop"></div>

    <div class="main-content">
        <header class="topbar">
            <div class="d-flex align-items-center gap-1" style="min-width:0;">
                <button type="button" class="mx-icon-btn d-lg-none" data-mx-nav-toggle aria-label="Buka menu">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="text-muted small d-none d-md-inline">{{ Auth::guard('admin')->user()?->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="from" value="admin">
                    <button type="submit" class="btn btn-sm btn-outline-danger" data-loading-text="Keluar...">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="d-none d-sm-inline">Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="page-content">
            @include('components.alert')
            @yield('content')
        </main>
    </div>

    @php
    $mxIncome = request('section') === 'driver-income';
    @endphp
    <nav class="mx-bottomnav" aria-label="Navigasi utama">
        <a href="{{ route('admin.dashboard') }}"
            class="{{ request()->routeIs('admin.dashboard') && !$mxIncome ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i><span>Beranda</span>
        </a>
        <a href="{{ route('admin.bookings.index') }}"
            class="{{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
            <i class="bi bi-bag-check"></i><span>Pesanan</span>
        </a>
        <a href="{{ route('admin.dashboard', ['section' => 'driver-income']) }}"
            class="{{ request()->routeIs('admin.dashboard') && $mxIncome ? 'active' : '' }}">
            <i class="bi bi-wallet2"></i><span>Pendapatan</span>
        </a>
        <button type="button" data-mx-nav-toggle aria-label="Menu lengkap">
            <i class="bi bi-three-dots"></i><span>Menu</span>
        </button>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/maxibox-ui.js') }}?v={{ @filemtime(public_path('js/maxibox-ui.js')) }}"></script>
    @stack('scripts')
</body>

</html>