@extends('layouts.kasir')

@section('title', 'Penjualan Tiket Harian')

@section('content')
    <style>
        /* Tema Oranye */
        .text-brand-orange {
            color: #f26822 !important;
        }

        .bg-brand-orange-subtle {
            background-color: rgba(242, 104, 34, 0.1) !important;
        }

        .harian-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 1.5rem;
            height: 100%;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        }

        .section-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .search-input-group {
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            overflow: hidden;
        }

        .search-input-group input {
            border: none;
            font-weight: 600;
            padding: 0.75rem 1rem;
        }

        /* Box Member */
        .member-box {
            background-color: rgba(242, 104, 34, 0.07);
            border-radius: 12px;
            padding: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 1rem;
            border: 1px solid rgba(242, 104, 34, 0.2);
        }

        .avatar-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            background-color: #f26822;
            color: white;
        }

        /* Progress Bar */
        .progress-custom {
            height: 8px;
            border-radius: 10px;
            background-color: #e2e8f0;
            overflow: hidden;
            margin-top: 0.5rem;
        }

        .progress-custom .progress-bar {
            display: block;
            width: 0;
            height: 100%;
            background-color: #f26822;
            border-radius: 10px;
            transition: width 0.4s ease;
        }

        /* Stats Box */
        .stat-box {
            background-color: #f8fafc;
            border-radius: 12px;
            padding: 1rem;
            flex: 1;
            text-align: center;
            border: 1px solid #f1f5f9;
        }

        /* Tombol */
        .btn-sell {
            border: 1px solid #f26822;
            background: white;
            color: #f26822;
            width: 100%;
            padding: 0.85rem;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.2s;
        }

        .btn-sell:hover {
            background-color: #f26822;
            color: white;
            border-color: #f26822;
        }

        .btn-sell:disabled,
        .btn-sell[disabled] {
            background-color: #f8fafc;
            color: #94a3b8;
            border-color: #e2e8f0;
            cursor: not-allowed;
            box-shadow: none;
        }

        .btn-claim {
            background-color: #f26822;
            color: white;
            width: 100%;
            padding: 0.85rem;
            border-radius: 12px;
            border: none;
            font-weight: 700;
        }

        .btn-new {
            border: 1px solid #cbd5e1;
            background: white;
            width: 100%;
            padding: 0.85rem;
            border-radius: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        /* Alert double check-in */
        .alert-checkin {
            background-color: #fff7ed;
            border: 1.5px solid #fed7aa;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .alert-checkin .alert-icon {
            width: 36px;
            height: 36px;
            min-width: 36px;
            border-radius: 50%;
            background-color: #f26822;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .alert-checkin .alert-title {
            font-weight: 700;
            color: #9a3412;
            font-size: 0.9rem;
            margin-bottom: 0.2rem;
        }

        .alert-checkin .alert-desc {
            font-size: 0.8rem;
            color: #c2410c;
            margin: 0;
        }

        .checkin-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
            border-radius: 999px;
            padding: 0.3rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .checkin-badge-warning {
            background-color: #fef3c7;
            color: #92400e;
            border-color: #fde68a;
        }

        .btn-sell-disabled-info {
            background-color: #fff7ed;
            border: 1.5px solid #fed7aa;
            color: #c2410c;
            width: 100%;
            padding: 0.85rem;
            border-radius: 12px;
            font-weight: 700;
            cursor: not-allowed;
            text-align: center;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
    </style>

    <div class="container-fluid py-2">

        {{-- ===== ALERT SESSION (Error / Success) ===== --}}
        @if (session('error'))
            <div class="alert-checkin mb-3">
                <div class="alert-icon"><i class="fas fa-exclamation"></i></div>
                <div>
                    <div class="alert-title">Gagal Melakukan Check-in</div>
                    <p class="alert-desc">{{ session('error') }}</p>
                </div>
                <button type="button" class="btn-close ms-auto" style="opacity:0.5;"
                    onclick="this.closest('.alert-checkin').style.display='none'"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="d-flex align-items-center gap-2 mb-3 px-3 py-2 rounded-3"
                style="background:#f0fdf4; border:1.5px solid #bbf7d0; color:#15803d; font-weight:600; font-size:0.88rem;">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close ms-auto" style="opacity:0.5;"
                    onclick="this.closest('div').style.display='none'"></button>
            </div>
        @endif
        <div class="row g-4 justify-content-center">
            <!-- Kolom Kiri: Tiket Harian -->
            <div class="col-lg-5">
                <div class="harian-card">
                    <div class="section-title"><i class="fas fa-ticket-alt"></i> Tiket Harian</div>

                    <form action="{{ route('kasir.pos.harian') }}" method="GET">
                        <div class="search-input-group d-flex">
                            <input type="text" name="member_code" value="{{ request('member_code') }}"
                                class="form-control" placeholder="HRN-0000..." autofocus>
                            <button type="submit" class="border-0 bg-white px-3"><i class="fas fa-search"></i></button>
                        </div>
                    </form>

                    @if (isset($searchedMember) && $searchedMember)
                        @php
                            $sudahCheckinHariIni = \App\Models\Attendance::where('member_id', $searchedMember->id)
                                ->whereDate('check_in_time', \Carbon\Carbon::today())
                                ->exists();
                            $waktuCheckin = $sudahCheckinHariIni
                                ? \App\Models\Attendance::where('member_id', $searchedMember->id)
                                    ->whereDate('check_in_time', \Carbon\Carbon::today())
                                    ->latest('check_in_time')
                                    ->value('check_in_time')
                                : null;
                        @endphp

                        {{-- Alert jika sudah check-in hari ini --}}
                        @if ($sudahCheckinHariIni)
                            <div class="alert-checkin">
                                <div class="alert-icon"><i class="fas fa-ban"></i></div>
                                <div>
                                    <div class="alert-title">Sudah Check-in Hari Ini</div>
                                    <p class="alert-desc">
                                        <strong>{{ $searchedMember->name }}</strong> sudah melakukan check-in pada pukul
                                        <strong>{{ \Carbon\Carbon::parse($waktuCheckin)->format('H:i') }} WIB</strong>.
                                        Tidak dapat absensi dua kali dalam satu hari.
                                    </p>
                                </div>
                            </div>
                        @endif

                        <div class="member-box">
                            <div class="avatar-circle">{{ strtoupper(substr($searchedMember->name, 0, 1)) }}</div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0 fw-bold text-brand-orange">{{ $searchedMember->name }}</h6>
                                <small class="text-brand-orange">{{ $searchedMember->member_code }}</small>
                                <div class="d-flex align-items-center gap-2 mt-1">
                                    <div class="badge rounded-pill"
                                        style="font-size: 0.7rem; background-color: #f26822; color: white;">Member Harian
                                    </div>
                                    @if ($sudahCheckinHariIni)
                                        <span class="checkin-badge checkin-badge-warning">
                                            <i class="fas fa-clock" style="font-size:0.65rem;"></i>
                                            Sudah hadir hari ini
                                        </span>
                                    @else
                                        <span class="checkin-badge">
                                            <i class="fas fa-circle" style="font-size:0.45rem;"></i>
                                            Belum check-in
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="d-flex justify-content-between fw-bold"><span>Progress Loyalitas</span>
                                <span>{{ $searchedMember->daily_visit_count % 10 }}/10</span>
                            </div>
                            <div class="progress-custom">
                                <div class="progress-bar"
                                    style="width: {{ (($searchedMember->daily_visit_count % 10) / 10) * 100 }}%;"></div>
                            </div>
                            <p class="small text-muted mt-2">Sisa {{ 10 - ($searchedMember->daily_visit_count % 10) }}
                                kunjungan lagi untuk tiket gratis 🎉</p>
                        </div>

                        <div class="d-flex gap-2 my-4">
                            <div class="stat-box"><small class="d-block text-muted">Total
                                    Kunjungan</small><strong>{{ $searchedMember->daily_visit_count }}x</strong></div>
                            <div class="stat-box"><small class="d-block text-muted">Kunjungan
                                    Terakhir</small><strong>{{ \Carbon\Carbon::parse($searchedMember->updated_at)->format('d M') }}</strong>
                            </div>
                        </div>

                        <form action="{{ route('kasir.pos.harian') }}" method="POST">
                            @csrf
                            <input type="hidden" name="member_id" value="{{ $searchedMember->id }}">
                            <input type="hidden" name="package_id" value="{{ $paketHarian->id ?? '' }}">
                            @if ($sudahCheckinHariIni)
                                <div class="btn-sell-disabled-info">
                                    <i class="fas fa-ban"></i>
                                    Sudah Check-in — Pukul {{ \Carbon\Carbon::parse($waktuCheckin)->format('H:i') }} WIB
                                </div>
                                <p class="text-center text-muted mt-2 mb-0" style="font-size: 0.75rem;">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Check-in berikutnya dapat dilakukan besok
                                </p>
                            @else
                                <button type="submit" class="btn-sell">
                                    <i class="fas fa-ticket-alt me-2"></i>
                                    Proses Check-in — Rp {{ number_format($harga, 0, ',', '.') }}
                                </button>
                            @endif
                        </form>
                    @endif
                </div>
            </div>

            <!-- Kolom Kanan: Pelanggan Gratis & Baru -->
            <div class="col-lg-5">
                <div class="harian-card d-flex flex-column">
                    <div class="section-title"><i class="fas fa-gift"></i> Pelanggan Dengan Tiket Gratis</div>
                    @if (request('member_code') != '')
                        @if (isset($searchedMember) && $searchedMember)
                            @if ($searchedMemberFreeTicket)
                                <div
                                    class="bg-success bg-opacity-10 p-3 rounded-3 mb-3 border border-success border-opacity-25">
                                    <h6 class="fw-bold text-success">{{ $searchedMemberFreeTicket->member_code }} —
                                        {{ $searchedMemberFreeTicket->name }}</h6>
                                    <small>{{ $searchedMemberFreeTicket->daily_visit_count }} kunjungan • 1 tiket
                                        tersedia</small>
                                    <button class="btn-claim mt-2">Gunakan Tiket Gratis</button>
                                </div>
                            @else
                                <div class="bg-light p-3 rounded-3 mb-3 border border-secondary">
                                    <h6 class="fw-bold text-dark">{{ $searchedMember->member_code }} —
                                        {{ $searchedMember->name }}</h6>
                                    <small class="text-muted">Member ini belum berhak tiket gratis.</small>
                                    <div class="mt-3">
                                        <span
                                            class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3 py-2"
                                            style="font-size: 0.75rem;">Belum mencapai 10 kunjungan</span>
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="bg-light p-3 rounded-3 mb-3 border border-secondary">
                                <h6 class="fw-bold text-dark">Member tidak ditemukan</h6>
                                <small class="text-muted">Coba kembali dengan kode atau nama yang benar.</small>
                            </div>
                        @endif
                    @endif

                    <div class="flex-grow-1"></div>
                    <div class="border-top pt-4">
                        <div class="section-title"><i class="fas fa-plus"></i> Pelanggan Baru?</div>
                        <p class="text-muted small">Pelanggan tidak ditemukan? Daftarkan sebagai anggota harian baru.</p>
                        <a href="{{ route('kasir.members.create', ['member_type' => 'harian']) }}"
                            class="btn-new text-decoration-none"><i class="fas fa-user-plus"></i> Daftar ID Harian
                            Baru</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
