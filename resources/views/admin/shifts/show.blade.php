@extends('layouts.admin')

@section('content')
<style>
    .text-brand-orange { color: #f26822 !important; }
    .bg-brand-orange { background: linear-gradient(135deg, #f26822 0%, #ff9259 100%) !important; }
    .bg-brand-orange-subtle { background-color: rgba(242, 104, 34, 0.05) !important; }
    .card-modern { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }
    .stat-card { border-radius: 16px; padding: 20px; text-align: center; }
</style>

<div class="container-fluid py-2">
    <!-- Back Button & Title -->
    <div class="row mt-2">
        <div class="col-12 mb-3">
            <a href="{{ route('admin.shifts.index') }}" class="btn btn-light border rounded-pill px-4 shadow-sm text-muted fw-medium">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Shift
            </a>
        </div>

        <!-- Header Profil -->
        <div class="col-12 mb-4">
            <div class="card card-modern p-4 bg-brand-orange text-white">
                <div class="d-flex align-items-center gap-4">
                    <div class="bg-white text-brand-orange rounded-circle d-flex justify-content-center align-items-center shadow" style="width: 70px; height: 70px; font-size: 30px;">
                        <i class="fas fa-cash-register"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1">Shift: {{ $shift->cashier->name ?? '-' }}</h3>
                        <h6 class="mb-0 text-white-50">
                            <i class="fas fa-calendar-alt me-1"></i> Buka: {{ $shift->start_time ? $shift->start_time->translatedFormat('d F Y, H:i') : '-' }} WIB 
                            &nbsp;|&nbsp; 
                            @if($shift->end_time)
                                <i class="fas fa-calendar-check me-1"></i> Tutup: {{ $shift->end_time->translatedFormat('d F Y, H:i') }} WIB
                            @else
                                <span class="badge bg-warning text-dark px-3 py-1.5 rounded-pill fw-bold">SHIFT AKTIF</span>
                            @endif
                        </h6>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rekonsiliasi Kas Cards -->
        <div class="col-12 mb-4">
            <div class="card card-modern p-4 bg-white border border-light shadow-sm">
                <h5 class="fw-bold text-dark mb-4 border-bottom pb-2">
                    <i class="fas fa-coins text-brand-orange me-2"></i> Audit Rekonsiliasi Kas Shift
                </h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="stat-card border border-light bg-light h-100 d-flex flex-column justify-content-center">
                            <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Modal Awal</span>
                            <h4 class="fw-bold text-dark mb-0">Rp{{ number_format($shift->start_balance, 0, ',', '.') }}</h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card border border-light bg-light h-100 d-flex flex-column justify-content-center">
                            <span class="text-muted small fw-semibold text-uppercase d-block mb-1">Total Pendapatan (Tanpa Modal)</span>
                            <div class="text-start mt-2">
                                <small class="text-muted d-block">Sistem: <b>Rp{{ number_format($transactions->sum('total_amount'), 0, ',', '.') }}</b></small>
                                <small class="text-muted d-block">Diinput Kasir: <b>Rp{{ number_format($shift->total_revenue, 0, ',', '.') }}</b></small>
                                @if($shift->status === 'closed')
                                    @php
                                        $revDiff = $shift->total_revenue - $transactions->sum('total_amount');
                                        $revDiffInRibu = $revDiff / 1000;
                                    @endphp
                                    <small class="fw-bold mt-1 d-block {{ $revDiff >= 0 ? 'text-success' : 'text-danger' }}">
                                        Selisih: {{ $revDiff >= 0 ? '+' : '' }}Rp{{ number_format($revDiff, 0, ',', '.') }} ({{ $revDiffInRibu }} Ribu)
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        @if($shift->status === 'closed')
                            @php
                                $diffVal = (int) $shift->difference;
                                $diffInRibu = $diffVal / 1000;
                                $systemExpected = $shift->start_balance + $transactions->sum('total_amount');
                                $systemDiff = $shift->end_balance - $systemExpected;
                                $systemDiffInRibu = $systemDiff / 1000;
                            @endphp
                            <div class="stat-card border {{ $diffVal == 0 ? 'border-success bg-success bg-opacity-10' : ($diffVal < 0 ? 'border-danger bg-danger bg-opacity-10' : 'border-warning bg-warning bg-opacity-10') }} h-100 d-flex flex-column justify-content-center">
                                <span class="text-dark small fw-bold text-uppercase d-block mb-1">Saldo Fisik Akhir Laci (Modal + Pendapatan)</span>
                                <div class="text-start mt-2">
                                    <small class="text-muted d-block">Ekspektasi Sistem: <b>Rp{{ number_format($systemExpected, 0, ',', '.') }}</b></small>
                                    <small class="text-muted d-block">Fisik di Laci: <b>Rp{{ number_format($shift->end_balance, 0, ',', '.') }}</b></small>
                                    <small class="fw-bold mt-1 d-block {{ $systemDiff >= 0 ? 'text-success' : 'text-danger' }}">
                                        Selisih vs Sistem: {{ $systemDiff >= 0 ? '+' : '' }}Rp{{ number_format($systemDiff, 0, ',', '.') }} ({{ $systemDiffInRibu }} Ribu)
                                    </small>
                                    <small class="fw-bold d-block {{ $diffVal >= 0 ? 'text-success' : 'text-danger' }}">
                                        Selisih vs Input: {{ $diffVal >= 0 ? '+' : '' }}Rp{{ number_format($diffVal, 0, ',', '.') }} ({{ $diffInRibu }} Ribu)
                                    </small>
                                </div>
                            </div>
                        @else
                            <div class="stat-card border border-light bg-light h-100 d-flex flex-column justify-content-center text-muted">
                                <span class="small fw-semibold text-uppercase d-block mb-1">Saldo Fisik Akhir Laci</span>
                                <h4 class="fw-bold mb-0">-</h4>
                                <small class="text-muted mt-1">Menunggu kasir menutup shift</small>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Ringkasan Tipe Penjualan -->
        <div class="col-md-6 mb-4">
            <div class="card card-modern p-4 bg-white border border-light shadow-sm h-100">
                <h6 class="fw-bold text-secondary text-uppercase small mb-3">Ringkasan Penjualan Paket Latihan</h6>
                <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                    <span class="text-muted fw-semibold">Total Terjual</span>
                    <span class="fw-bold text-dark">{{ $transactions->where('transaction_type', 'membership')->count() }} Paket</span>
                </div>
                <div class="d-flex align-items-center justify-content-between py-2 mt-2">
                    <span class="text-muted fw-semibold">Pemasukan Membership</span>
                    <span class="fw-bold text-brand-orange" style="font-size: 1.1rem;">Rp{{ number_format($totalMembershipRevenue, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card card-modern p-4 bg-white border border-light shadow-sm h-100">
                <h6 class="fw-bold text-secondary text-uppercase small mb-3">Ringkasan Penjualan Produk F&B</h6>
                <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                    <span class="text-muted fw-semibold">Total Item Terjual</span>
                    <span class="fw-bold text-dark">{{ $transactions->where('transaction_type', 'fnb')->count() }} Transaksi</span>
                </div>
                <div class="d-flex align-items-center justify-content-between py-2 mt-2">
                    <span class="text-muted fw-semibold">Pemasukan Retail F&B</span>
                    <span class="fw-bold text-brand-orange" style="font-size: 1.1rem;">Rp{{ number_format($totalFnBRevenue, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- List Transaksi Selama Shift -->
        <div class="col-12">
            <div class="card card-modern p-4 shadow-sm">
                <h5 class="fw-bold text-dark mb-4 border-bottom pb-2">
                    <i class="fas fa-history text-muted me-2"></i> Log Transaksi Selama Shift
                </h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">No. Transaksi</th>
                                <th>Waktu</th>
                                <th>Pelanggan</th>
                                <th>Tipe Transaksi</th>
                                <th class="text-center">Metode</th>
                                <th class="text-end pe-4">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $index => $tx)
                            <tr>
                                <td class="ps-3 fw-bold text-brand-orange">TX-#{{ $tx->id }}</td>
                                <td class="small">{{ $tx->created_at->format('H:i') }} WIB <span class="text-muted">({{ $tx->created_at->format('d M') }})</span></td>
                                <td class="fw-medium text-dark">
                                    @if($tx->member)
                                        {{ $tx->member->name }} <br>
                                        <small class="text-muted fw-bold" style="font-size: 0.75rem;">{{ $tx->member->member_code }}</small>
                                    @else
                                        <span class="text-muted">Pengunjung Umum</span>
                                    @endif
                                </td>
                                <td>
                                    @if($tx->transaction_type === 'membership')
                                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 font-semibold">Membership</span>
                                    @else
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 font-semibold">F&B Retail</span>
                                    @endif
                                </td>
                                <td class="text-center fw-bold text-dark">{{ $tx->payment_method }}</td>
                                <td class="text-end pe-4 fw-bold text-dark">Rp{{ number_format($tx->total_amount, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi selama shift ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
