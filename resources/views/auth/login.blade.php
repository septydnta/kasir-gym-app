@php
    $gymBgUrl = file_exists(public_path('images/gym-bg.jpg'))
        ? asset('images/gym-bg.jpg')
        : (file_exists(public_path('images/gym-bg.png'))
            ? asset('images/gym-bg.png')
            : 'https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1600&q=80');
@endphp
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SIMHAGYM | Hasya Gym</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        (function () {
            try {
                var saved = localStorage.getItem('hasya_theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                var theme = (saved === 'light' || saved === 'dark') ? saved : (prefersDark ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', theme);
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --orange: #f26822;
            --orange-hover: #e05510;
            --orange-soft: rgba(242, 104, 34, 0.12);
            --orange-ring: rgba(242, 104, 34, 0.18);

            --bg-fallback: #f1f5f9;
            --bg-overlay: linear-gradient(
                135deg,
                rgba(248, 250, 252, 0.78) 0%,
                rgba(255, 246, 240, 0.72) 50%,
                rgba(241, 245, 249, 0.82) 100%
            );
            --bg-card: rgba(255, 255, 255, 0.92);
            --border-card: rgba(226, 232, 240, 0.9);
            --divider-card: rgba(15, 23, 42, 0.08);
            --shadow-card: 0 24px 48px -12px rgba(15, 23, 42, 0.16), 0 4px 16px -4px rgba(15, 23, 42, 0.06);

            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --footer-text: #334155;

            --bg-input: #f8fafc;
            --border-input: #cbd5e1;
            --bg-input-focus: #ffffff;
            --placeholder: #94a3b8;

            --switcher-bg: rgba(255, 255, 255, 0.9);
            --switcher-border: rgba(226, 232, 240, 0.95);
            --switcher-active-bg: #f1f5f9;
            --switcher-shadow: 0 4px 14px rgba(15, 23, 42, 0.08);

            --error-bg: #fef2f2;
            --error-border: #fecaca;
            --error-text: #dc2626;
        }

        [data-theme="dark"] {
            --bg-fallback: #0b0d12;
            --bg-overlay: linear-gradient(
                135deg,
                rgba(11, 13, 18, 0.76) 0%,
                rgba(22, 13, 8, 0.72) 50%,
                rgba(11, 13, 18, 0.84) 100%
            );
            --bg-card: rgba(20, 23, 31, 0.88);
            --border-card: rgba(255, 255, 255, 0.1);
            --divider-card: rgba(255, 255, 255, 0.08);
            --shadow-card: 0 28px 56px -12px rgba(0, 0, 0, 0.65), 0 0 0 1px rgba(255, 255, 255, 0.04);

            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --text-muted: #94a3b8;
            --footer-text: rgba(248, 250, 252, 0.7);

            --bg-input: rgba(255, 255, 255, 0.06);
            --border-input: rgba(255, 255, 255, 0.14);
            --bg-input-focus: rgba(255, 255, 255, 0.09);
            --placeholder: #64748b;

            --switcher-bg: rgba(20, 23, 31, 0.88);
            --switcher-border: rgba(255, 255, 255, 0.12);
            --switcher-active-bg: rgba(255, 255, 255, 0.1);
            --switcher-shadow: 0 6px 18px rgba(0, 0, 0, 0.4);

            --error-bg: rgba(239, 68, 68, 0.14);
            --error-border: rgba(239, 68, 68, 0.32);
            --error-text: #fca5a5;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 4.5rem 1.25rem 2rem;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-fallback);
            color: var(--text-primary);
            position: relative;
            overflow-x: hidden;
            transition: color 0.25s ease, background-color 0.25s ease;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Blurred Gym Background ── */
        .bg-stage {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .bg-photo {
            position: absolute;
            inset: -24px;
            background-image: url('{{ $gymBgUrl }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: blur(1px);
            transform: scale(1.04);
        }

        .bg-overlay {
            position: absolute;
            inset: 0;
            background: var(--bg-overlay);
            transition: background 0.25s ease;
        }

        .bg-glow {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 20% 20%, rgba(242, 104, 34, 0.16) 0%, transparent 45%),
                radial-gradient(circle at 80% 80%, rgba(242, 104, 34, 0.10) 0%, transparent 45%);
        }

        /* ── Theme Switcher ── */
        .theme-switcher {
            position: fixed;
            top: 1.25rem;
            right: 1.25rem;
            display: inline-flex;
            align-items: center;
            gap: 2px;
            padding: 4px;
            background: var(--switcher-bg);
            border: 1px solid var(--switcher-border);
            border-radius: 999px;
            box-shadow: var(--switcher-shadow);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            z-index: 20;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }

        .theme-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: none;
            background: transparent;
            color: var(--text-muted);
            font-family: inherit;
            font-size: 0.8rem;
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 999px;
            cursor: pointer;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .theme-btn:hover {
            color: var(--text-primary);
        }

        .theme-btn.is-active {
            background: var(--switcher-active-bg);
            color: var(--text-primary);
            font-weight: 600;
        }

        .theme-btn.is-active svg {
            color: var(--orange);
        }

        /* ── Main Container ── */
        .login-container {
            width: 100%;
            max-width: 410px;
            position: relative;
            z-index: 10;
        }

        /* ── Card ── */
        .login-card {
            background: var(--bg-card);
            border: 1px solid var(--border-card);
            border-radius: 22px;
            box-shadow: var(--shadow-card);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            padding: 2.15rem 2rem 2rem;
            position: relative;
            overflow: hidden;
            transition: background-color 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--orange) 0%, #ff8c4c 100%);
        }

        /* ── Brand Header ── */
        .brand-header {
            text-align: center;
            padding-bottom: 1.4rem;
            margin-bottom: 1.45rem;
            border-bottom: 1px solid var(--divider-card);
        }

        .brand-logo-wrap {
            width: 62px;
            height: 62px;
            margin: 0 auto 0.9rem;
            border-radius: 50%;
            padding: 3px;
            background: var(--orange-soft);
            border: 1px solid rgba(242, 104, 34, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-logo {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }

        .brand-title {
            font-size: 1.45rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            color: var(--text-primary);
            line-height: 1.2;
            margin-bottom: 0.35rem;
        }

        .brand-title span {
            color: var(--orange);
        }

        .brand-subtitle {
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-secondary);
            line-height: 1.45;
        }

        /* ── Error Alert ── */
        .alert-error {
            background: var(--error-bg);
            border: 1px solid var(--error-border);
            color: var(--error-text);
            border-radius: 12px;
            padding: 0.75rem 0.9rem;
            font-size: 0.84rem;
            margin-bottom: 1.2rem;
            display: flex;
            align-items: flex-start;
            gap: 8px;
            line-height: 1.45;
        }

        .alert-error svg {
            flex-shrink: 0;
            margin-top: 2px;
        }

        /* ── Form ── */
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 1.05rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
        }

        .form-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-primary);
            letter-spacing: 0.01em;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            color: var(--text-muted);
            pointer-events: none;
            display: flex;
            align-items: center;
            transition: color 0.2s ease;
        }

        .form-input {
            width: 100%;
            height: 46px;
            background: var(--bg-input);
            border: 1px solid var(--border-input);
            border-radius: 12px;
            padding: 0 2.75rem 0 2.6rem;
            font-family: inherit;
            font-size: 0.92rem;
            color: var(--text-primary);
            outline: none;
            transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-input[type="email"] {
            padding-right: 0.95rem;
        }

        .form-input::placeholder {
            color: var(--placeholder);
        }

        .form-input:focus {
            background: var(--bg-input-focus);
            border-color: var(--orange);
            box-shadow: 0 0 0 3.5px var(--orange-ring);
        }

        .input-wrapper:focus-within .input-icon {
            color: var(--orange);
        }

        .form-input.is-invalid {
            border-color: var(--error-text);
        }

        .form-input:-webkit-autofill,
        .form-input:-webkit-autofill:hover,
        .form-input:-webkit-autofill:focus {
            -webkit-text-fill-color: var(--text-primary);
            -webkit-box-shadow: 0 0 0 1000px var(--bg-input-focus) inset;
            transition: background-color 5000s ease-in-out 0s;
        }

        .toggle-password {
            position: absolute;
            right: 8px;
            width: 32px;
            height: 32px;
            background: transparent;
            border: none;
            color: var(--text-muted);
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s ease, background-color 0.2s ease;
        }

        .toggle-password:hover {
            color: var(--text-primary);
            background: var(--orange-soft);
        }

        /* ── Remember Row ── */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 0.1rem;
        }

        .checkbox-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-secondary);
            cursor: pointer;
            user-select: none;
        }

        .checkbox-label input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--orange);
            cursor: pointer;
            border-radius: 4px;
        }

        /* ── Submit Button ── */
        .btn-submit {
            width: 100%;
            height: 46px;
            margin-top: 0.25rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--orange) 0%, var(--orange-hover) 100%);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-family: inherit;
            font-size: 0.94rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 10px 22px -6px rgba(242, 104, 34, 0.48);
            transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
        }

        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 26px -6px rgba(242, 104, 34, 0.56);
            filter: brightness(1.03);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        /* ── Footer Note ── */
        .login-footer {
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--footer-text);
        }

        @media (max-width: 480px) {
            body {
                padding-top: 4.75rem;
            }

            .login-card {
                padding: 1.85rem 1.45rem 1.75rem;
                border-radius: 18px;
            }
        }
    </style>
