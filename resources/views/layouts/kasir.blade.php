<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Terminal Kasir - Hasya Gym')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
            overflow-x: hidden;
        }

        /* Custom Brand Colors */
        .text-brand-orange {
            color: #f26822 !important;
        }

        .bg-brand-orange {
            background: linear-gradient(135deg, #f26822 0%, #ff9259 100%) !important;
        }

        .bg-brand-orange-subtle {
            background-color: rgba(242, 104, 34, 0.1) !important;
        }

        .w-20px {
            width: 24px;
            text-align: center;
            display: inline-block;
        }

        /* Header Mobile */
        .mobile-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.04);
            border-bottom: 1px solid #edf1f5;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .main-wrapper {
            transition: all 0.3s ease;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Sidebar Styling Umum */
        .kasir-sidebar {
            background-color: #ffffff;
            border-right: 1px solid #edf1f5;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 25px rgba(0, 0, 0, 0.03);
        }

        .kasir-sidebar .nav-link {
            color: #64748b;
            font-weight: 500;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 6px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
        }

        .kasir-sidebar .nav-link:hover {
            background-color: rgba(242, 104, 34, 0.05);
            color: #f26822;
        }

        .kasir-sidebar .nav-link.active {
            background: linear-gradient(135deg, #f26822 0%, #ff9259 100%);
            color: #ffffff;
            box-shadow: 0 4px 15px rgba(242, 104, 34, 0.25);
        }

        /* Desktop Mode (Layar besar) */
        @media (min-width: 992px) {
            .mobile-header {
                display: none !important;
            }

            .kasir-sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: 260px;
                z-index: 1030;
            }

            .main-wrapper {
                margin-left: 260px;
            }
        }

        @media print {
            .kasir-sidebar, .mobile-header {
                display: none !important;
            }
            .main-wrapper {
                margin-left: 0 !important;
                padding: 0 !important;
            }
        }
    </style>
</head>

