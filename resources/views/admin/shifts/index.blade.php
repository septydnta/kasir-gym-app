@extends('layouts.admin')

@section('content')
<style>
    .text-brand-orange { color: #f26822 !important; }
    .bg-brand-orange-subtle { background-color: rgba(242, 104, 34, 0.08) !important; }
    .btn-brand-orange { background-color: #f26822; color: white; border: none; }
    .btn-brand-orange:hover { background-color: #d95a1c; color: white; }
    .card-modern { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }
    .filter-input { border-color: #edf1f5; background-color: #f8f9fa; border-radius: 8px; }
    .filter-input:focus { border-color: #f26822; box-shadow: none; background-color: #fff; }
</style>

<div class="container-fluid py-2">
    <!-- Header & Breadcrumb -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0 text-dark">
                <i class="fas fa-cash-register text-brand-orange me-2"></i> Laporan Shift Kasir
            </h4>
            <p class="text-muted small mb-0 mt-1">Audit log pembukaan, penutupan, dan rekonsiliasi kas kasir.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 p-3 d-flex align-items-center">
            <i class="fas fa-check-circle fs-4 me-3"></i>
            <div class="fw-medium">{{ session('success') }}</div>
        </div>
    @endif

    <!-- Form Filter -->
    <div class="card card-modern p-4 mb-4">
        <form action="{{ route('admin.shifts.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold text-secondary small text-uppercase">Pilih Kasir</label>
                <select name="cashier_id" class="form-select filter-input p-2.5">
                    <option value="">-- Semua Kasir --</option>
                    @foreach($cashiers as $cashier)
                        <option value="{{ $cashier->id }}" {{ request('cashier_id') == $cashier->id ? 'selected' : '' }}>
                            {{ $cashier->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold text-secondary small text-uppercase">Tanggal Shift</label>
                <input type="date" name="date" class="form-control filter-input p-2.5" value="{{ request('date') }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-brand-orange w-100 rounded-3 py-2 fw-bold">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
                <a href="{{ route('admin.shifts.index') }}" class="btn btn-outline-secondary w-100 rounded-3 py-2 fw-semibold">
                    <i class="fas fa-sync-alt me-1"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Shift -->
    <div class="card card-modern p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Kasir</th>
                        <th>Waktu Buka</th>
                        <th>Waktu Tutup</th>
                        <th class="text-end">Modal Awal</th>
                        <th class="text-end">Total Pendapatan</th>
                        <th class="text-end">Ekspektasi Saldo</th>
                        <th class="text-end">Fisik Akhir</th>
                        <th class="text-end">Selisih</th>
                        <th class="text-center">Status</th>
                        <th class="text-center pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shifts as $shift)
                    <tr>
                        <td class="ps-3 fw-bold text-dark">{{ $shift->cashier->name ?? '-' }}</td>
                        <td class="small">{{ $shift->start_time ? $shift->start_time->translatedFormat('d M Y, H:i') : '-' }} WIB</td>
                        <td class="small">
                            @if($shift->end_time)
                                {{ $shift->end_time->translatedFormat('d M Y, H:i') }} WIB
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end fw-semibold text-muted">Rp{{ number_format($shift->start_balance, 0, ',', '.') }}</td>
                        <td class="text-end fw-semibold text-dark">
                            @if($shift->status === 'closed')
                                Rp{{ number_format($shift->total_revenue, 0, ',', '.') }}
                            @else
                                <span class="text-muted small">Shift Aktif</span>
                            @endif
                        </td>
                        <td class="text-end fw-semibold text-secondary">
                            @if($shift->status === 'closed')
                                Rp{{ number_format($shift->expected_balance, 0, ',', '.') }}
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-end fw-semibold text-brand-orange">
                            @if($shift->status === 'closed')
                                Rp{{ number_format($shift->end_balance, 0, ',', '.') }}
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-end fw-bold">
                            @if($shift->status === 'closed')
                                @php
                                    $diff = (int) $shift->difference;
                                    $diffInRibu = $diff / 1000;
                                @endphp
                                @if($diff > 0)
                                    <span class="text-warning">+Rp{{ number_format($diff, 0, ',', '.') }} (+{{ $diffInRibu }} Ribu)</span>
                                @elseif($diff < 0)
                                    <span class="text-danger">-Rp{{ number_format(abs($diff), 0, ',', '.') }} (-{{ abs($diffInRibu) }} Ribu)</span>
                                @else
                                    <span class="text-success">Match</span>
                                @endif
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($shift->status === 'open')
                                <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-1 fw-bold">Shift Aktif</span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 fw-bold">Selesai</span>
                            @endif
                        </td>
                        <td class="text-center pe-3">
                            <a href="{{ route('admin.shifts.show', $shift->id) }}" class="btn btn-light border text-brand-orange shadow-sm rounded-pill px-3 btn-sm fw-bold">
                                <i class="fas fa-receipt me-1"></i> Audit Transaksi
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-5">
                            <div class="text-muted">
                                <i class="fas fa-history fs-2 mb-3 text-light d-block"></i>
                                Belum ada riwayat shift yang tercatat.
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Paginasi -->
        <div class="d-flex justify-content-between align-items-center mt-4 px-3">
            <small class="text-muted">Menampilkan {{ $shifts->firstItem() ?? 0 }} - {{ $shifts->lastItem() ?? 0 }} dari {{ $shifts->total() }} data shift</small>
            <div>
                {{ $shifts->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