</head>
<body>

    {{-- Background Gym with Medium Blur --}}
    <div class="bg-stage" aria-hidden="true">
        <div class="bg-photo"></div>
        <div class="bg-overlay"></div>
        <div class="bg-glow"></div>
    </div>

    {{-- Light / Dark Mode Switcher --}}
    <div class="theme-switcher" role="group" aria-label="Pilih tema tampilan">
        <button type="button" class="theme-btn" id="btn-theme-light" data-set-theme="light" aria-pressed="false">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="4"></circle>
                <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>
            </svg>
            Light
        </button>
        <button type="button" class="theme-btn" id="btn-theme-dark" data-set-theme="dark" aria-pressed="false">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
            </svg>
            Dark
        </button>
    </div>

    <main class="login-container">
        <div class="login-card">
            <div class="brand-header">
                <div class="brand-logo-wrap">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Hasya Gym" class="brand-logo">
                </div>
                <h1 class="brand-title">SIMHA<span>GYM</span></h1>
                <p class="brand-subtitle">Sistem Informasi Manajemen Hasya Gym</p>
            </div>

            @if ($errors->any())
                <div class="alert-error" role="alert">
                    <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="login-form" novalidate>
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <div class="input-wrapper">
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
                            placeholder="nama@hasyagym.com"
                            autocomplete="email"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrapper">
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
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="toggle-password" id="toggle-password" aria-label="Tampilkan password" title="Tampilkan password">
                            <svg id="icon-eye-show" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            <svg id="icon-eye-hide" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;" aria-hidden="true">
                                <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                                <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                                <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                                <line x1="2" y1="2" x2="22" y2="22"></line>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="btn-submit">
                    <span>Masuk</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </button>
            </form>
        </div>

        <p class="login-footer">&copy; {{ date('Y') }} SIMHAGYM &bull; Hasya Women's Gym</p>
    </main>

    <script>
        (function () {
            var root = document.documentElement;
            var lightBtn = document.getElementById('btn-theme-light');
            var darkBtn = document.getElementById('btn-theme-dark');

            function syncThemeUI(theme) {
                var isDark = theme === 'dark';
                lightBtn.classList.toggle('is-active', !isDark);
                darkBtn.classList.toggle('is-active', isDark);
                lightBtn.setAttribute('aria-pressed', String(!isDark));
                darkBtn.setAttribute('aria-pressed', String(isDark));
            }

            function setTheme(theme) {
                root.setAttribute('data-theme', theme);
                try {
                    localStorage.setItem('hasya_theme', theme);
                } catch (e) {}
                syncThemeUI(theme);
            }

            syncThemeUI(root.getAttribute('data-theme') || 'light');

            lightBtn.addEventListener('click', function () { setTheme('light'); });
            darkBtn.addEventListener('click', function () { setTheme('dark'); });

            var passwordInput = document.getElementById('password');
            var toggleBtn = document.getElementById('toggle-password');
            var eyeShow = document.getElementById('icon-eye-show');
            var eyeHide = document.getElementById('icon-eye-hide');

            toggleBtn.addEventListener('click', function () {
                var isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                eyeShow.style.display = isHidden ? 'none' : 'block';
                eyeHide.style.display = isHidden ? 'block' : 'none';
                toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
                toggleBtn.setAttribute('title', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
            });
        })();
    </script>
</body>
</html>
