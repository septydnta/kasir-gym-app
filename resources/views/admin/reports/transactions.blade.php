@extends('layouts.admin')

@section('content')
<style>
    /* Custom Theme Styles */
    .text-brand-orange { color: #f26822 !important; }
    .bg-brand-orange { background: linear-gradient(135deg, #f26822 0%, #ff9259 100%) !important; }
    .btn-brand-orange { background-color: #f26822; color: white; border: none; transition: all 0.3s ease; }
    .btn-brand-orange:hover { background-color: #d95a1c; color: white; transform: translateY(-1px); box-shadow: 0 4px 10px rgba(242, 104, 34, 0.2); }

    /* Modern Card & Table */
    .card-modern { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }
    .table-hover tbody tr:hover { background-color: #fdfdfd; transition: 0.2s; }
    .table th { font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px; color: #6c757d; border-bottom: 2px solid #edf1f5; background-color: #f8f9fa; }
    .table td { vertical-align: middle; padding: 1.2rem 0.75rem; border-bottom: 1px solid #edf1f5; }

    /* Form Inputs & Filter */
    .form-control:focus, .form-select:focus { border-color: #f26822; box-shadow: 0 0 0 0.25rem rgba(242, 104, 34, 0.25); }
    .filter-box { background-color: #f8f9fa; border-radius: 12px; padding: 15px; margin-bottom: 20px; border: 1px solid #edf1f5; }
</style>

<div class="container-fluid py-3">
    <!-- Header Page -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1 text-dark"><i class="fas fa-receipt text-brand-orange me-2"></i> Laporan Transaksi Global</h3>
            <span class="text-muted small">Pantau seluruh pemasukan dari penjualan Membership dan Retail F&B</span>
        </div>
        <a href="{{ route('admin.reports.transactions', array_merge(request()->query(), ['export' => 'pdf'])) }}" target="_blank" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm fw-medium bg-white">
            <i class="fas fa-print me-2"></i> Cetak Laporan
        </a>
    </div>

    <div class="card card-modern p-2">
        <div class="card-body">

            <!-- Filter Bar dengan Tanggal -->
            <form action="{{ route('admin.reports.transactions') }}" method="GET" class="mb-0">
                <div class="filter-box d-flex flex-wrap gap-3 align-items-end">
                    <div>
                        <label class="form-label small fw-bold text-muted mb-1">Mode Filter</label>
                        <select name="filter_mode" id="filter_mode" class="form-select">
                            <option value="harian" {{ request('filter_mode', 'harian') == 'harian' ? 'selected' : '' }}>Harian</option>
                            <option value="bulanan" {{ request('filter_mode') == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                        </select>
                    </div>
                    <div id="daily_inputs" class="d-flex gap-3">
                        <div>
                            <label class="form-label small fw-bold text-muted mb-1">Tanggal Mulai</label>
                            <input type="date" name="start_date" class="form-control" value="{{ request('start_date', \Carbon\Carbon::today()->format('Y-m-d')) }}">
                        </div>
                        <div>
                            <label class="form-label small fw-bold text-muted mb-1">Tanggal Akhir</label>
                            <input type="date" name="end_date" class="form-control" value="{{ request('end_date', \Carbon\Carbon::today()->format('Y-m-d')) }}">
                        </div>
                    </div>
                    <div id="monthly_inputs">
                        <label class="form-label small fw-bold text-muted mb-1">Pilih Bulan</label>
                        <input type="month" name="month" class="form-control" value="{{ request('month', \Carbon\Carbon::today()->format('Y-m')) }}">
                    </div>
                    <div>
                        <label class="form-label small fw-bold text-muted mb-1">Tipe Transaksi</label>
                        <select name="type" class="form-select">
                            <option value="">Semua Transaksi</option>
                            <option value="fnb" {{ request('type') == 'fnb' ? 'selected' : '' }}>Retail F&B (Produk)</option>
                            <option value="membership" {{ request('type') == 'membership' ? 'selected' : '' }}>Membership - Semua Paket</option>
                            <option value="membership_pelajar_lansia" {{ request('type') == 'membership_pelajar_lansia' ? 'selected' : '' }}>Membership - Pelajar & Lansia</option>
                            <option value="membership_umum" {{ request('type') == 'membership_umum' ? 'selected' : '' }}>Membership - Umum</option>
                            <option value="membership_harian" {{ request('type') == 'membership_harian' ? 'selected' : '' }}>Membership - Harian</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-brand-orange px-4 fw-medium shadow-sm">
                        <i class="fas fa-filter me-2"></i> Filter Data
                    </button>

                    <!-- Tombol Reset akan muncul jika sedang melakukan filter -->
                    @if(request()->has('filter_mode'))
                        <a href="{{ route('admin.reports.transactions') }}" class="btn btn-light fw-medium border shadow-sm">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Waktu Transaksi</th>
                            <th>No. Transaksi</th>
                            <th>Tipe & Detail Item</th>
                            <th>Kasir Bertugas</th>
                            <th>Pelanggan</th>
                            <th>Pembayaran</th>
                            <th class="text-end pe-4">Total (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $trx)
                        <tr>
                            <td class="ps-3">
                                <span class="d-block fw-bold text-dark"><i class="far fa-calendar-alt text-muted me-1"></i> {{ \Carbon\Carbon::parse($trx->created_at)->format('d M Y') }}</span>
                                <small class="text-muted"><i class="far fa-clock me-1"></i> {{ \Carbon\Carbon::parse($trx->created_at)->format('H:i') }} WIB</small>
                            </td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle rounded-pill px-3 py-2 fw-bold shadow-sm">
                                    #TRX-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>
                            <td>
                                @if($trx->transaction_type == 'membership')
                                    <span class="badge bg-dark bg-opacity-10 text-dark border border-dark-subtle px-3 py-1 rounded-pill mb-2 fw-medium"><i class="fas fa-id-card me-1"></i> Membership</span>
                                    <small class="d-block fw-bold text-brand-orange">
                                        {{ $trx->membershipTransaction->package->name ?? 'Paket Terhapus' }}
                                    </small>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle px-3 py-1 rounded-pill mb-2 fw-medium"><i class="fas fa-hamburger me-1"></i> Retail F&B</span>
                                    <small class="d-block text-muted fw-medium">Pembelian Produk Kasir</small>
                                @endif
                            </td>
                            <td>
                                <span class="text-muted fw-medium"><i class="fas fa-user-circle me-1"></i> {{ $trx->cashier->name ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="fw-bold text-dark d-block">{{ $trx->member->name ?? 'Pengunjung Umum' }}</span>
                                @if(isset($trx->member->member_code))
                                    <small class="text-muted"><i class="fas fa-hashtag me-1"></i>{{ $trx->member->member_code }}</small>
                                @endif
                            </td>
                            <td>
                                @if(strtolower($trx->payment_method) == 'qris')
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info-subtle rounded-pill px-3 py-2 fw-medium"><i class="fas fa-qrcode me-1"></i> QRIS</span>
                                @elseif(strtolower($trx->payment_method) == 'transfer')
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle rounded-pill px-3 py-2 fw-medium"><i class="fas fa-university me-1"></i> Transfer</span>
                                @else
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill px-3 py-2 fw-medium"><i class="fas fa-money-bill-wave text-success me-1"></i> Tunai</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <h6 class="fw-bold text-dark mb-0">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</h6>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fas fa-receipt fs-2 mb-3 d-block text-light"></i>
                                Belum ada transaksi penjualan yang tercatat pada periode ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Placeholder -->
            <div class="mt-4 d-flex justify-content-end">
                {{-- Jika menggunakan pagination: --}}
                {{-- {{ $transactions->appends(request()->query())->links() }} --}}
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const filterModeSelect = document.getElementById('filter_mode');
        const dailyInputs = document.getElementById('daily_inputs');
        const monthlyInputs = document.getElementById('monthly_inputs');

        function toggleInputs() {
            if (filterModeSelect.value === 'bulanan') {
                dailyInputs.style.setProperty('display', 'none', 'important');
                monthlyInputs.style.display = 'block';
            } else {
                dailyInputs.style.setProperty('display', 'flex', 'important');
                monthlyInputs.style.display = 'none';
            }
        }

        if (filterModeSelect) {
            filterModeSelect.addEventListener('change', toggleInputs);
            toggleInputs();
        }
    });
</script>
@endsection
