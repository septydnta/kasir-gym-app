@extends('layouts.kasir')

@section('content')
<style>
    .text-brand-orange { color: #f26822 !important; }
    .bg-brand-orange { background: linear-gradient(135deg, #f26822 0%, #ff9259 100%) !important; }
    .bg-brand-orange-subtle { background-color: rgba(242, 104, 34, 0.1) !important; }

    .btn-brand-orange { background-color: #f26822; color: white; border: none; transition: all 0.3s ease; }
    .btn-brand-orange:hover { background-color: #d95a1c; color: white; box-shadow: 0 4px 12px rgba(242, 104, 34, 0.2); }

    .btn-outline-brand-orange { border: 1.5px solid #f26822; color: #f26822; background: transparent; transition: all 0.3s ease; }
    .btn-outline-brand-orange:hover { background-color: #f26822; color: white; }

    .custom-card { background: #ffffff; border: 1px solid #eef0f2; border-radius: 16px; padding: 1.5rem; }

    .member-info-box { background-color: rgba(242, 104, 34, 0.05); border-radius: 12px; padding: 1.25rem; }

    .avatar-circle { width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.1rem; }

    .stat-box { background-color: #fcfbfa; border: 1px solid #f1f1ee; border-radius: 12px; padding: 1rem; height: 100%; display: flex; flex-direction: column; justify-content: center; }
    .stat-label { font-size: 0.75rem; color: #6b7280; font-weight: 600; margin-bottom: 0.3rem; }
    .stat-value { font-size: 1.1rem; font-weight: 700; color: #111827; }

    .list-item-row { border-bottom: 1px solid #f4f5f7; padding: 0.85rem 0; }
    .list-item-row:last-child { border-bottom: none; padding-bottom: 0; }

    .search-input:focus { box-shadow: none; border-color: #f26822; }

    /* CSS Untuk Empty State */
    .empty-state-box {
        border: 2px dashed #e2e8f0;
        border-radius: 16px;
        padding: 3rem 1rem;
        text-align: center;
        background-color: #f8fafc;
    }
</style>

<div class="container-fluid py-2">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0 text-dark"><i class="fas fa-qrcode text-brand-orange me-2"></i> Terminal Absensi</h4>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center border-0 shadow-sm rounded-4 mb-4 p-3">
            <i class="fas fa-check-circle fs-4 me-3"></i>
            <div class="fw-medium">{{ session('success') }}</div>
        </div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 p-3" style="background-color: #fff8e1; border-left: 4px solid #f59e0b !important;">
            <div class="d-flex align-items-start gap-3 flex-wrap">
                <i class="fas fa-exclamation-triangle text-warning fs-4 mt-1 flex-shrink-0"></i>
                <div class="flex-grow-1">
                    <div class="fw-semibold text-dark mb-2">{{ session('warning') }}</div>
                    @if(session('expired_member_id'))
                        <a href="{{ route('kasir.pos.index', ['auto_member_id' => session('expired_member_id')]) }}"
                           class="btn btn-sm fw-bold rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2"
                           style="background: linear-gradient(135deg, #f26822 0%, #ff9259 100%); color: white; border: none; box-shadow: 0 3px 10px rgba(242,104,34,0.3); font-size: 0.82rem; letter-spacing: 0.3px;">
                            <i class="fas fa-sync-alt"></i>
                            Perpanjang Membership Sekarang
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger d-flex align-items-center border-0 shadow-sm rounded-4 mb-4 p-3">
            <i class="fas fa-times-circle fs-4 me-3"></i>
            <div class="fw-medium">{{ session('error') }}</div>
        </div>
    @endif

    <div class="row g-4">
        <!-- ===================================== -->
        <!-- KOLOM KIRI: FORM & PROFIL MEMBER      -->
        <!-- ===================================== -->
        <div class="col-lg-5">
            <div class="custom-card shadow-sm">
                <h6 class="fw-bold text-dark mb-3 d-flex align-items-center">
                    <i class="fas fa-search text-brand-orange me-2"></i> Cari Member
                </h6>

                <!-- 1. FORM PENCARIAN (Metode GET) -->
                <form action="{{ route('kasir.attendance.index') }}" method="GET">
                    <div class="input-group mb-4 shadow-sm rounded-3 overflow-hidden border">
                        <input type="text" name="search_code" value="{{ request('search_code') }}" class="form-control border-0 p-3 fw-bold search-input text-dark" placeholder="Ketik Nama, ID, atau Instagram..." style="font-size: 1.1rem;" required autofocus autocomplete="off">
                        <button type="submit" class="btn bg-white border-0 px-4">
                            <i class="fas fa-search text-muted"></i>
                        </button>
                    </div>
                </form>

                <!-- 2. TAMPILAN JIKA MEMBER DITEMUKAN -->
                @if($searchedMember)
                    <div class="member-info-box mb-4 d-flex align-items-center gap-3">
                        @php
                            $words = explode(' ', $searchedMember->name);
                            $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                        @endphp
                        <div class="avatar-circle bg-brand-orange text-white shadow-sm">{{ $initials }}</div>
                        <div>
                            <h6 class="mb-0 fw-bold text-dark" style="font-size: 1.05rem;">{{ $searchedMember->name }}</h6>
                            <small class="text-muted fw-bold" style="font-size: 0.8rem;">{{ $searchedMember->member_code }}</small>
                            <div class="mt-1">
                                <span class="badge bg-brand-orange text-white rounded-pill px-3 py-1 fw-medium shadow-sm" style="font-size: 0.7rem;">
                                    <i class="fas fa-star me-1"></i> Member {{ ucfirst($searchedMember->status == 'harian' ? 'Harian' : 'Bulanan') }}
                                </span>
                                @if(str_starts_with($searchedMember->member_code, 'MEM-'))
                                    <span class="badge bg-info text-white rounded-pill px-3 py-1 fw-medium shadow-sm ms-1" style="font-size: 0.7rem;">
                                        <i class="fas fa-sync-alt me-1"></i> Perpanjangan: {{ $searchedMember->renewal_count }}x
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-label">Status Anggota</div>
                                @if($searchedMember->status == 'aktif')
                                    <div class="stat-value text-success"><i class="fas fa-check me-1"></i> Aktif</div>
                                @else
                                    <div class="stat-value text-danger"><i class="fas fa-times me-1"></i> Tidak Aktif</div>
                                @endif
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-label">Paket Expired</div>
                                <div class="stat-value" style="font-size: 0.9rem;">
                                    @if($activeUntil)
                                        <span class="{{ $isPackageActive ? 'text-dark' : 'text-danger' }}">
                                            {{ \Carbon\Carbon::parse($activeUntil)->format('d M Y') }}
                                        </span>
                                    @else
                                        <span class="text-muted">Belum Ada</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-label">Total Kunjungan</div>
                                <div class="stat-value">{{ $searchedMember->attendances->count() }}x</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-label">Kunjungan Bulan Ini</div>
                                <div class="stat-value">{{ $kunjunganBulanIni }}x</div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. FORM CHECK-IN (Metode POST) -->
                    <form action="{{ route('kasir.attendance.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="member_code" value="{{ $searchedMember->member_code }}">
                        <button type="submit" class="btn btn-outline-brand-orange w-100 rounded-pill py-3 fw-bold d-flex align-items-center justify-content-center gap-2">
                            <i class="far fa-check-circle fs-5"></i> Check-in Sekarang
                        </button>
                    </form>

                <!-- 4. TAMPILAN KOSONG (SEBELUM DICARI) -->
                @else
                    <div class="empty-state-box mt-4">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3 text-brand-orange" style="width: 70px; height: 70px;">
                            <i class="fas fa-id-card fs-2"></i>
                        </div>
                        <h6 class="fw-bold text-dark">Data Member Kosong</h6>
                        <p class="text-muted small mb-0 px-3">Silakan pindai kartu atau ketik ID/4 digit nomor HP pada kolom pencarian di atas untuk memuat profil member.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- ===================================== -->
        <!-- KOLOM KANAN: RIWAYAT & CHECK-IN HARI INI -->
        <!-- ===================================== -->
        <div class="col-lg-7">

            <!-- 5 Kunjungan Terakhir (Dinamis Sesuai Hasil Pencarian) -->
            <div class="custom-card shadow-sm mb-4">
                <h6 class="fw-bold text-dark mb-3 d-flex align-items-center" style="font-size: 1.05rem;">
                    <i class="fas fa-history text-brand-orange me-2"></i> 5 Kunjungan Terakhir Member
                </h6>

                @if($searchedMember)
                    <div class="px-1">
                        @forelse($memberHistory as $history)
                        <div class="d-flex justify-content-between align-items-center list-item-row">
                            <span class="text-dark fw-medium" style="font-size: 0.95rem;">
                                {{ \Carbon\Carbon::parse($history->check_in_time)->translatedFormat('l, d M Y') }}
                            </span>
                            <span class="text-dark fw-bold" style="font-size: 0.95rem;">
                                {{ \Carbon\Carbon::parse($history->check_in_time)->format('H:i') }}
                            </span>
                        </div>
                        @empty
                        <div class="text-center py-3 text-muted">
                            <i class="fas fa-info-circle mb-2 fs-5 opacity-50"></i>
                            <p class="mb-0 small">Belum ada riwayat kunjungan sebelumnya.</p>
                        </div>
                        @endforelse
                    </div>
                @else
                    <div class="text-center py-4 text-muted border rounded-3 bg-light">
                        <p class="mb-0 small">Cari member terlebih dahulu untuk melihat riwayat kunjungannya.</p>
                    </div>
                @endif
            </div>

            <!-- Card Check-in Hari Ini (Dinamis) -->
            <div class="custom-card shadow-sm">
                <h6 class="fw-bold text-dark mb-3 d-flex align-items-center" style="font-size: 1.05rem;">
                    <i class="far fa-clock text-brand-orange me-2"></i> Check-in Global Hari Ini ({{ $todayAttendances->count() }})
                </h6>
                <div class="px-1">
                    @forelse($todayAttendances as $absen)
                    <div class="d-flex justify-content-between align-items-center list-item-row">
                        <div class="d-flex align-items-center gap-3">
                            @php
                                $words = explode(' ', $absen->member->name);
                                $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                            @endphp
                            <div class="avatar-circle bg-brand-orange-subtle text-brand-orange" style="width: 42px; height: 42px; font-size: 0.95rem;">
                                {{ $initials }}
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.95rem;">{{ $absen->member->name }}</h6>
                                <small class="text-muted fw-bold" style="font-size: 0.75rem;">{{ $absen->member->member_code }}</small>
                            </div>
                        </div>
                        <div class="text-dark fw-bold" style="font-size: 0.95rem;">
                            {{ \Carbon\Carbon::parse($absen->check_in_time)->format('H:i') }}
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                            <i class="fas fa-clipboard-list fs-5"></i>
                        </div>
                        <p class="mb-0 small fw-medium">Belum ada aktivitas absensi hari ini.</p>
                    </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
