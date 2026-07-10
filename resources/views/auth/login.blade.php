<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Hasya Gym</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Fraunces:ital,opsz,wght@0,9..144,700;1,9..144,400&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --orange: #f26822;
            --orange-dark: #e05510;
            --orange-glow: rgba(242, 104, 34, 0.35);
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            font-family: 'DM Sans', sans-serif;
            background:
                radial-gradient(ellipse 600px 400px at 30% 20%, rgba(242, 104, 34, 0.12) 0%, transparent 70%),
                radial-gradient(ellipse 400px 300px at 80% 80%, rgba(242, 104, 34, 0.08) 0%, transparent 60%),
                linear-gradient(135deg, #1a0a00 0%, #2d1200 40%, #1a0800 70%, #0d0500 100%);
        }

        /* ── Wrapper ── */
        .login-wrap {
            width: 100%;
            max-width: 440px;
            position: relative;
        }

        .login-wrap::before {
            content: '';
            position: absolute;
            top: -80px;
            left: 50%;
            transform: translateX(-50%);
            width: 320px;
            height: 200px;
            background: radial-gradient(ellipse, var(--orange-glow) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        /* ── Brand badge ── */
        .brand-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 1.75rem;
            position: relative;
            z-index: 1;
        }

        .brand-logo {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: transparent;
            box-shadow: 0 8px 24px rgba(242, 104, 34, 0.2);
            flex-shrink: 0;
            object-fit: contain;
        }

        .brand-name {
            font-family: 'Fraunces', serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: #fff;
            letter-spacing: -0.02em;
        }

        .brand-name span { color: var(--orange); }

        /* ── Card ── */
        .login-card {
            background: rgba(255, 255, 255, 0.04);
            border: 0.5px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            overflow: hidden;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            position: relative;
            z-index: 1;
        }

        .card-top {
            padding: 2rem 2rem 1.5rem;
            border-bottom: 0.5px solid rgba(255, 255, 255, 0.07);
        }

        .card-title {
            font-family: 'Fraunces', serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 0.4rem;
            letter-spacing: -0.03em;
        }

        .card-subtitle {
            font-size: 0.875rem;
            color: rgba(255, 255, 255, 0.45);
            font-weight: 400;
            line-height: 1.6;
        }

        /* ── Form ── */
        .card-form {
            padding: 1.75rem 2rem 2rem;
        }

        .form-field { margin-bottom: 1.25rem; }

        .form-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.45);
            letter-spacing: 0.09em;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }

        .input-wrap { position: relative; }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.25);
            pointer-events: none;
            display: flex;
        }

        .form-input {
            width: 100%;
            background: rgba(255, 255, 255, 0.06);
            border: 0.5px solid rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            padding: 13px 16px 13px 42px;
            font-size: 0.95rem;
            color: #fff;
            font-family: 'DM Sans', sans-serif;
            outline: none;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .form-input::placeholder { color: rgba(255, 255, 255, 0.2); }

        .form-input:focus {
            border-color: rgba(242, 104, 34, 0.6);
            background: rgba(242, 104, 34, 0.06);
        }

        .form-input.is-invalid {
            border-color: rgba(220, 38, 38, 0.5);
            background: rgba(220, 38, 38, 0.05);
        }

        /* ── Remember & forgot row ── */
        .form-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .check-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.83rem;
            color: rgba(255, 255, 255, 0.45);
            cursor: pointer;
            user-select: none;
        }

        .check-label input[type="checkbox"] {
            accent-color: var(--orange);
            width: 15px;
            height: 15px;
            cursor: pointer;
        }

        .forgot-link {
            font-size: 0.83rem;
            color: rgba(242, 104, 34, 0.8);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .forgot-link:hover { color: var(--orange); }

        /* ── Submit button ── */
        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, var(--orange) 0%, var(--orange-dark) 100%);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            font-weight: 600;
            color: #fff;
            letter-spacing: 0.03em;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            box-shadow: 0 12px 32px rgba(242, 104, 34, 0.35), 0 0 0 1px rgba(242, 104, 34, 0.3);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 16px 40px rgba(242, 104, 34, 0.45), 0 0 0 1px rgba(242, 104, 34, 0.4);
        }

        .btn-login:active { transform: translateY(0); }

        .btn-login::after {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.12), transparent);
            transition: left 0.5s ease;
        }

        .btn-login:hover::after { left: 100%; }

        /* ── Alert ── */
        .alert-error {
            background: rgba(220, 38, 38, 0.12);
            border: 0.5px solid rgba(220, 38, 38, 0.3);
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 0.855rem;
            color: #fca5a5;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 8px;
            line-height: 1.5;
        }

        .alert-error svg { flex-shrink: 0; margin-top: 2px; }

        /* ── Footer ── */
        .card-footer {
            padding: 1.25rem 2rem;
            border-top: 0.5px solid rgba(255, 255, 255, 0.07);
            display: flex;
            justify-content: center;
        }

        .secure-badge {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 0.78rem;
            color: rgba(255, 255, 255, 0.25);
        }

        .secure-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 6px #22c55e;
            animation: pulse 2s ease-in-out infinite;
            flex-shrink: 0;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.45; }
        }
    </style>
</head>
<body>

<div class="login-wrap">

    {{-- Brand badge --}}
    <div class="brand-badge">
        <img src="{{ asset('images/logo.png') }}" alt="Hasya Gym Logo" class="brand-logo">
        <div class="brand-name">Hasya <span>Gym</span></div>
    </div>

    <div class="login-card">

        {{-- Header --}}
        <div class="card-top">
            <h1 class="card-title">Selamat datang</h1>
            <p class="card-subtitle">Masuk untuk mengelola operasional gym Anda secara efisien.</p>
        </div>

        {{-- Form --}}
        <div class="card-form">

            {{-- Error alert --}}
            @if ($errors->any())
                <div class="alert-error" role="alert">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="#fca5a5">
                        <path d="M8 1a7 7 0 1 0 0 14A7 7 0 0 0 8 1zm0 3.5a.75.75 0 0 1 .75.75v3a.75.75 0 0 1-1.5 0v-3A.75.75 0 0 1 8 4.5zm0 7a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
                    </svg>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" novalidate>
                @csrf

                {{-- Email --}}
                <div class="form-field">
                    <label class="form-label" for="email">Alamat Email</label>
                    <div class="input-wrap">
                        <span class="input-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                            </svg>
                        </span>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-input @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="admin@gym.local"
                            autocomplete="email"
                            required
                            autofocus
                        >
                    </div>
                </div>

                {{-- Password --}}
                <div class="form-field">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrap">
                        <span class="input-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input @error('password') is-invalid @enderror"
                            placeholder="••••••••"
                            autocomplete="current-password"
                            required
                        >
                    </div>
                </div>

                {{-- Remember & forgot --}}
                <div class="form-row">
                    <label class="check-label">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        Ingat saya
                    </label>
                    <a href="#" class="forgot-link">Lupa password?</a>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-login">Masuk Sekarang →</button>

            </form>
        </div>

        {{-- Footer --}}
        <div class="card-footer">
            <div class="secure-badge">
                <div class="secure-dot"></div>
                Koneksi aman &amp; terenkripsi
            </div>
        </div>

    </div>
</div>

</body>
</html>