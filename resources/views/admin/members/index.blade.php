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
    .table th { font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px; color: #6c757d; border-bottom: 2px solid #edf1f5; }
    .table td { vertical-align: middle; padding: 1rem 0.75rem; border-bottom: 1px solid #edf1f5; }

    /* Form Inputs */
    .form-control:focus, .form-select:focus { border-color: #f26822; box-shadow: 0 0 0 0.25rem rgba(242, 104, 34, 0.25); }
    .action-btn { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; transition: 0.2s; }
    .action-btn:hover { background-color: #e9ecef; }

    /* Search Bar */
    .search-input { background-color: #f8f9fa; }
    .search-input:focus { background-color: #fff; }
</style>

<div class="container-fluid py-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1 text-dark"><i class="fas fa-users text-brand-orange me-2"></i> Data Pelanggan</h3>
            <span class="text-muted small">Kelola informasi keanggotaan dan awasi riwayat paket Hasya Gym</span>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <!-- Tombol Impor Baru -->
            <button type="button" class="btn btn-brand-orange px-4 rounded-pill shadow-sm fw-medium" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="fas fa-file-import me-2"></i> Impor Data (Excel)
            </button>

            <a href="{{ route('admin.members.export.excel') }}" class="btn btn-outline-success px-4 rounded-pill shadow-sm fw-medium">
                <i class="fas fa-file-excel me-2"></i> Ekspor Excel
            </a>
            <a href="{{ route('admin.members.export.pdf') }}" class="btn btn-outline-danger px-4 rounded-pill shadow-sm fw-medium">
                <i class="fas fa-file-pdf me-2"></i> Cetak PDF
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card card-modern p-2">
        <div class="card-body">

            <div class="row mb-4">
                <div class="col-md-6 col-lg-4 ms-auto">
                    <form action="{{ route('admin.members.index') }}" method="GET" class="mb-0">
                        <div class="input-group shadow-sm rounded-pill overflow-hidden border">
                            <input type="text" name="search" class="form-control search-input border-0 px-4"
                                   placeholder="Cari Nama, ID, atau Instagram..."
                                   value="{{ request('search') }}" autocomplete="off">
                            <button class="btn btn-brand-orange px-4 fw-medium" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">ID Member</th>
                            <th>Nama Lengkap</th>
                            <th>Akun Instagram</th>
                            <th>Paket Terakhir</th>
                            <th class="text-center">Kunjungan</th>
                            <th>Status</th>
                            <th class="text-center pe-3">Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $member)
                        <tr>
                            <td class="ps-3 fw-bold text-brand-orange">{{ $member->member_code }}</td>
                            <td>
                                <span class="fw-bold text-dark d-block">{{ $member->name }}</span>
                                <small class="text-muted">{{ $member->age }} Tahun</small>
                            </td>
                            <td>
                                <span class="text-muted"><i class="fab fa-instagram me-1"></i> {{ $member->instagram }}</span>
                            </td>
                            <td>
                                @php $latestTx = $member->membershipTransactions->first(); @endphp
                                @if($latestTx && $latestTx->package)
                                    <span class="fw-semibold text-dark">{{ $latestTx->package->name }}</span><br>
                                    <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> S/d: {{ \Carbon\Carbon::parse($latestTx->active_until)->format('d M Y') }}</small>
                                @else
                                    <span class="badge bg-light text-muted border fw-normal">Belum ada paket</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border rounded-pill px-3 py-1 fw-bold">{{ $member->attendances_count }}x</span>
                            </td>
                            <td>
                                @if($member->status == 'aktif')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-1 rounded-pill fw-medium">Aktif</span>
                                @elseif($member->status == 'grace_period')
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning px-3 py-1 rounded-pill fw-medium text-dark">Masa Tenggang</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-3 py-1 rounded-pill fw-medium">Tidak Aktif</span>
                                @endif
                            </td>
                            <td class="text-center pe-3">
                                @if(str_starts_with($member->member_code, 'MEM-'))
                                    <a href="{{ route('admin.members.show', $member->id) }}" class="btn btn-light text-success action-btn shadow-sm border" title="Lihat Buku Rapor">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <button type="button" class="btn btn-light text-primary action-btn btn-edit shadow-sm border"
                                        data-id="{{ $member->id }}"
                                        data-name="{{ $member->name }}"
                                        data-instagram="{{ $member->instagram }}"
                                        data-age="{{ $member->age }}"
                                        data-status="{{ $member->status }}"
                                        data-bs-toggle="modal" data-bs-target="#editModal" title="Koreksi Data">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                @endif

                                <form action="{{ route('admin.members.destroy', $member->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Peringatan: Menghapus member ini akan menghapus seluruh riwayat transaksi dan absensinya. Yakin ingin melanjutkan?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-light text-danger action-btn shadow-sm border" title="Hapus Permanen">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-search fs-2 mb-3 d-block text-light"></i>
                                    @if(request()->has('search'))
                                        Tidak ditemukan pelanggan dengan kata kunci "<strong>{{ request('search') }}</strong>".
                                    @else
                                        Belum ada data member yang didaftarkan oleh Kasir.
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                {{-- {{ $members->appends(['search' => request('search')])->links() }} --}}
            </div>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- MODAL KOREKSI MEMBER                           -->
<!-- ============================================== -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0 mt-2 mx-2">
                <h5 class="modal-title fw-bold">Koreksi Data Pelanggan</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="POST">
                @csrf @method('PUT')
                <div class="modal-body px-4 pt-4">
                    <div class="alert bg-warning bg-opacity-10 border border-warning-subtle text-dark rounded-3 small mb-4">
                        <i class="fas fa-info-circle text-warning me-1"></i> Admin memiliki wewenang untuk mengubah status keanggotaan (Aktif/Tidak Aktif) secara manual jika diperlukan.
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-medium">Nama Lengkap</label>
                        <input type="text" name="name" id="edit_name" class="form-control rounded-3" required>
                    </div>
                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label class="form-label text-muted small fw-medium">Akun Instagram</label>
                            <input type="text" name="instagram" id="edit_instagram" class="form-control rounded-3" placeholder="@username" required>
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="form-label text-muted small fw-medium">Usia (Tahun)</label>
                            <input type="number" name="age" id="edit_age" class="form-control rounded-3" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label text-muted small fw-medium">Status Keanggotaan</label>
                        <select name="status" id="edit_status" class="form-select rounded-3">
                            <option value="aktif">Aktif</option>
                            <option value="tidak aktif">Tidak Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-medium" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-brand-orange rounded-pill px-4 fw-medium">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- MODAL IMPOR EXCEL (CSV)                        -->
<!-- ============================================== -->
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0 mt-3 mx-3">
                <h5 class="fw-bold mb-0"><i class="fas fa-file-import text-brand-orange me-2"></i> Impor Data Member</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.members.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body px-4 pt-4 pb-2">
                    <div class="alert bg-primary bg-opacity-10 border border-primary-subtle text-dark rounded-4 mb-4">
                        <strong>Langkah-langkah Impor:</strong>
                        <ol class="mb-0 mt-2 small ps-3">
                            <li>Unduh template file yang disediakan di bawah.</li>
                            <li>Isi data member menggunakan Microsoft Excel (jangan ubah baris paling atas / header).</li>
                            <li>Simpan file di Excel dengan format <strong>Excel Workbook (*.xlsx)</strong> atau CSV.</li>
                            <li>Unggah file tersebut pada kolom di bawah ini.</li>
                        </ol>
                    </div>

                    <div class="text-center mb-4">
                        <a href="{{ route('admin.members.template') }}" class="btn btn-sm btn-outline-primary rounded-pill fw-medium">
                            <i class="fas fa-download me-1"></i> Unduh Template Excel (.xlsx)
                        </a>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small text-uppercase">Unggah File Excel/CSV <span class="text-danger">*</span></label>
                        <input type="file" name="file" class="form-control form-control-lg rounded-3 border-primary shadow-none" accept=".xlsx, .xls, .csv" required>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold text-uppercase shadow-sm border" data-bs-dismiss="modal" style="font-size: 0.75rem;">Batal</button>
                    <button type="submit" class="btn btn-brand-orange rounded-pill px-5 fw-bold text-uppercase shadow-sm" style="font-size: 0.75rem;">Mulai Impor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const editButtons = document.querySelectorAll('.btn-edit');
        const editForm = document.getElementById('editForm');

        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                editForm.action = `/admin/members/${this.dataset.id}`;
                document.getElementById('edit_name').value = this.dataset.name;
                document.getElementById('edit_instagram').value = this.dataset.instagram;
                document.getElementById('edit_age').value = this.dataset.age;
                document.getElementById('edit_status').value = this.dataset.status;
            });
        });
    });
</script>
@endsection
