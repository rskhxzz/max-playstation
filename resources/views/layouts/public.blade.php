<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1E3A8A">
    <title>@yield('title', 'Maxibox Playstation')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/tab-max.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --mx-primary: #1E3A8A;
            --mx-dark: #0F172A;
            --mx-primary-hover: #1E40AF;
            --mx-accent: #93C5FD;
            --mx-bg: #F8FAFC;
            --mx-surface: #FFFFFF;
            --mx-text: #0F172A;
            --mx-muted: #64748B;
            --mx-border: #E2E8F0;
            --mx-success: #16A34A;
            --mx-warning: #D97706;
            --mx-danger: #DC2626;

            --bs-body-font-family: 'Inter', system-ui, sans-serif;
            --bs-body-color: var(--mx-text);
            --bs-body-bg: var(--mx-bg);
            --bs-border-color: var(--mx-border);
            --bs-link-color: var(--mx-primary);
            --bs-link-hover-color: var(--mx-primary-hover);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            -webkit-text-size-adjust: 100%;
        }

        body {
            font-family: var(--bs-body-font-family);
            background: var(--mx-bg);
            color: var(--mx-text);
            overflow-x: hidden;
        }

        .text-muted {
            color: var(--mx-muted) !important;
        }

        a:focus-visible,
        button:focus-visible,
        .btn:focus-visible {
            outline: 2px solid var(--mx-accent);
            outline-offset: 2px;
        }

        .navbar-public {
            background: var(--mx-dark);
            padding: 0.75rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.2);
        }

        .navbar-brand-text {
            color: #fff;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .navbar-brand-text span {
            color: var(--mx-accent);
        }

        .navbar-brand-text:hover,
        .navbar-brand-text:hover span {
            color: var(--mx-accent) !important;
        }

        .navbar-public .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            font-weight: 500;
            font-size: 0.92rem;
            transition: color 0.2s;
        }

        .navbar-public .navbar-nav .nav-link:hover,
        .navbar-public .navbar-nav .nav-link.active {
            color: var(--mx-accent) !important;
        }

        .navbar-toggler {
            border-color: rgba(255, 255, 255, 0.3);
        }

        .navbar-toggler-icon {
            filter: invert(1);
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 3px rgba(147, 197, 253, 0.35);
        }

        .btn {
            font-weight: 600;
            border-radius: 8px;
        }

        .btn:not(.btn-sm):not(.btn-lg) {
            min-height: 44px;
        }

        .btn-primary-custom {
            background: var(--mx-primary);
            border: 1px solid var(--mx-primary);
            color: #fff;
            padding: 0.55rem 1.5rem;
            transition: background 0.2s;
        }

        .btn-primary-custom:hover,
        .btn-primary-custom:focus {
            background: var(--mx-primary-hover);
            border-color: var(--mx-primary-hover);
            color: #fff;
        }

        .btn-outline-brand {
            border: 1px solid var(--mx-primary);
            color: var(--mx-primary);
            background: transparent;
            padding: 0.55rem 1.5rem;
            transition: all 0.2s;
        }

        .btn-outline-brand:hover {
            background: var(--mx-primary);
            color: #fff;
        }

        .btn-hero {
            background: #fff;
            border: 1px solid #fff;
            color: var(--mx-primary);
            padding: 0.55rem 1.5rem;
            transition: all 0.2s;
        }

        .btn-hero:hover {
            background: var(--mx-accent);
            border-color: var(--mx-accent);
            color: var(--mx-primary);
        }

        .btn-hero-outline {
            border: 2px solid var(--mx-accent);
            color: var(--mx-accent);
            background: transparent;
            padding: 0.55rem 1.5rem;
            transition: all 0.2s;
        }

        .btn-hero-outline:hover {
            background: var(--mx-accent);
            color: var(--mx-primary);
        }

        .card {
            border: 1px solid var(--mx-border);
            border-radius: 12px;
            box-shadow: 0 1px 6px rgba(15, 23, 42, 0.06);
            background: var(--mx-surface);
        }

        .card-header {
            background: var(--mx-primary);
            color: #fff;
            border-radius: 12px 12px 0 0 !important;
            padding: 0.85rem 1.25rem;
        }

        .card-header h5,
        .card-header h6 {
            margin: 0;
            font-weight: 600;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.35rem;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            border-color: #cbd5e1;
            max-width: 100%;
            min-height: 44px;
        }

        textarea.form-control {
            min-height: auto;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--mx-primary);
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.15);
        }

        .form-check-input:checked {
            background-color: var(--mx-primary);
            border-color: var(--mx-primary);
        }

        .form-check-input:focus {
            border-color: var(--mx-primary);
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.15);
        }

        @media (max-width: 767.98px) {

            .form-control,
            .form-select {
                font-size: 16px;
            }
        }

        .hero-section {
            background: var(--mx-dark);
            color: #fff;
            padding: 80px 0 60px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.06) 0%, rgba(147, 197, 253, 0.12) 100%);
        }

        .hero-section .container {
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-size: 2.8rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .hero-title span {
            color: var(--mx-accent);
        }

        .hero-subtitle {
            font-size: 1.15rem;
            color: rgba(255, 255, 255, 0.8);
            margin: 1rem 0 2rem;
        }

        .hero-ps-icon {
            font-size: 8rem;
            color: var(--mx-accent);
            opacity: 0.85;
        }

        .hero-stat-value {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--mx-accent);
        }

        .hero-stat-label {
            font-size: 0.78rem;
            color: rgba(255, 255, 255, 0.65);
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--mx-primary);
        }

        .section-subtitle {
            color: var(--mx-muted);
            font-size: 1rem;
        }

        .accent-line {
            width: 50px;
            height: 4px;
            background: var(--mx-primary);
            border-radius: 2px;
            margin: 0.75rem 0;
        }

        #paket {
            scroll-margin-top: 80px;
        }

        .package-card {
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
        }

        .package-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
            border-color: var(--mx-primary);
        }

        .package-card .price {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--mx-primary);
        }

        .package-duration {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            background: var(--mx-primary);
            color: #fff;
            font-weight: 600;
            font-size: 0.78rem;
            padding: 0.35em 0.75em;
            border-radius: 6px;
        }

        .package-duration i {
            color: var(--mx-accent);
        }

        .faq-slider-container {
            overflow: hidden;
            position: relative;
        }

        .faq-slider-track {
            display: flex;
            gap: 1.25rem;
            transition: transform 0.4s ease;
        }

        .faq-card {
            min-width: 300px;
            max-width: 320px;
            background: var(--mx-surface);
            border: 1px solid var(--mx-border);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
        }

        .faq-card .faq-q {
            font-weight: 600;
            color: var(--mx-primary);
            margin-bottom: 0.75rem;
        }

        .faq-card .faq-q i {
            color: var(--mx-primary);
        }

        .faq-card .faq-a {
            color: #475569;
            font-size: 0.9rem;
        }

        .slider-btn {
            background: var(--mx-primary);
            border: 2px solid var(--mx-primary);
            color: #fff;
            border-radius: 50%;
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .slider-btn:hover {
            background: var(--mx-primary-hover);
            border-color: var(--mx-primary-hover);
        }

        footer {
            background: var(--mx-dark);
            color: rgba(255, 255, 255, 0.78);
            padding: 2.5rem 0;
        }

        footer a {
            color: var(--mx-accent);
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        footer .footer-brand {
            color: #fff;
            font-weight: 700;
            font-size: 1.1rem;
        }

        footer .footer-icon {
            color: var(--mx-accent);
        }

        footer .footer-copy {
            color: rgba(255, 255, 255, 0.5);
        }

        .alert {
            border-radius: 10px;
        }

        .alert-success {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }

        .alert-danger {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .alert-warning {
            background: #fffbeb;
            border-color: #fde68a;
            color: #92400e;
        }

        .alert-info {
            background: #eff6ff;
            border-color: #bfdbfe;
            color: #1e3a8a;
        }

        .badge {
            font-size: 0.75rem;
            padding: 0.4em 0.75em;
            border-radius: 999px;
            font-weight: 600;
        }

        .badge.bg-success {
            background: #dcfce7 !important;
            color: #166534 !important;
        }

        .badge.bg-warning {
            background: #fef3c7 !important;
            color: #92400e !important;
        }

        .badge.bg-danger {
            background: #fee2e2 !important;
            color: #991b1b !important;
        }

        .badge.bg-info {
            background: #dbeafe !important;
            color: #1e40af !important;
        }

        .badge.bg-primary {
            background: #e0e7ff !important;
            color: #3730a3 !important;
        }

        .badge.bg-secondary {
            background: #e2e8f0 !important;
            color: #334155 !important;
        }

        .badge.bg-dark {
            background: #1e293b !important;
            color: #fff !important;
        }

        .badge.bg-light {
            background: #f1f5f9 !important;
            color: #334155 !important;
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 56px 0 44px;
            }

            .hero-title {
                font-size: 1.8rem;
            }

            .hero-ps-icon {
                font-size: 5rem;
            }

            .section-title {
                font-size: 1.5rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            * {
                transition: none !important;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    @include('components.navbar-public')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>