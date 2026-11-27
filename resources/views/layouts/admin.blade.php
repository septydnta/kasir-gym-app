<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Hasya Gym</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            overflow-x: hidden;
        }

        /* Sidebar Styling (Tema Terang & Scrollable) */
        #sidebar {
            width: 260px;
            height: 100vh;
            background-color: #ffffff;
            border-right: 1px solid #edf1f5;
            position: fixed;
            transition: 0.3s;
            z-index: 1000;
            overflow-y: auto;
            /* Membuat sidebar bisa di-scroll */
        }

        /* Kustomisasi Scrollbar Sidebar agar rapi */
        #sidebar::-webkit-scrollbar {
            width: 5px;
        }

        #sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        #sidebar::-webkit-scrollbar-thumb {
            background: #e0e0e0;
            border-radius: 10px;
        }

        #sidebar::-webkit-scrollbar-thumb:hover {
            background: #cfcfcf;
        }

        #sidebar .brand-logo {
            font-size: 1.25rem;
            font-weight: 800;
            color: #2b2b2b;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        #sidebar .nav-link {
            color: #6c757d;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 4px;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 0.95rem;
        }

        #sidebar .nav-link:hover,
        #sidebar .nav-link.active {
            background-color: rgba(242, 104, 34, 0.1);
            color: #f26822;
        }

        .sidebar-heading {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #adb5bd;
            font-weight: 700;
            margin: 25px 0 10px 20px;
        }

        /* Main Content Styling */
        #main-content {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: 0.3s;
        }

        .topbar {
            background: #fff;
            height: 70px;
            border-bottom: 1px solid #edf1f5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
        }

        .content-area {
            padding: 25px;
            flex-grow: 1;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 999;
        }

        .sidebar-backdrop.show {
            display: block;
        }

        @media (max-width: 991.98px) {
            #sidebar {
                transform: translateX(-100%);
            }

            #sidebar.show {
                transform: translateX(0);
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            }

            #main-content {
                margin-left: 0;
            }

            .topbar {
                padding: 0 16px;
            }

            .content-area {
                padding: 18px 16px;
            }
        }

        @media print {
            #sidebar, .topbar {
                display: none !important;
            }
            #main-content {
                margin-left: 0 !important;
                padding: 0 !important;
            }
            .content-area {
                padding: 0 !important;
            }
        }
    </style>
</head>

