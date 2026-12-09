<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1E3A8A">
    <title>Login — Maxibox Playstation</title>
    <link rel="icon" type="image/png" href="{{ asset('images/tab-max.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --mx-primary: #1E3A8A;
            --mx-primary-hover: #1E40AF;
            --mx-accent: #93C5FD;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--mx-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .login-card {
            background: #fff;
            border-radius: 16px;
            width: 100%;
            max-width: 400px;
            padding: 2.5rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.35);
        }

        .login-brand {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-brand .brand-icon {
            font-size: 2.5rem;
            color: var(--mx-primary);
        }

        .login-brand h1 {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--mx-primary);
            margin-top: 0.5rem;
        }

        .form-control {
            border-radius: 8px;
            padding: 0.65rem 1rem;
            border-color: #cbd5e1;
            min-height: 46px;
        }

        .form-control:focus {
            border-color: var(--mx-primary);
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.15);
        }

        .btn-login {
            background: var(--mx-primary);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            padding: 0.7rem;
            width: 100%;
            color: #fff;
            font-size: 1rem;
            min-height: 48px;
        }

        .btn-login:hover {
            background: var(--mx-primary-hover);
            color: #fff;
        }

        .input-group-text {
            border-radius: 0 8px 8px 0;
            background: #f8fafc;
            border-color: #cbd5e1;
            cursor: pointer;
        }

        .alert-danger {
            border-radius: 8px;
            font-size: 0.87rem;
        }

        @media (max-width: 575.98px) {
            .login-card {
                padding: 1.75rem 1.25rem;
            }

            .form-control {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="login-brand">
            <div class="brand-icon"><i class="bi bi-controller"></i></div>
            <h1>Maxibox Playstation</h1>
            <p class="text-muted small mb-0">Masuk ke Panel Admin / Driver</p>
        </div>

        @include('components.alert')

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-medium" for="username">Username atau Email</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    class="form-control @error('username') is-invalid @enderror"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username atau email"
                    autocomplete="username"
                    required
                    autofocus>
                @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-medium" for="password">Password</label>
                <div class="input-group">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required>
                    <span class="input-group-text" id="togglePwd" role="button" aria-label="Tampilkan password">
                        <i class="bi bi-eye" id="pwdIcon"></i>
                    </span>
                    @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route('home') }}" class="text-muted small" style="text-decoration:none;">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('togglePwd')?.addEventListener('click', function() {
            const pwd = document.getElementById('password');
            const icon = document.getElementById('pwdIcon');

            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                pwd.type = 'password';
                icon.className = 'bi bi-eye';
            }
        });
    </script>
</body>

</html>