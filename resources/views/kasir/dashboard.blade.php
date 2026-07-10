@extends('layouts.kasir')

@section('content')
<style>
    /* Custom Brand Colors & Utilities */
    .text-brand-orange { color: #f26822 !important; }
    .bg-brand-orange { background: linear-gradient(135deg, #f26822 0%, #ff9259 100%) !important; }
    .bg-brand-orange-subtle { background-color: rgba(242, 104, 34, 0.1) !important; }

    .btn-brand-orange { background-color: #f26822; color: white; border: none; transition: all 0.3s ease; }
    .btn-brand-orange:hover { background-color: #d95a1c; color: white; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(242, 104, 34, 0.2); }

    /* Table & Leaderboard */
    .table-hover tbody tr:hover { background-color: #fcfcfc; transition: 0.2s; }
    .medal-icon { width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.1rem; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .medal-gold { background: linear-gradient(135deg, #FFD700 0%, #FDB931 100%); color: #fff; }
    .medal-silver { background: linear-gradient(135deg, #E0E0E0 0%, #BDBDBD 100%); color: #fff; }
    .medal-bronze { background: linear-gradient(135deg, #CD7F32 0%, #A0522D 100%); color: #fff; }

    /* Input Focus */
    .form-control:focus { border-color: #f26822; box-shadow: 0 0 0 0.25rem rgba(242, 104, 34, 0.25); }

    /* DESAIN BARU SESUAI FOTO REFERENSI */
    .custom-stat-card {
        background-color: #fcfbfa;
        border: 1px solid #f1f1ee;
        border-radius: 16px;
        padding: 1.25rem;
        height: 100%;
    }
    .custom-stat-title {
        font-size: 0.85rem;
        color: #555555;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }
    .custom-stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #111111;
        line-height: 1.1;
    }
    .custom-stat-value.val-blue { color: #1d61d1; }
    .custom-stat-value.val-green { color: #2e7d32; }

    .custom-stat-subtext {
        font-size: 0.8rem;
        color: #888888;
        margin-top: 0.4rem;
    }

    .checkin-card {
        background: #ffffff;
        border: 1px solid #eef0f2;
        border-radius: 20px;
    }

    .avatar-circle {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.9rem;
    }
    .avatar-blue { background-color: #e3effc; color: #1d61d1; }

    .status-pill {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.2rem 0.75rem;
        border-radius: 12px;
        display: inline-block;
    }
    .pill-aktif { background-color: #e2f4e7; color: #2e7d32; }
    .pill-harian { background-color: #f3f8e5; color: #689f38; }
    .pill-expired { background-color: #fdeaea; color: #c62828; }

    .checkin-row {
        border-bottom: 1px solid #f4f5f7;
        padding: 1rem 0;
    }
    .checkin-row:last-child {
        border-bottom: none;
    }
</style>

<div class="container-fluid py-2">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bolder text-dark mb-1" style="letter-spacing: -0.5px;">Panel <span class="text-brand-orange">Operasional</span></h4>
            <span class="text-muted fw-medium small">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
        </div>

        @if($activeShift)
            <div class="d-flex align-items-center bg-success-subtle border border-success-subtle rounded-pill px-4 py-2 shadow-sm">
                <div class="spinner-grow text-success spinner-grow-sm me-2" role="status" style="width: 0.8rem; height: 0.8rem;"></div>
                <span class="text-success fw-bold" style="font-size: 0.85rem; letter-spacing: 0.5px;">SHIFT AKTIF</span>
            </div>
        @else
            <div class="d-flex align-items-center bg-danger-subtle border border-danger-subtle rounded-pill px-4 py-2 shadow-sm">
                <i class="fas fa-lock text-danger me-2 small"></i>
                <span class="text-danger fw-bold" style="font-size: 0.85rem; letter-spacing: 0.5px;">SHIFT DITUTUP</span>
            </div>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center border-0 shadow-sm rounded-4 mb-4 p-3">
            <i class="fas fa-check-circle fs-4 me-3"></i>
            <div class="fw-medium">{{ session('success') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger d-flex align-items-center border-0 shadow-sm rounded-4 mb-4 p-3">
            <i class="fas fa-times-circle fs-4 me-3"></i>
            <div class="fw-medium">{{ session('error') }}</div>
        </div>
    @endif

    @if(!$activeShift)
        <div class="row justify-content-center align-items-center" style="min-height: 60vh;">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-sm rounded-5 overflow-hidden">
                    <div class="card-body p-5 text-center bg-white">
                        <div class="bg-brand-orange-subtle text-brand-orange rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 100px; height: 100px; font-size: 40px;">
                            <i class="fas fa-cash-register"></i>
                        </div>
                        <h3 class="fw-bolder text-dark mb-2">Buka Laci Kasir</h3>
                        <p class="text-muted small mb-4 px-3" style="line-height: 1.6;">
                            Selamat datang, <b>{{ Auth::user()->name }}</b>! <br> Silakan masukkan uang modal awal (uang kembalian) di laci kasir untuk memulai shift Anda hari ini.
                        </p>

                        <form action="{{ route('kasir.shift.open') }}" method="POST">
                            @csrf
                            <div class="input-group input-group-lg mb-4 shadow-sm rounded-4 overflow-hidden">
                                <span class="input-group-text bg-light border-0 text-muted fw-bold px-4">Rp</span>
                                <input type="text" name="start_balance" class="form-control border-0 bg-light fw-bolder text-dark rupiah-format" placeholder="Contoh: 150.000" required>
                            </div>
                            <button type="submit" class="btn btn-brand-orange btn-lg w-100 rounded-pill fw-bold shadow">
                                Buka Shift Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    @else

        @php
            $revenueAmount = $todayTransactions->sum('total_amount');
            $revenueCount = $todayTransactions->count();

            if ($revenueAmount >= 1000000) {
                $revenueDisplay = number_format($revenueAmount / 1000000, 1, ',', '.') . 'jt';
            } else {
                $revenueDisplay = 'Rp ' . number_format($revenueAmount, 0, ',', '.');
            }
        @endphp
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="custom-stat-card">
                    <div class="custom-stat-title">Check-in Hari Ini</div>
                    <div class="custom-stat-value val-blue">{{ $checkinsToday ?? 24 }}</div>
                    <div class="custom-stat-subtext">+3 dari kemarin</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="custom-stat-card">
                    <div class="custom-stat-title">Member Aktif</div>
                    <div class="custom-stat-value">{{ $activeMembers ?? 187 }}</div>
                    <div class="custom-stat-subtext">dari 215 kuota</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="custom-stat-card">
                    <div class="custom-stat-title">Pendapatan Shift</div>
                    <div class="custom-stat-value val-green">{{ $revenueDisplay }}</div>
                    <div class="custom-stat-subtext">{{ $revenueCount }} transaksi</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="custom-stat-card">
                    <div class="custom-stat-title">Tiket Harian</div>
                    <div class="custom-stat-value">{{ $dailyTickets ?? 8 }}</div>
                    <div class="custom-stat-subtext">terjual hari ini</div>
                </div>
            </div>
        </div>

        <div class="card checkin-card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bolder text-dark mb-0" style="font-size: 1.15rem;">Check-in Terkini</h5>
                    <a href="#" class="btn btn-outline-dark btn-sm rounded-pill px-4 fw-bold shadow-none" style="border-color: #cccccc; color: #333333; font-size: 0.85rem;">Lihat Semua</a>
                </div>

                <div class="checkin-list">
                    @forelse($recentCheckins ?? [] as $checkin)
                        @php
                            // Mengambil inisial nama secara otomatis
                            $name = $checkin->member->name ?? 'User';
                            $words = explode(' ', $name);
                            $initials = strtoupper(substr($words[0], 0, 1));
                            if(isset($words[1])) {
                                $initials .= strtoupper(substr($words[1], 0, 1));
                            }

                            // Mengambil status dari tabel members
                            $status = $checkin->member->status ?? 'tidak aktif';
                        @endphp

                        <div class="d-flex justify-content-between align-items-center checkin-row">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle avatar-blue">{{ $initials }}</div>
                                <div>
                                    <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.95rem;">{{ $name }}</h6>
                                    <small class="text-muted fw-semibold" style="font-size: 0.75rem;">{{ $checkin->member->member_code ?? '-' }}</small>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="small fw-semibold text-dark mb-1" style="font-size: 0.8rem;">
                                    {{ \Carbon\Carbon::parse($checkin->created_at)->format('H:i') }}
                                </div>

                                @if($status == 'aktif')
                                    <span class="status-pill pill-aktif">Aktif</span>
                                @else
                                    <span class="status-pill pill-expired">Tidak Aktif</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <p class="mb-0 small fw-medium">Belum ada aktivitas check-in.</p>
                        </div>
                    @endforelse
                </div>

                @if(count($recentCheckins ?? []) > 0)
                <div class="text-center mt-3">
                    <button class="btn btn-light rounded-circle shadow-sm border bg-white" style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fas fa-arrow-down text-secondary" style="font-size: 0.9rem;"></i>
                    </button>
                </div>
                @endif
            </div>
        </div>

        <div class="row mt-4 mb-5">
            <div class="col-12">
                <div class="d-flex align-items-center gap-2 mb-3 px-1">
                    <div class="bg-warning-subtle text-warning-emphasis rounded-circle d-flex justify-content-center align-items-center" style="width: 32px; height: 32px;">
                        <i class="fas fa-star"></i>
                    </div>
                    <h5 class="fw-bolder text-dark mb-0">Rekomendasi Pelanggan Loyal</h5>
                </div>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-nowrap">
                            <thead class="table-light text-secondary text-uppercase" style="font-size: 0.75rem;">
                                <tr>
                                    <th class="ps-4 py-3" width="80">Peringkat</th>
                                    <th class="py-3">Informasi Pelanggan</th>
                                    <th class="py-3 text-center">Skor Loyalitas</th>
                                    <th class="py-3">Status Kategori</th>
                                    <th class="text-end pe-4 py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                @forelse($topLoyalMembers as $index => $data)
                                <tr>
                                    <td class="ps-4 py-3">
                                        @if($index == 0)
                                            <div class="medal-icon medal-gold">1</div>
                                        @elseif($index == 1)
                                            <div class="medal-icon medal-silver">2</div>
                                        @elseif($index == 2)
                                            <div class="medal-icon medal-bronze">3</div>
                                        @else
                                            <div class="medal-icon bg-light text-muted border shadow-none">{{ $index + 1 }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3">
                                        <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ optional($data['member'])->name }}</div>
                                        <div class="text-muted mt-1 fw-medium" style="font-size: 0.75rem;">
                                            <i class="fas fa-id-card"></i> {{ optional($data['member'])->member_code }}
                                        </div>
                                    </td>

                                    <td class="py-3 text-center">
                                        <div class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 shadow-sm" style="font-size: 0.8rem;">
                                            <i class="fas fa-chart-line me-1"></i> {{ number_format($data['score'] ?? 0, 3) }}
                                        </div>
                                    </td>

                                    <td class="py-3">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2 text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">Prioritas Promo</span>
                                    </td>
                                    <td class="text-end pe-4 py-3">
                                        <a href="{{ route('kasir.members.show', optional($data['member'])->id) }}" class="btn btn-sm btn-light border text-brand-orange fw-bold rounded-pill px-4 shadow-sm" style="font-size: 0.75rem;">
                                            Beri Penawaran <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3" style="width: 50px; height: 50px;">
                                            <i class="fas fa-info text-secondary fs-5"></i>
                                        </div>
                                        <p class="mb-0 small">Belum ada data pelanggan yang memadai untuk menghitung tingkat loyalitas.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 bg-white p-3 p-md-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="fas fa-clock fs-5"></i>
                </div>
                <div>
                    <p class="text-muted fw-bold text-uppercase mb-1" style="font-size: 0.65rem; letter-spacing: 1px;">Status Operasional</p>
                    <h6 class="fw-bolder text-dark mb-0">
                        Mulai: <span class="text-primary">{{ \Carbon\Carbon::parse($activeShift->start_time)->format('H:i') }} WIB</span>
                        &nbsp;&bull;&nbsp;
                        Transaksi: <span class="text-primary">{{ $todayTransactions->count() }} (Rp {{ number_format($todayTransactions->sum('total_amount'), 0, ',', '.') }})</span>
                    </h6>
                </div>
            </div>

            <button class="btn btn-danger btn-lg rounded-pill px-5 fw-bold shadow-sm d-flex align-items-center gap-2 text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;" data-bs-toggle="modal" data-bs-target="#closeShiftModal">
                <i class="fas fa-door-closed"></i> Akhiri Shift
            </button>
        </div>
    @endif
</div>

@if($activeShift)
<div class="modal fade" id="closeShiftModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form action="{{ route('kasir.shift.close') }}" method="POST" id="closeShiftForm">
                @csrf
                <div class="modal-header bg-danger-subtle border-0 p-4">
                    <h5 class="fw-bolder text-danger mb-0 d-flex align-items-center gap-2">
                        <i class="fas fa-door-closed"></i> Validasi Akhir Shift
                    </h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-money-bill-wave text-secondary fs-4"></i>
                    </div>
                    <p class="text-muted text-center small fw-medium mb-4" style="line-height: 1.6;">
                        Sebelum menutup shift, harap hitung dan masukkan nominal pendapatan (uang masuk) serta total saldo fisik akhir di dalam laci kasir.
                    </p>

                    @php
                        $cashRevenueAmount = $todayTransactions->where('payment_method', 'Tunai')->sum('total_amount');
                        $nonCashRevenueAmount = $todayTransactions->whereIn('payment_method', ['Qris', 'Transfer'])->sum('total_amount');
                        $expectedCashBalance = $activeShift->start_balance + $cashRevenueAmount;
                    @endphp
                    <div class="bg-light border rounded-4 p-3 mb-4 shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small fw-bold text-uppercase">Modal Awal (Tunai):</span>
                            <span class="text-dark fw-bolder">Rp {{ number_format($activeShift->start_balance, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small fw-bold text-uppercase">Pendapatan Tunai (Sistem):</span>
                            <span class="text-dark fw-bolder">Rp {{ number_format($cashRevenueAmount, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2 text-primary">
                            <span class="small fw-bold text-uppercase">Pendapatan QRIS/Transfer:</span>
                            <span class="fw-bolder">Rp {{ number_format($nonCashRevenueAmount, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-top my-2"></div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small fw-bold text-uppercase">Ekspektasi Kas Laci:</span>
                            <span class="text-success fw-bolder fs-5">Rp {{ number_format($expectedCashBalance, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="total_revenue" class="form-label fw-bold text-secondary small text-uppercase">Total Pendapatan Tunai Fisik (Uang Masuk Laci)</label>
                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-end-0 fw-bold text-muted">Rp</span>
                            <input type="text" name="total_revenue" id="total_revenue" class="form-control border-start-0 border-end-0 fw-bolder text-dark rupiah-format" placeholder="Masukkan total pendapatan tunai..." required>
                        </div>
                        <small class="text-muted" style="font-size: 0.75rem;">*Hanya masukkan jumlah uang tunai yang diterima (Sistem: Rp {{ number_format($cashRevenueAmount, 0, ',', '.') }})</small>
                    </div>

                    <div class="mb-4">
                        <label for="end_balance" class="form-label fw-bold text-secondary small text-uppercase">Saldo Fisik Akhir Laci (Modal + Uang Tunai Masuk)</label>
                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-end-0 fw-bold text-muted">Rp</span>
                            <input type="text" name="end_balance" id="end_balance" class="form-control border-start-0 border-end-0 fw-bolder text-dark rupiah-format" placeholder="Masukkan total saldo laci..." required>
                        </div>
                        <small class="text-muted" style="font-size: 0.75rem;">*Ekspektasi isi laci fisik: Rp {{ number_format($expectedCashBalance, 0, ',', '.') }}</small>
                    </div>
                    
                    @if($errors->any())
                        <div class="alert alert-danger alert-sm text-start" style="font-size: 0.85rem;">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
                <div class="modal-footer border-top p-3 bg-light">
                    <button type="button" class="btn btn-light border rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-5 fw-bold shadow-sm" id="submitCloseShift">Selesaikan Shift</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<script>
    document.addEventListener("DOMContentLoaded", function() {
        function formatRupiah(value) {
            if (!value && value !== 0) return '';
            let clean = value.toString().replace(/[^0-9]/g, '');
            if (clean === '') return '';
            return new Intl.NumberFormat('id-ID').format(clean);
        }

        document.querySelectorAll('.rupiah-format').forEach(function(input) {
            input.addEventListener('input', function() {
                let clean = this.value.replace(/[^0-9]/g, '');
                this.value = formatRupiah(clean);
            });
            // Format initial values if any
            if (input.value) {
                input.value = formatRupiah(input.value);
            }
        });
    });
</script>
@endsection