<body>

    <div id="sidebar-backdrop" class="sidebar-backdrop"></div>

    <div id="sidebar" class="d-flex flex-column py-3 px-2">
        <div class="px-3 mb-4 mt-2 d-flex align-items-center justify-content-between">
            <a href="{{ route('admin.dashboard') }}" class="brand-logo">
                <img src="{{ asset('images/logo.png') }}" alt="Hasya Gym Logo" style="width: 35px; height: 35px; object-fit: contain; border-radius: 8px;">
                <span>HASYA <span style="color: #f26822;">GYM</span></span>
            </a>
            <button type="button" class="btn-close d-lg-none" id="sidebarClose" aria-label="Tutup menu"></button>
        </div>

        <ul class="nav flex-column mb-auto">
            <li class="sidebar-heading">Menu Utama</li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-chart-pie fa-fw me-2"></i> Dashboard Admin
                </a>
            </li>

            <li class="sidebar-heading">Manajemen Pelanggan</li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.members.*') ? 'active' : '' }}"
                    href="{{ route('admin.members.index') }}">
                    <i class="fas fa-users fa-fw me-2"></i> Data Member
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.attendances.*') ? 'active' : '' }}"
                    href="{{ route('admin.attendances.index') }}">
                    <i class="fas fa-calendar-check fa-fw me-2"></i> Riwayat Kunjungan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.spk.*') ? 'active' : '' }}"
                    href="{{ route('admin.spk.index') }}">
                    <i class="fas fa-trophy fa-fw me-2"></i> SPK Loyalitas (SAW)
                </a>
            </li>

            <li class="sidebar-heading">Manajemen Inventaris</li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}"
                    href="{{ route('admin.packages.index') }}">
                    <i class="fas fa-tags fa-fw me-2"></i> Paket & Promo
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
                    href="{{ route('admin.products.index') }}">
                    <i class="fas fa-box-open fa-fw me-2"></i> Produk F&B
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.stocks.*') ? 'active' : '' }}"
                    href="{{ route('admin.stocks.index') }}">
                    <i class="fas fa-boxes fa-fw me-2"></i> Inventaris Stok
                </a>
            </li>

            <li class="sidebar-heading">Keuangan & Laporan</li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.reports.transactions') ? 'active' : '' }}"
                    href="{{ route('admin.reports.transactions') }}">
                    <i class="fas fa-receipt fa-fw me-2"></i> Transaksi Global
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.shifts.*') ? 'active' : '' }}"
                    href="{{ route('admin.shifts.index') }}">
                    <i class="fas fa-cash-register fa-fw me-2"></i> Laporan Shift Kasir
                </a>
            </li>
            <li class="sidebar-heading">Operasional Finansial</li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.expenses.*') ? 'active' : '' }}"
                    href="{{ route('admin.expenses.index') }}">
                    <i class="fas fa-file-invoice-dollar fa-fw me-2"></i> Catat Pengeluaran
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.reports.finance') ? 'active' : '' }}"
                    href="{{ route('admin.reports.finance') }}">
                    <i class="fas fa-chart-line fa-fw me-2"></i> Laporan Laba Rugi
                </a>
            </li>

            <li class="sidebar-heading">Pengaturan Sistem</li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                    href="{{ route('admin.users.index') }}">
                    <i class="fas fa-users-cog fa-fw me-2"></i> Manajemen User
                </a>
            </li>
        </ul>
        <hr class="text-muted opacity-25 mx-3 mt-4 mb-3">
        <div class="px-3 mb-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="btn btn-outline-danger w-100 fw-bold d-flex align-items-center justify-content-center gap-2 rounded-3 shadow-sm py-2">
                    <i class="fas fa-sign-out-alt"></i> Keluar Sistem
                </button>
            </form>
        </div>

    </div>

    <div id="main-content">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-light border d-lg-none" id="sidebarToggle" aria-label="Buka menu">
                    <i class="fas fa-bars"></i>
                </button>
                <h5 class="mb-0 fw-bold text-dark d-none d-md-block">Panel Pengelola Hasya Gym</h5>
            </div>

            <div class="dropdown">
                <a href="#"
                    class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark fw-medium"
                    id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ Auth::user()->photo_profile ? \App\Support\MediaStorage::url(Auth::user()->photo_profile) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name ?? 'Admin') . '&background=f26822&color=fff' }}"
                        alt="User" width="35" height="35" class="rounded-circle me-2 shadow-sm" style="object-fit: cover;">
                    {{ Auth::user()->name ?? 'Administrator' }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-3"
                    aria-labelledby="dropdownUser">
                    <li>
                        <h6 class="dropdown-header">Manajemen Akun</h6>
                    </li>
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user-cog me-2 text-muted"></i>
                            Pengaturan Profil</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger fw-medium">
                                <i class="fas fa-sign-out-alt me-2"></i> Keluar Sistem
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <main class="content-area">
            @yield('content')
        </main>

        <footer class="bg-white text-center py-3 text-muted small mt-auto border-top">
            &copy; {{ date('Y') }} Sistem Informasi Manajemen Hasya Gym.
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        (function () {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const toggleBtn = document.getElementById('sidebarToggle');
            const closeBtn = document.getElementById('sidebarClose');

            function closeSidebar() {
                sidebar?.classList.remove('show');
                backdrop?.classList.remove('show');
            }

            toggleBtn?.addEventListener('click', function () {
                sidebar?.classList.add('show');
                backdrop?.classList.add('show');
            });

            closeBtn?.addEventListener('click', closeSidebar);
            backdrop?.addEventListener('click', closeSidebar);
        })();
    </script>
</body>

</html>
