<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#172554">
    <title>@yield('title', 'Driver') — Maxibox Playstation</title>
    <link rel="icon" type="image/png" href="{{ asset('images/tab-max.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/maxibox-ui.css') }}?v={{ @filemtime(public_path('css/maxibox-ui.css')) }}">
    @stack('styles')
</head>

<body class="mx-driver">
    @php
    $mxHome = route('driver.dashboard');
    $mxOnDash = request()->routeIs('driver.dashboard');
    @endphp

    <header class="mx-driver-top">
        <a class="mx-driver-brand" href="{{ $mxHome }}">
            <img src="{{ asset('images/tab-max.png') }}" alt="" onerror="this.remove()">
            <div class="text-truncate">Maxibox <span>Playstation</span></div>
            <small class="badge d-none d-sm-inline">Driver</small>
        </a>

        <nav class="mx-driver-nav-desktop" aria-label="Navigasi driver">
            <a href="{{ $mxHome }}#pesanan-saya" data-mx-section="pesanan-saya">Pesanan Saya</a>
            <a href="{{ $mxHome }}#tersedia" data-mx-section="tersedia">Siap Diantar</a>
            <a href="{{ $mxHome }}#pendapatan" data-mx-section="pendapatan">Pendapatan</a>
            <a href="{{ $mxHome }}#riwayat" data-mx-section="riwayat">Riwayat</a>
        </nav>

        <div class="d-flex align-items-center gap-2">
            <span class="small d-none d-md-inline text-white-50">{{ Auth::guard('driver')->user()?->name }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <input type="hidden" name="from" value="driver">
                <button type="submit" class="btn btn-sm btn-on-dark" data-loading-text="Keluar...">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="d-none d-sm-inline">Keluar</span>
                </button>
            </form>
        </div>
    </header>

    <main class="mx-container">
        @include('components.alert')
        @yield('content')
    </main>

    <nav class="mx-bottomnav" aria-label="Navigasi driver">
        <a href="{{ $mxHome }}" data-mx-section="beranda" class="{{ $mxOnDash ? 'active' : '' }}">
            <i class="bi bi-house"></i><span>Beranda</span>
        </a>
        <a href="{{ $mxHome }}#pesanan-saya" data-mx-section="pesanan-saya">
            <i class="bi bi-clipboard-check"></i><span>Pesanan</span>
        </a>
        <a href="{{ $mxHome }}#tersedia" data-mx-section="tersedia">
            <i class="bi bi-truck"></i><span>Tersedia</span>
        </a>
        <a href="{{ $mxHome }}#pendapatan" data-mx-section="pendapatan">
            <i class="bi bi-wallet2"></i><span>Income</span>
        </a>
        <a href="{{ $mxHome }}#riwayat" data-mx-section="riwayat">
            <i class="bi bi-clock-history"></i><span>Riwayat</span>
        </a>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/maxibox-ui.js') }}?v={{ @filemtime(public_path('js/maxibox-ui.js')) }}"></script>

    @if($mxOnDash)
    <script>
        (function() {
            var links = Array.prototype.slice.call(document.querySelectorAll('[data-mx-section]'));
            var sections = ['pesanan-saya', 'tersedia', 'pendapatan', 'riwayat'];
            var offset = 96;
            var lockUntil = 0;
            var ticking = false;

            function setActive(key) {
                links.forEach(function(a) {
                    a.classList.toggle('active', a.dataset.mxSection === key);
                });
            }

            function currentSection() {
                var scrollable = document.documentElement.scrollHeight > window.innerHeight + 8;
                var atBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4;

                if (scrollable && atBottom) {
                    for (var i = sections.length - 1; i >= 0; i--) {
                        if (document.getElementById(sections[i])) return sections[i];
                    }
                }

                var key = 'beranda';
                sections.forEach(function(id) {
                    var el = document.getElementById(id);
                    if (el && el.getBoundingClientRect().top <= offset) key = id;
                });
                return key;
            }

            function update() {
                ticking = false;
                if (Date.now() < lockUntil) return;
                setActive(currentSection());
            }

            window.addEventListener('scroll', function() {
                if (!ticking) {
                    ticking = true;
                    window.requestAnimationFrame(update);
                }
            }, {
                passive: true
            });

            window.addEventListener('resize', update);

            links.forEach(function(a) {
                a.addEventListener('click', function(e) {
                    var key = a.dataset.mxSection;

                    if (key === 'beranda') {
                        e.preventDefault();
                        window.scrollTo({
                            top: 0,
                            behavior: 'smooth'
                        });
                    }

                    setActive(key);
                    lockUntil = Date.now() + 1000;
                    setTimeout(update, 1050);
                });
            });

            update();
            window.addEventListener('load', update);
        })();
    </script>
    @endif

    @stack('scripts')
</body>

</html>