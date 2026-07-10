@extends('layouts.admin')

@section('content')
<style>
    .text-brand-orange { color: #f26822 !important; }
    .card-modern { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }
    .table-hover tbody tr:hover { background-color: #fcfcfc; transition: 0.2s; }
    .table th { font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px; color: #6c757d; border-bottom: 2px solid #edf1f5; background-color: #f8f9fa; }
    .table td { vertical-align: middle; padding: 1rem 0.75rem; border-bottom: 1px solid #edf1f5; }
</style>

<div class="container-fluid py-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1 text-dark"><i class="fas fa-calendar-check text-brand-orange me-2"></i> Riwayat Kunjungan</h3>
            <span class="text-muted small">Pantau seluruh aktivitas kunjungan member bulanan dan harian</span>
        </div>
        
        <!-- Filter Tanggal -->
        <form action="{{ route('admin.attendances.index') }}" method="GET" class="d-flex align-items-center gap-2 bg-white p-2 rounded-pill shadow-sm border border-light">
            <span class="text-muted fw-bold small ps-2">Pilih Tanggal:</span>
            <input type="date" name="date" class="form-control form-control-sm border-0 bg-light rounded-pill px-3 fw-bold text-dark shadow-none" value="{{ $filterDate }}" onchange="this.form.submit()" style="cursor: pointer; max-width: 150px;">
        </form>
    </div>

    <div class="card card-modern p-2">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3 text-center" width="80">No</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Waktu Kunjungan</th>
                            <th>ID Member</th>
                            <th>Nama Pelanggan</th>
                            <th>Tipe Kunjungan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($visits as $index => $visit)
                        <tr>
                            <td class="text-center ps-3 text-muted fw-medium">{{ $visits->firstItem() + $index }}</td>
                            <td>
                                <span class="fw-bold text-dark"><i class="far fa-calendar-alt text-muted me-2"></i>{{ \Carbon\Carbon::parse($visit['time'])->translatedFormat('l, d M Y') }}</span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border rounded-pill px-3 py-2 fw-medium shadow-sm">
                                    <i class="far fa-clock text-brand-orange me-1"></i> {{ \Carbon\Carbon::parse($visit['time'])->format('H:i') }} WIB
                                </span>
                            </td>
                            <td>
                                <span class="fw-bold text-brand-orange">{{ $visit['member_code'] }}</span>
                            </td>
                            <td>
                                <span class="fw-medium text-dark">{{ $visit['member_name'] }}</span>
                            </td>
                            <td>
                                @if($visit['type'] == 'Member Bulanan')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill px-3 py-1 fw-bold"><i class="fas fa-id-card me-1"></i> Bulanan</span>
                                @else
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info-subtle rounded-pill px-3 py-1 fw-bold"><i class="fas fa-ticket-alt me-1"></i> Tiket Harian</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-calendar-times fs-2 mb-3 d-block text-light"></i>
                                    Tidak ada data kunjungan pada tanggal <strong>{{ \Carbon\Carbon::parse($filterDate)->translatedFormat('d F Y') }}</strong>.
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                {{ $visits->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>
</div>
@endsection
