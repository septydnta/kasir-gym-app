@extends('layouts.admin')

@section('content')
<style>
    .text-brand-orange { color: #f26822 !important; }
    .bg-brand-orange { background: linear-gradient(135deg, #f26822 0%, #ff9259 100%) !important; }
    .kpi-card { border: none; border-radius: 16px; transition: 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #edf1f5; }
    .kpi-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.08); border-color: #f26822; }
    .kpi-icon { width: 55px; height: 55px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
    .chart-container { position: relative; height: 300px; width: 100%; }

    /* Custom Scrollbar for Alert Box */
    .alert-scroll { max-height: 450px; overflow-y: auto; padding-right: 5px; }
    .alert-scroll::-webkit-scrollbar { width: 5px; }
    .alert-scroll::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
    .alert-scroll::-webkit-scrollbar-thumb { background: #d4d4d4; border-radius: 10px; }

    .list-group-item { border-color: #edf1f5; padding: 12px 15px; }
    .badge-aktif { background-color: rgba(25, 135, 84, 0.1); color: #198754; }
    .badge-warning { background-color: rgba(255, 193, 7, 0.1); color: #ffc107; }
    .badge-danger { background-color: rgba(220, 53, 69, 0.1); color: #dc3545; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">Dashboard Operasional</h3>
        <span class="text-muted small">Ringkasan performa Hasya Gym periode {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</span>
    </div>
    <div>
        <div class="bg-white border rounded-pill px-4 py-2 shadow-sm text-dark fw-bold">
            <i class="far fa-calendar-alt text-brand-orange me-2"></i> {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
        </div>
    </div>
</div>

<!-- ======================= -->
<!-- 1. KARTU METRIK KPI     -->
<!-- ======================= -->
<div class="row g-4 mb-4">
    <!-- Member Aktif & Kuota -->
    <div class="col-md-6 col-lg-3">
        <div class="card kpi-card bg-white h-100 p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <p class="text-muted small fw-bold mb-0 text-uppercase">Member Bulanan</p>
                <span class="badge bg-primary bg-opacity-10 text-primary" style="font-size: 0.7rem;">Maks {{ $quotaMax }}</span>
            </div>
            <h3 class="fw-bold text-dark mb-1">{{ $quotaFilled }} <span class="text-muted fs-6 fw-normal">/ {{ $quotaMax }}</span></h3>
            <div class="progress mt-2 mb-1" style="height: 6px;">
                <div class="progress-bar {{ $quotaPercentage > 90 ? 'bg-danger' : 'bg-primary' }}" style="width: {{ $quotaPercentage }}%"></div>
            </div>
            <small class="text-muted" style="font-size: 0.7rem;">Kuota Terisi: <strong>{{ $quotaPercentage }}%</strong></small>
        </div>
    </div>

    <!-- Breakdown Kategori -->
    <div class="col-md-6 col-lg-3">
        <div class="card kpi-card bg-white h-100 p-3 d-flex flex-column justify-content-center">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-primary" style="width: 10px; height: 10px;"></div>
                    <span class="text-muted small fw-bold text-uppercase">Umum</span>
                </div>
                <h5 class="fw-bold text-dark mb-0">{{ $totalUmum }}</h5>
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-info" style="width: 10px; height: 10px;"></div>
                    <span class="text-muted small fw-bold text-uppercase">Pelajar/Lansia</span>
                </div>
                <h5 class="fw-bold text-dark mb-0">{{ $totalPelajarLansia }}</h5>
            </div>
        </div>
    </div>

    <!-- Tiket Harian -->
    <div class="col-md-6 col-lg-3">
        <div class="card kpi-card bg-white h-100 p-3">
            <div class="d-flex align-items-center h-100">
                <div class="kpi-icon bg-success bg-opacity-10 text-success me-3">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <div>
                    <p class="text-muted small fw-bold mb-0 text-uppercase">Tiket Harian Terjual</p>
                    <h3 class="fw-bold text-dark mb-0">{{ $monthlyHarianTickets }} <span class="text-muted fs-6 fw-normal">Tiket</span></h3>
                    <small class="text-muted" style="font-size: 0.7rem;">Bulan Ini</small>
                </div>
            </div>
        </div>
    </div>

    <!-- PENDAPATAN BULAN INI -->
    <div class="col-md-6 col-lg-3">
        <div class="card kpi-card bg-brand-orange text-white h-100 p-3" style="border: none;">
            <div class="d-flex align-items-center h-100">
                <div class="kpi-icon bg-white text-brand-orange me-3 shadow-sm">
                    <i class="fas fa-wallet"></i>
                </div>
                <div>
                    <p class="text-white-50 small fw-bold mb-0 text-uppercase">Total Omzet</p>
                    <h4 class="fw-bold text-white mb-0">Rp {{ number_format($monthlyTotalRevenue, 0, ',', '.') }}</h4>
                    <small class="text-white-50" style="font-size: 0.7rem;">Membership & F&B</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ======================= -->
<!-- MANAJEMEN SLOT MEMBER   -->
<!-- ======================= -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card kpi-card bg-white p-4">
            <h6 class="fw-bold text-dark border-bottom pb-3 mb-4"><i class="fas fa-users-cog text-brand-orange me-2"></i> Manajemen Slot Member (Kapasitas: {{ $quotaMax }})</h6>
            <div class="row text-center g-3">
                <div class="col-md-2 col-6">
                    <div class="p-3 border rounded-4 bg-light">
                        <small class="text-muted fw-bold d-block text-uppercase mb-1" style="font-size: 0.7rem;">Total Slot</small>
                        <h4 class="fw-black text-dark mb-0">{{ $quotaMax }}</h4>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="p-3 border rounded-4 bg-primary bg-opacity-10 border-primary-subtle">
                        <small class="text-primary fw-bold d-block text-uppercase mb-1" style="font-size: 0.7rem;">Slot Terpakai</small>
                        <h4 class="fw-black text-primary mb-0">{{ $quotaFilled }}</h4>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="p-3 border rounded-4 bg-success bg-opacity-10 border-success-subtle">
                        <small class="text-success fw-bold d-block text-uppercase mb-1" style="font-size: 0.7rem;">Slot Tersedia</small>
                        <h4 class="fw-black text-success mb-0">{{ $quotaAvailable }}</h4>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="p-3 border rounded-4">
                        <span class="badge bg-success mb-2"><i class="fas fa-check-circle me-1"></i> Aktif</span>
                        <h4 class="fw-bold text-dark mb-0">{{ $countAktif }}</h4>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="p-3 border rounded-4">
                        <span class="badge bg-warning text-dark mb-2"><i class="fas fa-clock me-1"></i> Masa Tenggang</span>
                        <h4 class="fw-bold text-dark mb-0">{{ $countGrace }}</h4>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="p-3 border rounded-4">
                        <span class="badge bg-danger mb-2"><i class="fas fa-times-circle me-1"></i> Nonaktif</span>
                        <h4 class="fw-bold text-dark mb-0">{{ $countNonaktif }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Penjualan Harian -->
    <div class="col-lg-3">
        <div class="card kpi-card bg-white p-4 h-100">
            <p class="text-muted small fw-bold mb-1 text-uppercase">Penjualan Hari Ini</p>
            <h2 class="fw-bold text-brand-orange mb-3">Rp {{ number_format($dailySales, 0, ',', '.') }}</h2>
            <hr>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small text-muted">Target Bulanan</span>
                <span class="small fw-bold">85%</span>
            </div>
            <div class="progress" style="height: 8px;">
                <div class="progress-bar bg-brand-orange" role="progressbar" style="width: 85%"></div>
            </div>
        </div>
    </div>

    <!-- Grafik Tren Harian -->
    <div class="col-lg-5">
        <div class="card kpi-card bg-white p-4 h-100">
            <h6 class="fw-bold text-dark mb-4"><i class="fas fa-chart-line text-success me-2"></i> Grafik Kunjungan (30 Hari)</h6>
            <div class="chart-container">
                <canvas id="visitChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Grafik Pendapatan Bulanan -->
    <div class="col-lg-4">
        <div class="card kpi-card bg-white p-4 h-100">
            <h6 class="fw-bold text-dark mb-4"><i class="fas fa-chart-bar text-brand-orange me-2"></i> Grafik Pendapatan Bulanan</h6>
            <div class="chart-container">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- ======================= -->
<!-- 3. AREA WIDGETS PRIORITAS -->
<!-- ======================= -->
<div class="row g-4">
    <!-- Pusat Notifikasi -->
    <div class="col-lg-8">
        <div class="card kpi-card bg-white h-100">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="fas fa-bell text-brand-orange me-2"></i> Pusat Notifikasi</h6>
                <div class="dropdown">
                    <button class="btn btn-sm btn-light rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                        Filter Status <i class="fas fa-chevron-down ms-1"></i>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Semua</a></li>
                        <li><a class="dropdown-item" href="#">Member</a></li>
                        <li><a class="dropdown-item" href="#">Produk</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body p-4 pt-2">
                <div class="alert-scroll">
                    <!-- Produk Expired / Mendekati Expired -->
                    @foreach($expiringProducts as $product)
                        <div class="d-flex align-items-center p-3 mb-3 border rounded-4 {{ \Carbon\Carbon::parse($product->expiry_date)->isPast() ? 'bg-danger bg-opacity-10 border-danger-subtle' : 'bg-warning bg-opacity-10 border-warning-subtle' }}">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold text-dark mb-1"><i class="fas fa-box text-muted me-1"></i> {{ $product->name }}</h6>
                                <p class="mb-0 small text-muted">Kategori: {{ ucfirst($product->type) }} | Expired: <span class="fw-bold {{ \Carbon\Carbon::parse($product->expiry_date)->isPast() ? 'text-danger' : 'text-warning' }}">{{ \Carbon\Carbon::parse($product->expiry_date)->translatedFormat('d M Y') }}</span></p>
                            </div>
                            <span class="badge {{ \Carbon\Carbon::parse($product->expiry_date)->isPast() ? 'bg-danger' : 'bg-warning text-dark' }} rounded-pill px-3 py-2 fw-bold me-3">
                                {{ \Carbon\Carbon::parse($product->expiry_date)->isPast() ? 'Sudah Expired' : 'Mendekati Expired' }}
                            </span>
                            <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Cek Produk</a>
                        </div>
                    @endforeach

                    <!-- Produk Stok Habis / Rendah -->
                    @foreach($lowStockProducts as $product)
                        <div class="d-flex align-items-center p-3 mb-3 border rounded-4 bg-danger bg-opacity-10 border-danger-subtle">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold text-dark mb-1"><i class="fas fa-layer-group text-muted me-1"></i> {{ $product->name }}</h6>
                                <p class="mb-0 small text-danger fw-medium">Peringatan: Stok tersisa {{ $product->stock }} item!</p>
                            </div>
                            <span class="badge bg-danger rounded-pill px-3 py-2 fw-bold me-3">Stok Kritis</span>
                            <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-danger rounded-pill px-3">Restock</a>
                        </div>
                    @endforeach

                    <!-- Membership Akan Berakhir (<= 3 Hari) -->
                    @foreach($expiringSoon as $member)
                        @php $latest = $member->membershipTransactions->first(); @endphp
                        <div class="d-flex align-items-center p-3 mb-3 border rounded-4 bg-light bg-opacity-50">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold text-dark mb-1"><i class="fas fa-user text-muted me-1"></i> {{ $member->name }} <small class="text-muted fw-normal">({{ $member->member_code }})</small></h6>
                                <p class="mb-0 small text-muted">Paket: {{ $latest->package->name }} | Berakhir: <span class="text-warning fw-bold">{{ \Carbon\Carbon::parse($latest->active_until)->translatedFormat('d M Y') }}</span></p>
                            </div>
                            <span class="badge badge-warning rounded-pill px-3 py-2 fw-bold me-3">Akan Berakhir</span>
                            <a href="{{ route('admin.members.show', $member->id) }}" class="btn btn-sm btn-brand-orange rounded-pill px-3">Proses</a>
                        </div>
                    @endforeach

                    <!-- Membership Kadaluarsa -->
                    @foreach($expiredMembers as $member)
                        @php $latest = $member->membershipTransactions->first(); @endphp
                        <div class="d-flex align-items-center p-3 mb-3 border rounded-4 bg-light border-secondary-subtle">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold text-dark mb-1"><i class="fas fa-user-slash text-muted me-1"></i> {{ $member->name }} <small class="text-muted fw-normal">({{ $member->member_code }})</small></h6>
                                <p class="mb-0 small text-muted">Paket: {{ $latest->package->name }} | Habis: <span class="text-danger fw-bold">{{ \Carbon\Carbon::parse($latest->active_until)->translatedFormat('d M Y') }}</span></p>
                            </div>
                            <span class="badge bg-secondary rounded-pill px-3 py-2 fw-bold me-3">Kadaluarsa</span>
                            <a href="{{ route('admin.members.show', $member->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Detail</a>
                        </div>
                    @endforeach

                    <!-- Membership Baru Bulan Ini -->
                    @foreach($newMembersThisMonth as $member)
                        <div class="d-flex align-items-center p-3 mb-3 border rounded-4 border-success-subtle">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold text-dark mb-1"><i class="fas fa-user-plus text-success me-1"></i> {{ $member->name }} <small class="text-muted fw-normal">({{ $member->member_code }})</small></h6>
                                <p class="mb-0 small text-muted">Terdaftar: {{ $member->created_at->translatedFormat('d M Y') }}</p>
                            </div>
                            <span class="badge badge-aktif rounded-pill px-3 py-2 fw-bold me-3">Member Baru</span>
                            <a href="{{ route('admin.members.show', $member->id) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">Lihat</a>
                        </div>
                    @endforeach

                    @if($expiringSoon->isEmpty() && $expiredMembers->isEmpty() && $newMembersThisMonth->isEmpty() && $lowStockProducts->isEmpty() && $expiringProducts->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-check-circle text-success fs-1 mb-3 opacity-25"></i>
                            <p class="text-muted">Tidak ada notifikasi mendesak hari ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Top F&B Terlaris -->
    <div class="col-lg-4">
        <div class="card kpi-card bg-white h-100">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                <h6 class="fw-bold text-dark"><i class="fas fa-award text-warning me-2"></i> Top F&B Terlaris</h6>
            </div>
            <div class="card-body p-4 pt-2">
                <ul class="list-group list-group-flush">
                    @forelse($topProducts as $index => $product)
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center border-bottom-0 mb-2 p-3 bg-light rounded-4">
                            <div class="d-flex align-items-center">
                                <span class="fw-bold text-muted me-3">#{{ $index + 1 }}</span>
                                <div>
                                    <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.9rem;">{{ $product->name }}</h6>
                                    <small class="text-muted">{{ ucfirst($product->type) }} | Stok: {{ $product->stock }}</small>
                                </div>
                            </div>
                            <span class="badge bg-white text-brand-orange border border-warning rounded-pill px-3 py-1 fw-bold">POPULER</span>
                        </li>
                    @empty
                        <li class="list-group-item px-0 text-center text-muted py-5">Belum ada data produk.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Script Inisialisasi Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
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
                    backgroundColor: 'rgba(25, 135, 84, 0.05)',
                    borderWidth: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#198754',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f8f9fa' } },
                    x: { grid: { display: false } }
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
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f8f9fa' } },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>
@endsection