<body>

    <div class="mobile-header d-lg-none">
        <div class="d-flex align-items-center">
            <button class="btn btn-light border-0 me-3 shadow-sm" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
                <i class="fas fa-bars text-brand-orange"></i>
            </button>
            <div class="fw-bolder text-dark d-flex align-items-center gap-2" style="letter-spacing: 0.5px;">
                <img src="{{ asset('images/logo.png') }}" alt="Hasya Gym Logo" style="width: 24px; height: 24px; object-fit: contain;"> HASYA GYM
            </div>
        </div>
        <a href="{{ route('profile.edit') }}" class="text-decoration-none">
            @if(Auth::user()->photo_profile)
                <img src="{{ \App\Support\MediaStorage::url(Auth::user()->photo_profile) }}" alt="Foto" class="rounded-circle border" style="width: 35px; height: 35px; object-fit: cover;">
            @else
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center border text-muted"
                    style="width: 35px; height: 35px;">
                    <i class="fas fa-user-tie"></i>
                </div>
            @endif
        </a>
    </div>

    <aside class="kasir-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebarMenu"
        aria-labelledby="sidebarMenuLabel">
        <div class="p-4 d-flex align-items-center justify-content-between border-bottom border-light">
            <a href="{{ route('kasir.dashboard') }}" class="text-decoration-none d-flex align-items-center">
                <img src="{{ asset('images/logo.png') }}" alt="Hasya Gym Logo" class="me-3 shadow-sm rounded" style="width: 42px; height: 42px; object-fit: contain;">
                <div>
                    <h5 class="fw-bolder text-dark mb-0" style="letter-spacing: -0.5px;">HASYA GYM</h5>
                    <span class="text-muted" style="font-size: 0.72rem; font-weight: 700; letter-spacing: 1.5px;">POS
                        TERMINAL</span>
                </div>
            </a>
            <button type="button" class="btn-close d-lg-none shadow-none" data-bs-dismiss="offcanvas"
                data-bs-target="#sidebarMenu" aria-label="Close"></button>
        </div>

        <div class="p-3 flex-grow-1 overflow-y-auto">
            <p class="text-muted text-uppercase mb-2 px-3 mt-2"
                style="font-size: 0.7rem; font-weight: 700; letter-spacing: 1px;">Menu Utama</p>

            <a href="{{ route('kasir.dashboard') }}"
                class="nav-link {{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home w-20px me-2"></i> <span>Dashboard Kasir</span>
            </a>

            <a href="{{ route('kasir.pos.index') }}"
                class="nav-link {{ request()->routeIs('kasir.pos.index') ? 'active' : '' }}">
                <i class="fas fa-shopping-cart w-20px me-2"></i> <span>Transaksi POS</span>
            </a>

            <a href="{{ route('kasir.attendance.index') }}"
                class="nav-link {{ request()->routeIs('kasir.attendance.*') ? 'active' : '' }}">
                <i class="fas fa-qrcode w-20px me-2"></i> <span>Absensi Member</span>
            </a>

            <p class="text-muted text-uppercase mb-2 px-3 mt-4"
                style="font-size: 0.7rem; font-weight: 700; letter-spacing: 1px;">Data Pelanggan</p>

            <a href="{{ route('kasir.members.index') }}"
                class="nav-link {{ request()->routeIs('kasir.members.index') ? 'active' : '' }}">
                <i class="fas fa-users w-20px me-2"></i> <span>Buku Pelanggan</span>
            </a>

            <a href="{{ route('kasir.members.create') }}"
                class="nav-link {{ request()->routeIs('kasir.members.create') ? 'active' : '' }}">
                <i class="fas fa-user-plus w-20px me-2"></i> <span>Daftar Member Baru</span>
            </a>

            <a href="{{ route('profile.edit') }}"
                class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="fas fa-user-cog w-20px me-2"></i> <span>Pengaturan Profil</span>
            </a>
        </div>

        <div class="p-3 border-top mt-auto">
            <div class="bg-light rounded-4 p-3 mb-3 border border-secondary-subtle">
                <div class="d-flex align-items-center">
                    @if(Auth::user()->photo_profile)
                        <img src="{{ \App\Support\MediaStorage::url(Auth::user()->photo_profile) }}" alt="Foto" class="rounded-circle me-3 shadow-sm" style="width: 40px; height: 40px; object-fit: cover;">
                    @else
                        <div class="bg-white border rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm"
                            style="width: 40px; height: 40px;">
                            <i class="fas fa-user-tie text-brand-orange"></i>
                        </div>
                    @endif
                    <div>
                        <div class="fw-bold text-dark" style="font-size: 0.85rem;">
                            {{ Auth::user()->name ?? 'Kasir Front Desk' }}</div>
                        <div class="text-success fw-medium d-flex align-items-center gap-1" style="font-size: 0.7rem;">
                            <span class="spinner-grow bg-success" style="width: 6px; height: 6px;"></span> Sedang Aktif
                        </div>
                    </div>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-light text-danger w-100 fw-bold border shadow-sm"
                    style="font-size: 0.85rem; border-radius: 10px;"
                    onclick="return confirm('Yakin ingin menutup sesi kasir?\nPastikan Anda sudah mengakhiri SHIFT secara sistem di layar Dashboard!');">
                    <i class="fas fa-sign-out-alt me-2"></i> KELUAR SISTEM
                </button>
            </form>
        </div>
    </aside>

    <div class="main-wrapper">
        <main class="p-4 flex-grow-1">
            @yield('content')
        </main>

        <footer class="py-3 px-4 mt-auto text-end border-top bg-white">
            <span class="text-muted small fw-medium">Hasya Gym POS Terminal &copy; {{ date('Y') }}</span>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('keydown', function(event) {
            if (event.target.tagName === 'INPUT' || event.target.tagName === 'TEXTAREA') {
                return;
            }

            if (event.altKey) {
                switch (event.key.toLowerCase()) {
                    case 'd':
                        event.preventDefault();
                        window.location.href = "{{ route('kasir.dashboard') }}";
                        break;
                    case 'p':
                        event.preventDefault();
                        window.location.href = "{{ route('kasir.pos.index') }}";
                        break;
                    case 't':
                        event.preventDefault();
                        window.location.href = "{{ route('kasir.pos.harian') }}";
                        break;
                    case 'a':
                        event.preventDefault();
                        window.location.href = "{{ route('kasir.attendance.index') }}";
                        break;
                    case 'm':
                        event.preventDefault();
                        window.location.href = "{{ route('kasir.members.index') }}";
                        break;
                }
            }
        });
    </script>
</body>

</html>
