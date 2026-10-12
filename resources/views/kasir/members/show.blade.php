@extends('layouts.kasir')

@section('content')
<style>
    .text-brand-orange { color: #f26822 !important; }
    .bg-brand-orange { background: linear-gradient(135deg, #f26822 0%, #ff9259 100%) !important; }
    .card-modern { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }
    .stat-card { border-radius: 16px; padding: 20px; text-align: center; }
</style>

<div class="row mt-3">
    <div class="col-12 mb-3">
        <a href="{{ route('kasir.members.index') }}" class="btn btn-light border rounded-pill px-4 shadow-sm text-muted fw-medium">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Pencarian
        </a>
    </div>

    <!-- Header Profil -->
    <div class="col-12 mb-4">
        <div class="card card-modern p-4 bg-brand-orange text-white">
            <div class="d-flex align-items-center gap-4">
                <div class="bg-white text-brand-orange rounded-circle d-flex justify-content-center align-items-center shadow" style="width: 70px; height: 70px; font-size: 30px;">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-1">{{ $member->name }}</h3>
                    <h6 class="mb-0 text-white-50"><i class="fas fa-id-card me-1"></i> {{ $member->member_code }} &nbsp;|&nbsp; <i class="fab fa-instagram me-1"></i> {{ $member->instagram }}</h6>
                </div>
            </div>
        </div>
    </div>

    @if(session('activation_code'))
    <div class="col-12 mb-4">
        <div class="alert alert-success border-2 shadow-sm rounded-4 p-4">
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
    </div>
    @endif

    <div class="col-12 mb-4">
        <div class="card card-modern p-3 bg-white border">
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
                <form action="{{ route('kasir.members.activation-code', $member->id) }}" method="POST" onsubmit="return confirm('Buat {{ $member->password ? 'kode aktivasi baru (akan mereset PIN yang ada)' : 'kode aktivasi sekali pakai' }} untuk member ini?');">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary rounded-pill px-4 fw-medium shadow-sm">
                        <i class="fas fa-key me-2"></i> {{ $member->password ? 'Buat Ulang Kode Aktivasi' : 'Buat Kode Aktivasi' }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kotak Statistik Kunjungan -->
    <div class="col-md-6 mb-4">
        <div class="card stat-card bg-white border border-light shadow-sm h-100">
            <h5 class="text-muted fw-bold text-uppercase mb-2">Total Kunjungan Keseluruhan</h5>
            <h1 class="fw-bold text-dark display-4 mb-0">{{ $totalKunjungan }} <span class="fs-5 text-muted fw-normal">Kali Hadir</span></h1>
            @if($member->renewal_count > 0)
                <p class="text-success small mt-2 fw-medium"><i class="fas fa-star"></i> Member ini telah memperpanjang paket sebanyak {{ $member->renewal_count }} kali.</p>
            @endif
        </div>
    </div>

    <!-- Status Paket Saat Ini -->
    <div class="col-md-6 mb-4">
        @php
            $latestTx = $member->membershipTransactions->first();
            $isActive = $latestTx && \Carbon\Carbon::parse($latestTx->active_until)->isFuture();
        @endphp

        <div class="card stat-card border border-light shadow-sm h-100 {{ $isActive ? 'bg-success bg-opacity-10' : 'bg-danger bg-opacity-10' }} d-flex flex-column justify-content-between">
            <div>
                <h5 class="text-muted fw-bold text-uppercase mb-2" style="font-size: 0.85rem;">Status Paket Terakhir</h5>
                @if($latestTx)
                    <h3 class="fw-bold {{ $isActive ? 'text-success' : 'text-danger' }} mb-1">{{ $latestTx->package->name ?? 'Paket F&B/Lainnya' }}</h3>
                    <p class="mb-2 fw-medium {{ $isActive ? 'text-dark' : 'text-danger' }}" style="font-size: 0.9rem;">
                        Masa Aktif s/d: {{ \Carbon\Carbon::parse($latestTx->active_until)->translatedFormat('d F Y') }}
                    </p>
                    @if(!$isActive)
                        <div class="badge bg-danger mb-3 px-3 py-2 rounded-pill">PAKET TELAH HABIS</div>
                    @endif
                @else
                    <h4 class="text-muted mt-2 mb-3" style="font-size: 1.1rem;">Belum memiliki paket</h4>
                @endif
            </div>

            @if(str_starts_with($member->member_code, 'MEM-'))
            <div class="mt-2">
                <a href="{{ route('kasir.pos.index', ['auto_member_id' => $member->id, 'auto_package_id' => $latestTx ? $latestTx->package_id : '']) }}" 
                   class="btn w-100 py-2 rounded-pill fw-bold shadow-sm text-white" 
                   style="background-color: #f26822; transition: all 0.3s/ease; border: none; font-size: 0.9rem;"
                   onmouseover="this.style.backgroundColor='#d95a1c'; this.style.transform='translateY(-1px)';" 
                   onmouseout="this.style.backgroundColor='#f26822'; this.style.transform='none';">
                    <i class="fas fa-sync-alt me-2"></i> Proses Perpanjangan
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- ===================================== -->
        <!-- PANEL REKOMENDASI SPK (KHUSUS KASIR)  -->
        <!-- ===================================== -->
        <div class="col-12 mb-4">
            <div class="card stat-card border border-light shadow-sm" style="background: linear-gradient(to right, #ffffff, #fff8f5);">
                <div class="row align-items-center">
                    <div class="col-md-8 text-start">
                        <h6 class="text-muted fw-bold text-uppercase mb-2"><i class="fas fa-robot me-1"></i> Analisis Sistem Loyalitas (Metode SAW)</h6>

                        @if($member->status != 'aktif')
                            <h4 class="fw-bold text-muted mb-1">Pelanggan Tidak Aktif</h4>
                            <p class="text-muted mb-0">Sistem SPK hanya menilai member yang statusnya masih aktif.</p>
                        @elseif($memberRank > 0 && $memberRank <= 3)
                            <h3 class="fw-bold text-warning mb-1" style="text-shadow: 0 1px 2px rgba(0,0,0,0.1);">
                                <i class="fas fa-trophy fs-4 me-2"></i> Peringkat {{ $memberRank }} Terbaik!
                            </h3>
                            <p class="text-success fw-medium mb-0">Pelanggan ini merupakan salah satu member paling loyal dan <strong>berhak mendapatkan Promo / Reward Khusus!</strong></p>
                        @else
                            <h4 class="fw-bold text-dark mb-1">Peringkat {{ $memberRank }} (Pelanggan Reguler)</h4>
                            <p class="text-muted mb-0">Pelanggan belum masuk ke dalam 3 besar tingkat loyalitas. Tawarkan promo perpanjangan untuk meningkatkan peringkatnya.</p>
                        @endif
                    </div>

                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <div class="d-inline-block bg-white border rounded-4 p-3 shadow-sm text-center">
                            <small class="d-block text-muted fw-bold text-uppercase mb-1">Nilai Preferensi (V)</small>
                            <h2 class="fw-bold text-brand-orange mb-0">{{ number_format($memberScore, 4) }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- Tabel Riwayat Kehadiran & Transaksi -->
    <div class="col-lg-6 mb-4">
        <div class="card card-modern p-4 shadow-sm h-100">
            <h5 class="fw-bold text-dark mb-4 border-bottom pb-2"><i class="fas fa-history text-muted me-2"></i> Log Kunjungan</h5>
            <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                <table class="table table-hover align-middle">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th class="ps-3">Kunjungan Ke-</th>
                            <th>Hari & Tanggal</th>
                            <th class="text-end pe-4">Jam Check-In</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($member->attendances as $index => $absen)
                        <tr>
                            <td class="ps-3 fw-bold text-brand-orange"># {{ $totalKunjungan - $index }}</td>
                            <td class="fw-medium text-dark">{{ \Carbon\Carbon::parse($absen->check_in_time)->translatedFormat('l, d F Y') }}</td>
                            <td class="text-end pe-4"><span class="badge bg-light text-dark border px-3 py-2">{{ \Carbon\Carbon::parse($absen->check_in_time)->format('H:i') }} WIB</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center py-4 text-muted">Belum ada riwayat kehadiran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card card-modern p-4 shadow-sm h-100">
            <h5 class="fw-bold text-dark mb-4 border-bottom pb-2"><i class="fas fa-id-card-alt text-muted me-2"></i> Riwayat Transaksi Membership</h5>
            <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                <table class="table table-hover align-middle">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th class="ps-3">Nama Paket</th>
                            <th class="text-end pe-4">Masa Aktif S/d</th>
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
                            <td class="text-end pe-4">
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
                            <td colspan="2" class="text-center py-4 text-muted">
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
@endsection
