@extends('layouts.admin')

@section('content')
<style>
    /* Custom Theme Styles */
    .text-brand-orange { color: #f26822 !important; }
    .bg-brand-orange { background: linear-gradient(135deg, #f26822 0%, #ff9259 100%) !important; }
    .card-modern { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }

    /* Stat Cards Hover Effect */
    .stat-card { border-radius: 16px; padding: 20px; transition: 0.3s; border: 1px solid #edf1f5; }
    .stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.08); border-color: #f26822; }

    /* Custom Scrollbar untuk Tabel Riwayat */
    .table-scroll { max-height: 400px; overflow-y: auto; padding-right: 5px; }
    .table-scroll::-webkit-scrollbar { width: 6px; }
    .table-scroll::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
    .table-scroll::-webkit-scrollbar-thumb { background: #d4d4d4; border-radius: 10px; }
    .table-scroll::-webkit-scrollbar-thumb:hover { background: #f26822; }
</style>

<div class="container-fluid py-3">

    <div class="mb-4">
        <a href="{{ route('admin.members.index') }}" class="btn btn-light border rounded-pill px-4 shadow-sm text-muted fw-medium">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Data Pelanggan
        </a>
    </div>

    @php
        // Cek status paket terakhir pelanggan
        $latestTx = $member->membershipTransactions->first();
        $isActive = $latestTx && \Carbon\Carbon::parse($latestTx->active_until)->isFuture();
    @endphp

    <div class="card card-modern p-4 mb-4 bg-brand-orange text-white shadow">
        <div class="row align-items-center">
            <div class="col-md-8 d-flex align-items-center gap-4">
                <div class="bg-white text-brand-orange rounded-circle d-flex justify-content-center align-items-center shadow-sm" style="width: 85px; height: 85px; font-size: 38px;">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-1">
                        {{ $member->name }}
                        @if($isActive)
                            <i class="fas fa-check-circle text-white ms-2 fs-5" title="Paket Aktif" data-bs-toggle="tooltip"></i>
                        @endif
                    </h3>
                    <h6 class="mb-2 text-white-50">
                        <i class="fas fa-id-card me-1"></i> {{ $member->member_code }} &nbsp;|&nbsp;
                        <i class="fab fa-instagram me-1"></i> {{ $member->instagram }} &nbsp;|&nbsp;
                        {{ $member->age }} Tahun
                    </h6>

                    @if($isActive)
                        <span class="badge bg-white text-brand-orange rounded-pill px-3 py-1 shadow-sm mt-1">
                            <i class="fas fa-star me-1"></i> {{ $latestTx->package->name }} (S/d: {{ \Carbon\Carbon::parse($latestTx->active_until)->translatedFormat('d M Y') }})
                        </span>
                    @endif
                </div>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <span class="d-block small text-white-50 fw-medium text-uppercase mb-1">Status Keanggotaan</span>
                <span class="badge bg-white {{ $member->status == 'aktif' ? 'text-success' : 'text-danger' }} rounded-pill px-4 py-2 fs-6 shadow-sm">
                    {{ strtoupper($member->status) }}
                </span>
            </div>
        </div>
    </div>

    @if(session('activation_code'))
    <div class="alert alert-success border-2 shadow-sm rounded-4 p-4 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-size: 24px;">
                <i class="fas fa-key"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-1">Kode Aktivasi Aplikasi Mobile Berhasil Dibuat</h5>
                <p class="mb-0 text-muted small">Berikan kode di bawah ini kepada member untuk aktivasi pertama kali di aplikasi mobile Hasya Gym.</p>
            </div>
        </div>
        <hr class="my-3">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <span class="text-muted small d-block">KODE AKTIVASI (BERLAKU 24 JAM):</span>
                <span class="display-6 fw-bold text-success font-monospace" style="letter-spacing: 3px;">{{ session('activation_code') }}</span>
            </div>
            <div class="text-end">
                <span class="badge bg-danger rounded-pill px-3 py-2"><i class="fas fa-clock me-1"></i> Berlaku s/d: {{ session('activation_expires_at') }}</span>
                <div class="small text-muted mt-1">Kode ini hanya ditampilkan sekali.</div>
            </div>
        </div>
    </div>
    @endif

    <div class="card card-modern p-3 mb-4 bg-white border">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; font-size: 20px;">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0">Akses Aplikasi Mobile Member</h6>
                    <div class="small text-muted">
                        @if($member->password)
                            <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="fas fa-check-circle me-1"></i> Akun Sudah Aktif (PIN Terpasang)</span>
                        @elseif($member->activation_code && $member->activation_code_expires_at && $member->activation_code_expires_at->isFuture())
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle"><i class="fas fa-hourglass-half me-1"></i> Menunggu Aktivasi (Kode aktif s/d {{ $member->activation_code_expires_at->format('d/m/Y H:i') }})</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle"><i class="fas fa-times-circle me-1"></i> Belum Aktivasi</span>
                        @endif
                    </div>
                </div>
            </div>
            <form action="{{ route('admin.members.activation-code', $member->id) }}" method="POST" onsubmit="return confirm('Buat {{ $member->password ? 'kode aktivasi baru (akan mereset PIN yang ada)' : 'kode aktivasi sekali pakai' }} untuk member ini?');">
                @csrf
                <button type="submit" class="btn btn-outline-primary rounded-pill px-4 fw-medium shadow-sm">
                    <i class="fas fa-key me-2"></i> {{ $member->password ? 'Buat Ulang Kode Aktivasi' : 'Buat Kode Aktivasi' }}
                </button>
            </form>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card stat-card bg-white h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="text-muted small fw-bold text-uppercase">Total Kunjungan Gym</div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                        <i class="fas fa-walking"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-dark mb-0">{{ $totalKunjungan }} <span class="fs-6 text-muted fw-normal">Kali Hadir</span></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card bg-white h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="text-muted small fw-bold text-uppercase">Perpanjangan Paket</div>
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-dark mb-0">{{ $member->renewal_count ?? 0 }} <span class="fs-6 text-muted fw-normal">Kali</span></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card bg-white h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="text-muted small fw-bold text-uppercase">Total Transaksi Masuk</div>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-brand-orange mb-0">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card card-modern h-100 p-3">
                <h6 class="fw-bold text-dark mb-3 px-2 border-bottom pb-2">
                    <i class="fas fa-calendar-check text-success me-2"></i> Riwayat Absensi Terakhir
                </h6>
                <div class="table-responsive table-scroll">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="text-center" width="15%">Ke-</th>
                                <th>Hari, Tanggal</th>
                                <th class="text-end pe-3">Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($member->attendances as $index => $absen)
                            <tr>
                                <td class="text-muted text-center fw-bold">#{{ $totalKunjungan - $index }}</td>
                                <td class="fw-medium text-dark">{{ \Carbon\Carbon::parse($absen->check_in_time)->translatedFormat('l, d F Y') }}</td>
                                <td class="text-end pe-3">
                                    <span class="badge bg-light text-dark border px-3 py-2"><i class="far fa-clock me-1 text-muted"></i> {{ \Carbon\Carbon::parse($absen->check_in_time)->format('H:i') }} WIB</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-5">
                                    <i class="fas fa-walking fs-3 mb-2 d-block opacity-25"></i>
                                    Belum ada riwayat kunjungan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-modern h-100 p-3">
                <h6 class="fw-bold text-dark mb-3 px-2 border-bottom pb-2">
                    <i class="fas fa-id-card-alt text-primary me-2"></i> Riwayat Transaksi Membership
                </h6>
                <div class="table-responsive table-scroll">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="ps-3">Nama Paket</th>
                                <th class="text-end pe-3">Masa Aktif S/d</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($member->membershipTransactions as $trx)
                            @php
                                $isThisActive = \Carbon\Carbon::parse($trx->active_until)->isFuture();
                            @endphp
                            <tr>
                                <td class="ps-3">
                                    <h6 class="fw-bold mb-0 text-dark">{{ $trx->package->name ?? 'Paket Terhapus' }}</h6>
                                    <small class="text-muted">Dibeli: {{ \Carbon\Carbon::parse($trx->created_at)->translatedFormat('d M Y') }}</small>
                                </td>
                                <td class="text-end pe-3">
                                    @if($isThisActive)
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-3 py-2 rounded-pill fw-medium">
                                            {{ \Carbon\Carbon::parse($trx->active_until)->translatedFormat('d M Y') }}
                                        </span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-3 py-2 rounded-pill fw-medium">
                                            {{ \Carbon\Carbon::parse($trx->active_until)->translatedFormat('d M Y') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-5">
                                    <i class="fas fa-receipt fs-3 mb-2 d-block opacity-25"></i>
                                    Belum pernah membeli paket latihan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });
</script>
@endsection
