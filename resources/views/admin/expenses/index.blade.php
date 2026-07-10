@extends('layouts.admin')

@section('title', 'Catat Pengeluaran')

@section('content')
<style>
    /* Custom Hasya Gym Theme Colors */
    .text-brand-orange { color: #f26822 !important; }
    .bg-brand-orange { background-color: #f26822 !important; }
    .bg-brand-orange-subtle { background-color: rgba(242, 104, 34, 0.1) !important; }
    .border-brand-orange-subtle { border-color: rgba(242, 104, 34, 0.2) !important; }

    .btn-brand-orange { background-color: #f26822; color: white; border: none; transition: all 0.3s ease; }
    .btn-brand-orange:hover { background-color: #d95a1c; color: white; transform: translateY(-1px); box-shadow: 0 4px 10px rgba(242, 104, 34, 0.2); }

    /* Fokus Input Modern */
    .form-control:focus, .form-select:focus {
        background-color: #fff !important;
        border: 1px solid #f26822 !important;
        box-shadow: 0 0 0 0.25rem rgba(242, 104, 34, 0.15) !important;
    }
</style>

<div class="container-fluid py-3">

    {{-- ACTION BAR (Header Kompak & Info Total) --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4 p-4">

            {{-- Title & Subtitle --}}
            <div>
                <h4 class="fw-black text-dark text-uppercase mb-1 tracking-tight" style="letter-spacing: -0.5px;">
                    Catat <span class="text-brand-orange">Pengeluaran</span>
                </h4>
                <p class="text-secondary fw-medium mb-0 small" style="font-size: 0.8rem;">
                    Pantau biaya operasional (listrik, air, maintenance) untuk laporan keuangan yang akurat.
                </p>
            </div>

            {{-- Info Box Total Pengeluaran Bulan Ini --}}
            @php
                $totalBulanIni = \App\Models\Expense::whereMonth('expense_date', date('m'))
                                    ->whereYear('expense_date', date('Y'))
                                    ->sum('amount');
            @endphp
            <div class="d-flex align-items-center gap-3 bg-brand-orange-subtle px-4 py-3 rounded-4 border border-brand-orange-subtle shadow-sm">
                <div class="rounded-circle bg-white text-brand-orange d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px;">
                    <i class="fas fa-arrow-up" style="font-size: 1rem;"></i>
                </div>
                <div>
                    <p class="text-brand-orange fw-bold text-uppercase mb-0" style="font-size: 0.65rem; letter-spacing: 1px;">Total Bulan Ini</p>
                    <h5 class="fw-bolder text-brand-orange mb-0" style="letter-spacing: -0.5px;">Rp{{ number_format($totalBulanIni, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
    </div>

    {{-- ALERT NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm px-4 py-3 mb-4 d-flex align-items-center gap-3" role="alert">
            <i class="fas fa-check-circle fs-4"></i>
            <div class="fw-medium" style="font-size: 0.85rem;">{{ session('success') }}</div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- MAIN GRID: Form (Kiri) & Tabel (Kanan) --}}
    <div class="row g-4 h-100">

        {{-- KOLOM KIRI: Form Input (1/3) --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="card-header bg-light border-bottom p-4">
                    <h6 class="mb-0 fw-bolder text-uppercase text-dark d-flex align-items-center gap-2" style="font-size: 0.8rem; letter-spacing: 1px;">
                        <span class="bg-brand-orange rounded-pill" style="width: 6px; height: 16px;"></span> Form Pengeluaran
                    </h6>
                </div>

                <div class="card-body p-4 bg-white">
                    <form action="{{ route('admin.expenses.store') }}" method="POST" class="row g-4">
                        @csrf

                        {{-- Tanggal --}}
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2" style="font-size: 0.7rem; letter-spacing: 1px;">Tanggal Bon/Struk <span class="text-danger">*</span></label>
                            <input type="date" name="expense_date" required value="{{ date('Y-m-d') }}"
                                class="form-control form-control-lg bg-light border-0 shadow-none px-3 py-2 fw-bold text-dark" style="font-size: 0.9rem;">
                        </div>

                        {{-- Kategori / Judul --}}
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2" style="font-size: 0.7rem; letter-spacing: 1px;">Kategori / Judul <span class="text-danger">*</span></label>
                            <select name="title" class="form-select form-select-lg bg-light border-0 shadow-none px-3 py-2 fw-medium text-dark" style="font-size: 0.9rem;" required>
                                <option value="" disabled selected>Pilih kategori...</option>
                                <option value="Listrik & Air">Tagihan Listrik & Air</option>
                                <option value="Internet / WiFi">Internet / WiFi</option>
                                <option value="Perawatan Alat (Maintenance)">Perawatan Alat Gym</option>
                                <option value="Gaji Karyawan">Gaji Karyawan</option>
                                <option value="Kebersihan">Kebersihan (Cleaning)</option>
                                <option value="Operasional Lainnya">Operasional Lainnya</option>
                            </select>
                        </div>

                        {{-- Nominal --}}
                        <div class="col-12">
                            <label class="form-label fw-bold text-brand-orange text-uppercase mb-2" style="font-size: 0.7rem; letter-spacing: 1px;">Nominal (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-brand-orange-subtle border-0 text-brand-orange fw-bold px-3" style="font-size: 0.9rem;">Rp</span>
                                <input type="number" name="amount" required min="1" placeholder="Misal: 500000"
                                    class="form-control bg-light border-0 shadow-none py-2 fw-bolder text-brand-orange" style="font-size: 1rem;">
                            </div>
                        </div>

                        {{-- Keterangan / Notes --}}
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary text-uppercase mb-2" style="font-size: 0.7rem; letter-spacing: 1px;">Catatan (Opsional)</label>
                            <textarea name="notes" rows="3" placeholder="Rincian pengeluaran, misal: Bayar tagihan PLN bulan Agustus..."
                                class="form-control bg-light border-0 shadow-none px-3 py-2 fw-medium text-dark" style="font-size: 0.85rem;"></textarea>
                        </div>

                        {{-- Action Button --}}
                        <div class="col-12 pt-2 mt-2">
                            <button type="submit" class="btn btn-brand-orange btn-lg px-4 py-3 fw-bold text-uppercase w-100 shadow-sm" style="font-size: 0.8rem; letter-spacing: 1px;">
                                <i class="fas fa-save me-2"></i> Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: Tabel Riwayat (2/3) --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 d-flex flex-column">
                <div class="card-header bg-light border-bottom p-4 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bolder text-uppercase text-dark d-flex align-items-center gap-2" style="font-size: 0.8rem; letter-spacing: 1px;">
                        <i class="fas fa-history text-secondary"></i> Histori Operasional
                    </h6>
                    <span class="badge bg-white text-secondary border shadow-sm px-3 py-2 text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">
                        Total: {{ $expenses->total() }} Data
                    </span>
                </div>

                <div class="table-responsive flex-grow-1 bg-white">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light text-secondary text-uppercase" style="font-size: 0.75rem;">
                            <tr>
                                <th class="px-4 py-3">Tanggal & User</th>
                                <th class="px-4 py-3">Rincian Pengeluaran</th>
                                <th class="px-4 py-3 text-end">Nominal</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($expenses as $exp)
                                <tr>
                                    {{-- Tanggal & Pencatat --}}
                                    <td class="px-4 py-3">
                                        <div class="fw-bold text-dark" style="font-size: 0.85rem;">{{ \Carbon\Carbon::parse($exp->expense_date)->translatedFormat('d M Y') }}</div>
                                        <div class="text-muted fw-bold text-uppercase mt-1 d-flex align-items-center gap-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">
                                            <i class="fas fa-user-circle"></i> {{ $exp->user->name ?? 'Sistem' }}
                                        </div>
                                    </td>

                                    {{-- Kategori & Rincian --}}
                                    <td class="px-4 py-3 text-truncate" style="max-width: 250px;">
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle px-2 py-1 mb-1 text-uppercase" style="font-size: 0.6rem; letter-spacing: 1px;">
                                            {{ $exp->title }}
                                        </span>
                                        <div class="text-secondary fw-medium mt-1 text-truncate" style="font-size: 0.8rem;" title="{{ $exp->notes }}">
                                            {{ $exp->notes ?? '-' }}
                                        </div>
                                    </td>

                                    {{-- Nominal --}}
                                    <td class="px-4 py-3 text-end">
                                        <span class="badge bg-brand-orange-subtle text-brand-orange border border-brand-orange-subtle px-3 py-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                            - Rp{{ number_format($exp->amount, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    {{-- Aksi Hapus --}}
                                    <td class="px-4 py-3 text-center">
                                        <form action="{{ route('admin.expenses.destroy', $exp->id) }}" method="POST" onsubmit="return confirm('Hapus data pengeluaran ini secara permanen?');" class="d-inline-block">
                                            @csrf @method('DELETE')
                                            <button type="submit" title="Hapus Data" class="btn btn-sm btn-light border text-danger shadow-sm d-flex align-items-center justify-content-center mx-auto" style="width: 32px; height: 32px; border-radius: 8px;">
                                                <i class="fas fa-trash-alt" style="font-size: 0.75rem;"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-5 text-center">
                                        <div class="d-flex flex-column align-items-center justify-content-center py-5">
                                            <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center text-success mb-3 shadow-sm" style="width: 56px; height: 56px;">
                                                <i class="fas fa-check-double fs-4"></i>
                                            </div>
                                            <p class="fw-bold text-dark text-uppercase mb-1" style="font-size: 0.85rem; letter-spacing: 1px;">Aman, Tidak Ada Pengeluaran</p>
                                            <p class="text-muted small mb-0" style="font-size: 0.75rem;">Belum ada biaya operasional yang dicatat ke dalam sistem.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($expenses->hasPages())
                    <div class="card-footer bg-light border-top p-3">
                        {{ $expenses->links() }}
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
