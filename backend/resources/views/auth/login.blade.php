<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — TVS Sparepart System</title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #0c1738;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
        }

        .login-wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        .hero-panel {
            position: relative;
            flex: 1 1 60%;
            background-color: #080c17;
            background-image: url("{{ asset('images/login-bg.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            align-items: center;
            padding: 3rem 3.5rem;
            overflow: hidden;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 560px;
        }

        .hero-logo {
            display: block;
            height: 38px;
            width: auto;
            object-fit: contain;
            margin-bottom: 1.15rem;
            filter: drop-shadow(0 2px 10px rgba(0, 0, 0, 0.55));
        }

        .hero-title {
            font-size: clamp(2rem, 3.2vw, 3.1rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: 0.01em;
            color: #ffffff;
            text-transform: uppercase;
            margin-bottom: 0.85rem;
            text-shadow: 0 2px 14px rgba(0, 0, 0, 0.65);
        }

        .hero-title .accent {
            color: #e02424;
        }

        .hero-subtitle {
            max-width: 470px;
            font-size: 0.95rem;
            line-height: 1.55;
            color: #cbd5e1;
            text-shadow: 0 1px 10px rgba(0, 0, 0, 0.7);
        }

        .form-panel {
            flex: 0 0 40%;
            min-width: 380px;
            background-color: #0c1738;
            border-left: 1px solid rgba(59, 130, 246, 0.22);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 2rem;
        }

        .form-container {
            width: 100%;
            max-width: 360px;
        }

        .mobile-logo {
            display: none;
            height: 34px;
            width: auto;
            margin-bottom: 1.5rem;
        }

        .form-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.02em;
            margin-bottom: 0.4rem;
        }

        .form-subtitle {
            font-size: 0.85rem;
            color: #7c8ba1;
            margin-bottom: 2rem;
        }

        .alert-success {
            background-color: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(16, 185, 129, 0.45);
            color: #6ee7b7;
            border-radius: 6px;
            padding: 0.75rem 0.9rem;
            font-size: 0.82rem;
            line-height: 1.45;
            margin-bottom: 1.25rem;
        }

        .alert-error {
            background-color: rgba(224, 36, 36, 0.14);
            border: 1px solid rgba(224, 36, 36, 0.45);
            color: #fca5a5;
            border-radius: 6px;
            padding: 0.75rem 0.9rem;
            font-size: 0.82rem;
            line-height: 1.45;
            margin-bottom: 1.25rem;
        }

        .form-group {
            margin-bottom: 1.15rem;
        }

        .form-label {
            display: block;
            font-size: 0.76rem;
            font-weight: 500;
            color: #cbd5e1;
            margin-bottom: 0.45rem;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 0.85rem;
            width: 16px;
            height: 16px;
            color: #94a3b8;
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            height: 44px;
            padding: 0 0.9rem 0 2.5rem;
            background-color: #ffffff;
            color: #0f172a;
            border: 1.5px solid transparent;
            border-radius: 6px;
            font-size: 0.88rem;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-input::placeholder {
            color: #94a3b8;
        }

        .form-input:focus {
            border-color: #e02424;
            box-shadow: 0 0 0 3px rgba(224, 36, 36, 0.22);
        }

        .form-input.is-invalid {
            border-color: #ef4444;
        }

        .field-error {
            margin-top: 0.35rem;
            font-size: 0.76rem;
            color: #fca5a5;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 0.95rem 0 1.4rem;
            font-size: 0.78rem;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #94a3b8;
            cursor: pointer;
            user-select: none;
        }

        .remember-checkbox {
            width: 15px;
            height: 15px;
            accent-color: #e02424;
            cursor: pointer;
        }

        .forgot-link {
            color: #e02424;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.15s ease;
        }

        .forgot-link:hover {
            color: #f87171;
            text-decoration: underline;
        }

        .submit-button {
            width: 100%;
            height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background-color: #e02424;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, transform 0.1s ease;
        }

        .submit-button:hover {
            background-color: #c81e1e;
        }

        .submit-button:active {
            transform: scale(0.99);
        }

        .form-footer {
            margin-top: 1.75rem;
            padding-top: 1.25rem;
            border-top: 1px solid rgba(148, 163, 184, 0.16);
            text-align: center;
            font-size: 0.78rem;
            color: #94a3b8;
        }

        .register-link {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
            margin-left: 0.2rem;
            transition: color 0.15s ease;
        }

        .register-link:hover {
            color: #60a5fa;
            text-decoration: underline;
        }

        @media (max-width: 900px) {
            .hero-panel {
                display: none;
            }

            .form-panel {
                flex: 1 1 100%;
                min-width: 0;
            }

            .mobile-logo {
                display: block;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <section class="hero-panel" aria-label="TVS Sparepart System">
            <div class="hero-content">
                <img
                    src="{{ asset('images/tvs-logo.png') }}"
                    alt="TVS Logo"
                    class="hero-logo"
                >
                <h2 class="hero-title">
                    TVS SPAREPART <span class="accent">SYSTEM</span>
                </h2>
                <p class="hero-subtitle">
                    Sistem manajemen sparepart untuk monitoring stok, barang masuk, barang keluar, dan laporan operasional
                </p>
            </div>
        </section>

        <main class="form-panel">
            <div class="form-container">
                <img
                    src="{{ asset('images/tvs-logo.png') }}"
                    alt="TVS Logo"
                    class="mobile-logo"
                >

                <h1 class="form-title">Welcome</h1>
                <p class="form-subtitle">Masuk ke sistem sparepart TVS</p>

                @if (session('status'))
                    <div class="alert-success" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert-error" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" novalidate>
                    @csrf

                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 21a8 8 0 0 0-16 0" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                            <input
                                id="username"
                                type="text"
                                name="username"
                                value="{{ old('username') }}"
                                placeholder="Username"
                                autocomplete="username"
                                autofocus
                                required
                                class="form-input @error('username') is-invalid @enderror"
                            >
                        </div>
                        @error('username')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                placeholder="Password"
                                autocomplete="current-password"
                                required
                                class="form-input @error('password') is-invalid @enderror"
                            >
                        </div>
                        @error('password')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-options">
                        <label class="remember-label">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                class="remember-checkbox"
                                {{ old('remember') ? 'checked' : '' }}
                            >
                            <span>Remember me</span>
                        </label>

                        <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                    </div>

                    <button type="submit" class="submit-button">
                        <span>Login to System</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </button>
                </form>

                <div class="form-footer">
                    New to TVS Sparepart?
                    <a href="#" class="register-link">Register your organization</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
