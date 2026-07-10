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

    /* Form Inputs */
    .form-control:focus, .form-select:focus { border-color: #f26822; box-shadow: 0 0 0 0.25rem rgba(242, 104, 34, 0.25); }
    .filter-box { background-color: #f8f9fa; border-radius: 12px; padding: 15px; margin-bottom: 20px; border: 1px solid #edf1f5; }
</style>

<div class="container-fluid py-3">
    <!-- Header Page -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1 text-dark"><i class="fas fa-shopping-basket text-brand-orange me-2"></i> Laporan Penjualan F&B</h3>
            <span class="text-muted small">Pantau seluruh riwayat transaksi produk makanan dan minuman</span>
        </div>
        <a href="{{ route('admin.reports.products', array_merge(request()->query(), ['export' => 'pdf'])) }}" target="_blank" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm fw-medium bg-white">
            <i class="fas fa-print me-2"></i> Cetak Laporan
        </a>
    </div>

    <div class="card card-modern p-2">
        <div class="card-body">

            <!-- Filter Bar -->
            <form action="{{ route('admin.reports.products') }}" method="GET" class="mb-0">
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
                    <button type="submit" class="btn btn-brand-orange px-4 fw-medium shadow-sm">
                        <i class="fas fa-filter me-2"></i> Filter Data
                    </button>
                    @if(request()->has('filter_mode'))
                        <a href="{{ route('admin.reports.products') }}" class="btn btn-light fw-medium border shadow-sm">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Waktu Transaksi</th>
                            <th>No. Referensi</th>
                            <th>Kasir & Pelanggan</th>
                            <th>Detail Item Terjual</th>
                            <th>Metode Pembayaran</th>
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
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle rounded-pill px-3 py-2 fw-bold shadow-sm">
                                    #FNB-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-bold text-dark d-block"><i class="fas fa-user-circle me-1 text-muted"></i> {{ $trx->cashier->name ?? 'Kasir' }}</span>
                                <small class="text-muted">Pelanggan: <span class="fw-medium text-dark">{{ $trx->member->name ?? 'Umum / Non-Member' }}</span></small>
                            </td>
                            <td>
                                <ul class="list-unstyled mb-0 small border-start border-2 border-warning ps-2">
                                    @if(isset($fnbDetails[$trx->id]))
                                        @foreach($fnbDetails[$trx->id] as $detail)
                                            <li class="mb-1"><i class="fas fa-caret-right text-brand-orange me-1"></i> {{ $detail->product_name }} <span class="badge bg-light text-dark border ms-1">x{{ $detail->quantity }}</span></li>
                                        @endforeach
                                    @else
                                        <li class="text-muted fst-italic">Detail tidak tersedia</li>
                                    @endif
                                </ul>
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
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-shopping-basket fs-2 mb-3 d-block text-light"></i>
                                Belum ada transaksi penjualan F&B yang tercatat.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Placeholder -->
            <div class="mt-4 d-flex justify-content-end">
                {{-- {{ $transactions->links() }} --}}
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
