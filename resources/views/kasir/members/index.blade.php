@extends('layouts.kasir')

@section('content')
<style>
    .text-brand-orange { color: #f26822 !important; }
    .btn-brand-orange { background-color: #f26822; color: white; border: none; }
    .btn-brand-orange:hover { background-color: #d95a1c; color: white; }
    .card-modern { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }

    /* Desain Input Pencarian */
    .search-input { border-color: #edf1f5; background-color: #f8f9fa; }
    .search-input:focus { border-color: #f26822; box-shadow: none; background-color: #fff; }
</style>

<div class="row mt-3">
    <div class="col-12">
        <!-- Header & Tombol Navigasi -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0 text-dark"><i class="fas fa-users text-brand-orange me-2"></i> Buku Pelanggan</h4>
            <div class="d-flex gap-2">
                <a href="{{ route('kasir.members.create') }}" class="btn btn-brand-orange rounded-pill px-4 shadow-sm fw-medium">
                    <i class="fas fa-plus me-1"></i> Daftar Baru
                </a>
                <a href="{{ route('kasir.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm fw-medium">
                    <i class="fas fa-home me-1"></i> Dashboard
                </a>
            </div>
        </div>

        <div class="card card-modern p-3">
            <div class="card-body p-1">

                <!-- FITUR PENCARIAN -->
                <div class="row mb-4">
                    <div class="col-md-6 col-lg-5 ms-auto">
                        <form action="{{ route('kasir.members.index') }}" method="GET">
                            <div class="input-group shadow-sm rounded-pill overflow-hidden border">
                                <input type="text" name="search" class="form-control search-input border-0 px-4"
                                       placeholder="Cari Nama, ID, atau Instagram..."
                                       value="{{ $search ?? '' }}" autocomplete="off">
                                <button class="btn btn-brand-orange px-4 fw-medium" type="submit">
                                    <i class="fas fa-search me-1"></i> Cari
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tabel Data Pelanggan -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">ID Member</th>
                                <th>Nama Lengkap</th>
                                <th>Akun Instagram</th>
                                <th>Status</th>
                                <th class="text-center">Kunjungan</th>
                                <th class="text-center">Perpanjangan</th>
                                <th class="text-center pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($members as $member)
                            <tr>
                                <td class="ps-3 fw-bold text-brand-orange">{{ $member->member_code }}</td>
                                <td class="fw-medium text-dark">{{ $member->name }}</td>
                                <td class="text-muted">{{ $member->instagram }}</td>
                                <td>
                                    @if($member->status == 'aktif')
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1">Aktif</span>
                                    @elseif($member->status == 'grace_period')
                                        <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-1 text-dark">Masa Tenggang</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border rounded-pill px-3 py-1 fw-bold">{{ $member->attendances_count }}x</span>
                                </td>
                                <td class="text-center">
                                    @if(str_starts_with($member->member_code, 'MEM-'))
                                        <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-1 fw-bold">{{ $member->renewal_count }}x</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center pe-3">
                                    @if(str_starts_with($member->member_code, 'MEM-'))
                                        <a href="{{ route('kasir.members.show', $member->id) }}" class="btn btn-light text-primary border shadow-sm rounded-pill px-3 btn-sm fw-medium">
                                            <i class="fas fa-eye me-1"></i> Cek Riwayat
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-search fs-2 mb-3 d-block text-light"></i>
                                        @if(!empty($search))
                                            Tidak ditemukan pelanggan dengan kata kunci "<strong>{{ $search }}</strong>".
                                        @else
                                            Belum ada pelanggan terdaftar.
                                        @endif
                                    </div>
                                </td>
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
