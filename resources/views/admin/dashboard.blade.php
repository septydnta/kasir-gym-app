@extends('layouts.admin')

@section('content')
@php
    $totalNotif = $expiringProducts->count()
        + $lowStockProducts->count()
        + $expiringSoon->count()
        + $expiredMembers->count()
        + $newMembersThisMonth->count();
    $aktifPct = $quotaMax > 0 ? round(($countAktif / $quotaMax) * 100, 1) : 0;
    $gracePct = $quotaMax > 0 ? round(($countGrace / $quotaMax) * 100, 1) : 0;
@endphp

<style>
    .text-brand-orange { color: #f26822 !important; }
    .bg-brand-orange { background: linear-gradient(135deg, #f26822 0%, #ff8c4c 100%) !important; }
    .btn-brand-orange {
        background: linear-gradient(135deg, #f26822 0%, #e05510 100%);
        border: none;
        color: #ffffff !important;
        font-weight: 600;
        transition: filter 0.2s ease, transform 0.15s ease;
    }
    .btn-brand-orange:hover {
        filter: brightness(1.05);
        color: #ffffff !important;
        transform: translateY(-1px);
    }

    .dashboard-panel {
        border-radius: 16px;
        border: 1px solid #edf1f5;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.03);
        background-color: #ffffff;
    }

    .kpi-card {
        border-radius: 16px;
        border: 1px solid #edf1f5;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.03);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
        border-color: rgba(242, 104, 34, 0.45);
    }

    .kpi-icon {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .slot-stat-box {
        border: 1px solid #edf1f5;
        border-radius: 14px;
        padding: 14px 16px;
        background-color: #fafbfc;
        height: 100%;
    }

    .chart-container { position: relative; height: 290px; width: 100%; }

    /* Custom Scrollbar for Alert Box */
    .alert-scroll { max-height: 440px; overflow-y: auto; padding-right: 4px; }
    .alert-scroll::-webkit-scrollbar { width: 5px; }
    .alert-scroll::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
    .alert-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

    .notif-item { transition: background-color 0.15s ease; }
    .rank-badge {
        width: 30px;
        height: 30px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        font-weight: 700;
        flex-shrink: 0;
    }
    .rank-badge.is-top {
        background-color: rgba(242, 104, 34, 0.12);
        color: #f26822;
    }
    .rank-badge.is-normal {
        background-color: #e2e8f0;
        color: #475569;
    }

    .badge-aktif { background-color: rgba(25, 135, 84, 0.12); color: #157347; }
    .badge-warning-soft { background-color: rgba(245, 158, 11, 0.15); color: #b45309; }
    .badge-danger-soft { background-color: rgba(220, 53, 69, 0.12); color: #b02a37; }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">Dashboard Operasional</h3>
        <span class="text-muted small">Ringkasan performa Hasya Gym periode {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</span>
    </div>
    <div class="bg-white border rounded-pill px-3 py-2 shadow-sm text-dark fw-semibold small">
        <i class="far fa-calendar-alt text-brand-orange me-2"></i>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
    </div>
</div>

<!-- ======================= -->
<!-- 1. KARTU METRIK KPI     -->
<!-- ======================= -->
<div class="row g-3 g-lg-4 mb-4">
    <!-- Member Bulanan & Kuota -->
    <div class="col-md-6 col-xl-3">
        <div class="card kpi-card bg-white h-100 p-3">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <p class="text-muted small fw-bold mb-1 text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.04em;">Member Bulanan</p>
                    <h3 class="fw-bold text-dark mb-0">{{ $quotaFilled }} <span class="text-muted fs-6 fw-normal">/ {{ $quotaMax }}</span></h3>
                </div>
                <div class="kpi-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="progress mt-2 mb-2" style="height: 6px;">
                <div class="progress-bar {{ $quotaPercentage > 90 ? 'bg-danger' : 'bg-brand-orange' }}" style="width: {{ $quotaPercentage }}%"></div>
            </div>
            <small class="text-muted" style="font-size: 0.75rem;">
                Terisi <strong>{{ $quotaPercentage }}%</strong> &bull; Sisa <strong>{{ $quotaAvailable }}</strong> slot
            </small>
        </div>
    </div>

    <!-- Breakdown Kategori Member -->
    <div class="col-md-6 col-xl-3">
        <div class="card kpi-card bg-white h-100 p-3">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <p class="text-muted small fw-bold mb-1 text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.04em;">Kategori Aktif</p>
                    <h4 class="fw-bold text-dark mb-0">{{ $totalUmum + $totalPelajarLansia }} <span class="text-muted fs-6 fw-normal">Member</span></h4>
                </div>
                <div class="kpi-icon bg-info bg-opacity-10 text-info">
                    <i class="fas fa-id-card"></i>
                </div>
            </div>
            <div class="d-flex flex-column gap-1 mt-1">
                <div class="d-flex justify-content-between align-items-center small">
                    <span class="text-muted d-flex align-items-center gap-2">
                        <span class="rounded-circle bg-primary d-inline-block" style="width: 8px; height: 8px;"></span>
                        Umum
                    </span>
                    <span class="fw-bold text-dark">{{ $totalUmum }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center small">
                    <span class="text-muted d-flex align-items-center gap-2">
                        <span class="rounded-circle bg-info d-inline-block" style="width: 8px; height: 8px;"></span>
                        Pelajar / Lansia
                    </span>
                    <span class="fw-bold text-dark">{{ $totalPelajarLansia }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tiket Harian -->
    <div class="col-md-6 col-xl-3">
        <div class="card kpi-card bg-white h-100 p-3">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <p class="text-muted small fw-bold mb-1 text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.04em;">Tiket Harian</p>
                    <h3 class="fw-bold text-dark mb-0">{{ $monthlyHarianTickets }} <span class="text-muted fs-6 fw-normal">Tiket</span></h3>
                </div>
                <div class="kpi-icon bg-success bg-opacity-10 text-success">
                    <i class="fas fa-ticket-alt"></i>
                </div>
            </div>
            <small class="text-muted mt-auto" style="font-size: 0.75rem;">
                Total terjual bulan ini &bull; {{ $monthlyVisits }} kunjungan total
            </small>
        </div>
    </div>

    <!-- Pendapatan Bulan Ini -->
    <div class="col-md-6 col-xl-3">
        <div class="card kpi-card bg-brand-orange text-white h-100 p-3 border-0">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <p class="text-white-50 small fw-bold mb-1 text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.04em;">Total Omzet</p>
                    <h4 class="fw-bold text-white mb-0">Rp {{ number_format($monthlyTotalRevenue, 0, ',', '.') }}</h4>
                </div>
                <div class="kpi-icon bg-white text-brand-orange shadow-sm">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
            <small class="text-white-50 mt-auto" style="font-size: 0.75rem;">
                Membership &amp; F&amp;B bulan ini
            </small>
        </div>
    </div>
</div>

<!-- ======================= -->
<!-- 2. KAPASITAS & STATUS   -->
<!-- ======================= -->
<div class="row g-3 g-lg-4 mb-4">
    <div class="col-12">
        <div class="dashboard-panel p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h6 class="fw-bold text-dark mb-0">
                    <i class="fas fa-users-cog text-brand-orange me-2"></i>Kapasitas &amp; Status Member
                </h6>
                <span class="small text-muted">
                    Terpakai <strong class="text-dark">{{ $quotaFilled }}</strong> dari <strong class="text-dark">{{ $quotaMax }}</strong> slot
                </span>
            </div>

            <div class="progress mb-3" style="height: 8px; background-color: #f1f5f9;">
                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $aktifPct }}%" title="Aktif: {{ $countAktif }}"></div>
                <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $gracePct }}%" title="Masa Tenggang: {{ $countGrace }}"></div>
            </div>

            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <div class="slot-stat-box d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge badge-aktif rounded-pill mb-1"><i class="fas fa-check-circle me-1"></i>Aktif</span>
                            <div class="small text-muted" style="font-size: 0.72rem;">Menggunakan slot</div>
                        </div>
                        <h4 class="fw-bold text-dark mb-0">{{ $countAktif }}</h4>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="slot-stat-box d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge badge-warning-soft rounded-pill mb-1"><i class="fas fa-clock me-1"></i>Masa Tenggang</span>
                            <div class="small text-muted" style="font-size: 0.72rem;">Menggunakan slot</div>
                        </div>
                        <h4 class="fw-bold text-dark mb-0">{{ $countGrace }}</h4>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="slot-stat-box d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge badge-danger-soft rounded-pill mb-1"><i class="fas fa-times-circle me-1"></i>Nonaktif</span>
                            <div class="small text-muted" style="font-size: 0.72rem;">Tidak memakai slot</div>
                        </div>
                        <h4 class="fw-bold text-dark mb-0">{{ $countNonaktif }}</h4>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="slot-stat-box d-flex justify-content-between align-items-center" style="background-color: rgba(242, 104, 34, 0.05); border-color: rgba(242, 104, 34, 0.2);">
                        <div>
                            <span class="badge bg-white text-brand-orange border rounded-pill mb-1"><i class="fas fa-door-open me-1"></i>Slot Tersedia</span>
                            <div class="small text-muted" style="font-size: 0.72rem;">Dari total {{ $quotaMax }} slot</div>
                        </div>
                        <h4 class="fw-bold text-brand-orange mb-0">{{ $quotaAvailable }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ======================= -->
<!-- 3. PENJUALAN & GRAFIK   -->
<!-- ======================= -->
<div class="row g-3 g-lg-4 mb-4">
    <!-- Penjualan Harian -->
    <div class="col-lg-3">
        <div class="dashboard-panel p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <p class="text-muted small fw-bold mb-1 text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.04em;">Penjualan Hari Ini</p>
                <h2 class="fw-bold text-brand-orange mb-1">Rp {{ number_format($dailySales, 0, ',', '.') }}</h2>
                <small class="text-muted d-block">Kemarin: <strong class="text-dark">Rp {{ number_format($yesterdaySales, 0, ',', '.') }}</strong></small>
            </div>
            <div>
                <hr class="my-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small text-muted">Omzet vs Bulan Lalu</span>
                    <span class="small fw-bold text-dark">{{ $revenueVsLastMonthPct }}%</span>
                </div>
                <div class="progress" style="height: 8px; background-color: #f1f5f9;">
                    <div class="progress-bar bg-brand-orange" role="progressbar" style="width: {{ min(100, $revenueVsLastMonthPct) }}%"></div>
                </div>
                <small class="text-muted mt-2 d-block" style="font-size: 0.74rem;">Bulan lalu: Rp {{ number_format($lastMonthRevenue, 0, ',', '.') }}</small>
            </div>
        </div>
    </div>

    <!-- Grafik Tren Harian -->
    <div class="col-lg-5">
        <div class="dashboard-panel p-4 h-100">
            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-chart-line text-success me-2"></i>Grafik Kunjungan (30 Hari)</h6>
            <div class="chart-container">
                <canvas id="visitChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Grafik Pendapatan Bulanan -->
    <div class="col-lg-4">
        <div class="dashboard-panel p-4 h-100">
            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-chart-bar text-brand-orange me-2"></i>Grafik Pendapatan Bulanan</h6>
            <div class="chart-container">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- ======================= -->
<!-- 4. NOTIFIKASI & TOP F&B -->
<!-- ======================= -->
<div class="row g-3 g-lg-4">
    <!-- Pusat Notifikasi -->
    <div class="col-lg-8">
        <div class="dashboard-panel h-100">
            <div class="p-4 pb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <h6 class="fw-bold text-dark mb-0"><i class="fas fa-bell text-brand-orange me-2"></i>Pusat Notifikasi</h6>
                    <span class="badge rounded-pill bg-light text-dark border">{{ $totalNotif }}</span>
                </div>
                <div class="dropdown">
                    <button class="btn btn-sm btn-light border rounded-pill px-3" type="button" id="notifFilterBtn" data-bs-toggle="dropdown" aria-expanded="false">
                        <span id="notifFilterLabel">Semua Status</span> <i class="fas fa-chevron-down ms-1"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        <li><button type="button" class="dropdown-item active" data-notif-filter="all">Semua</button></li>
                        <li><button type="button" class="dropdown-item" data-notif-filter="member">Member</button></li>
                        <li><button type="button" class="dropdown-item" data-notif-filter="produk">Produk</button></li>
                    </ul>
                </div>
            </div>
            <div class="p-4 pt-2">
                <div class="alert-scroll">
                    <!-- Produk Expired / Mendekati Expired -->
                    @foreach($expiringProducts as $product)
                        <div class="notif-item d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 p-3 mb-2 border rounded-4 {{ \Carbon\Carbon::parse($product->expiry_date)->isPast() ? 'bg-danger bg-opacity-10 border-danger-subtle' : 'bg-warning bg-opacity-10 border-warning-subtle' }}" data-notif-category="produk">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 0.92rem;"><i class="fas fa-box text-muted me-1"></i> {{ $product->name }}</h6>
                                <p class="mb-0 small text-muted">Kategori: {{ ucfirst($product->type) }} &bull; Expired: <span class="fw-bold {{ \Carbon\Carbon::parse($product->expiry_date)->isPast() ? 'text-danger' : 'text-dark' }}">{{ \Carbon\Carbon::parse($product->expiry_date)->translatedFormat('d M Y') }}</span></p>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                <span class="badge {{ \Carbon\Carbon::parse($product->expiry_date)->isPast() ? 'bg-danger' : 'badge-warning-soft' }} rounded-pill px-3 py-2 fw-bold">
                                    {{ \Carbon\Carbon::parse($product->expiry_date)->isPast() ? 'Sudah Expired' : 'Mendekati Expired' }}
                                </span>
                                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Cek Produk</a>
                            </div>
                        </div>
                    @endforeach

                    <!-- Produk Stok Habis / Rendah -->
                    @foreach($lowStockProducts as $product)
                        <div class="notif-item d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 p-3 mb-2 border rounded-4 bg-danger bg-opacity-10 border-danger-subtle" data-notif-category="produk">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 0.92rem;"><i class="fas fa-layer-group text-muted me-1"></i> {{ $product->name }}</h6>
                                <p class="mb-0 small text-danger fw-medium">Peringatan: Stok tersisa {{ $product->stock }} item!</p>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                <span class="badge bg-danger rounded-pill px-3 py-2 fw-bold">Stok Kritis</span>
                                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-danger rounded-pill px-3">Restock</a>
                            </div>
                        </div>
                    @endforeach

                    <!-- Membership Akan Berakhir (<= 3 Hari) -->
                    @foreach($expiringSoon as $member)
                        @php $latest = $member->membershipTransactions->first(); @endphp
                        <div class="notif-item d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 p-3 mb-2 border rounded-4 bg-light bg-opacity-50" data-notif-category="member">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 0.92rem;"><i class="fas fa-user text-muted me-1"></i> {{ $member->name }} <small class="text-muted fw-normal">({{ $member->member_code }})</small></h6>
                                <p class="mb-0 small text-muted">Paket: {{ $latest?->package?->name ?? 'Paket Terhapus' }} &bull; Berakhir: <span class="fw-bold text-dark">{{ $latest?->active_until ? \Carbon\Carbon::parse($latest->active_until)->translatedFormat('d M Y') : '-' }}</span></p>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                <span class="badge badge-warning-soft rounded-pill px-3 py-2 fw-bold">Akan Berakhir</span>
                                <a href="{{ route('admin.members.show', $member->id) }}" class="btn btn-sm btn-brand-orange rounded-pill px-3">Proses</a>
                            </div>
                        </div>
                    @endforeach

                    <!-- Membership Kadaluarsa -->
                    @foreach($expiredMembers as $member)
                        @php $latest = $member->membershipTransactions->first(); @endphp
                        <div class="notif-item d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 p-3 mb-2 border rounded-4 bg-light border-secondary-subtle" data-notif-category="member">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 0.92rem;"><i class="fas fa-user-slash text-muted me-1"></i> {{ $member->name }} <small class="text-muted fw-normal">({{ $member->member_code }})</small></h6>
                                <p class="mb-0 small text-muted">Paket: {{ $latest?->package?->name ?? 'Paket Terhapus' }} &bull; Habis: <span class="text-danger fw-bold">{{ $latest?->active_until ? \Carbon\Carbon::parse($latest->active_until)->translatedFormat('d M Y') : '-' }}</span></p>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                <span class="badge bg-secondary rounded-pill px-3 py-2 fw-bold">Kadaluarsa</span>
                                <a href="{{ route('admin.members.show', $member->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Detail</a>
                            </div>
                        </div>
                    @endforeach

                    <!-- Membership Baru Bulan Ini -->
                    @foreach($newMembersThisMonth as $member)
                        <div class="notif-item d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 p-3 mb-2 border rounded-4 border-success-subtle" data-notif-category="member">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold text-dark mb-1" style="font-size: 0.92rem;"><i class="fas fa-user-plus text-success me-1"></i> {{ $member->name }} <small class="text-muted fw-normal">({{ $member->member_code }})</small></h6>
                                <p class="mb-0 small text-muted">Terdaftar: {{ $member->created_at->translatedFormat('d M Y') }}</p>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                <span class="badge badge-aktif rounded-pill px-3 py-2 fw-bold">Member Baru</span>
                                <a href="{{ route('admin.members.show', $member->id) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">Lihat</a>
                            </div>
                        </div>
                    @endforeach

                    <div id="notif-empty-filter" class="text-center py-5 d-none">
                        <i class="fas fa-filter text-muted fs-2 mb-3 opacity-25"></i>
                        <p class="text-muted mb-0">Tidak ada notifikasi pada kategori ini.</p>
                    </div>

                    @if($totalNotif === 0)
                        <div class="text-center py-5">
                            <i class="fas fa-check-circle text-success fs-1 mb-3 opacity-25"></i>
                            <p class="text-muted mb-0">Tidak ada notifikasi mendesak hari ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Top F&B Terlaris -->
    <div class="col-lg-4">
        <div class="dashboard-panel h-100">
            <div class="p-4 pb-2">
                <h6 class="fw-bold text-dark mb-0"><i class="fas fa-award text-brand-orange me-2"></i>Top F&amp;B Terlaris</h6>
            </div>
            <div class="p-4 pt-2">
                <div class="d-flex flex-column gap-2">
                    @forelse($topProducts as $index => $product)
                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded-4 border border-light">
                            <div class="d-flex align-items-center gap-3">
                                <span class="rank-badge {{ $index === 0 ? 'is-top' : 'is-normal' }}">#{{ $index + 1 }}</span>
                                <div>
                                    <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.9rem;">{{ $product->name }}</h6>
                                    <small class="text-muted">{{ ucfirst($product->type) }} &bull; Stok: {{ $product->stock }}</small>
                                </div>
                            </div>
                            <span class="badge bg-white text-brand-orange border rounded-pill px-3 py-1 fw-bold">{{ (int) ($product->total_sold ?? 0) }}x</span>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">Belum ada penjualan produk F&amp;B.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script Inisialisasi Chart.js & Filter Notifikasi -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // FILTER PUSAT NOTIFIKASI
        const filterButtons = document.querySelectorAll('[data-notif-filter]');
        const notifItems = document.querySelectorAll('.notif-item');
        const filterLabel = document.getElementById('notifFilterLabel');
        const emptyFilterEl = document.getElementById('notif-empty-filter');

        filterButtons.forEach((btn) => {
            btn.addEventListener('click', function () {
                const selected = this.getAttribute('data-notif-filter');
                filterButtons.forEach((b) => b.classList.remove('active'));
                this.classList.add('active');

                if (filterLabel) {
                    filterLabel.textContent = selected === 'all' ? 'Semua Status' : this.textContent.trim();
                }

                let visibleCount = 0;
                notifItems.forEach((item) => {
                    const match = selected === 'all' || item.getAttribute('data-notif-category') === selected;
                    item.classList.toggle('d-none', !match);
                    if (match) visibleCount++;
                });

                if (emptyFilterEl && notifItems.length > 0) {
                    emptyFilterEl.classList.toggle('d-none', visibleCount > 0);
                }
            });
        });

        // HELPER FORMAT RUPIAH
        const formatRupiah = (value) => 'Rp ' + Number(value || 0).toLocaleString('id-ID');
        const formatAxisRupiah = (value) => {
            const num = Number(value || 0);
            if (num >= 1000000) return 'Rp ' + (num / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' jt';
            if (num >= 1000) return 'Rp ' + Math.round(num / 1000).toLocaleString('id-ID') + ' rb';
            return 'Rp ' + num;
        };

        // CHART VISITS
        const ctxVisit = document.getElementById('visitChart').getContext('2d');
        new Chart(ctxVisit, {
            type: 'line',
            data: {
                labels: {!! json_encode($visitLabels) !!},
                datasets: [{
                    label: 'Kunjungan',
                    data: {!! json_encode($visitData) !!},
                    borderColor: '#198754',
                    backgroundColor: 'rgba(25, 135, 84, 0.08)',
                    borderWidth: 2.5,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#198754',
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    fill: true,
                    tension: 0.35
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ' ' + ctx.parsed.y + ' kunjungan'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { maxTicksLimit: 10 }
                    }
                }
            }
        });

        // CHART REVENUE
        const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctxRevenue, {
            type: 'bar',
            data: {
                labels: {!! json_encode($revenueLabels) !!},
                datasets: [{
                    label: 'Pendapatan',
                    data: {!! json_encode($revenueData) !!},
                    backgroundColor: '#f26822',
                    borderRadius: 8,
                    maxBarThickness: 38
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ' ' + formatRupiah(ctx.parsed.y)
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (value) => formatAxisRupiah(value)
                        },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endsection
