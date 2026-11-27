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

    /* Utilities */
    .form-control:focus { border-color: #f26822; box-shadow: 0 0 0 0.25rem rgba(242, 104, 34, 0.25); }
    .stock-critical { background-color: #fff5f5; border-left: 4px solid #dc3545; }
    .product-thumb { width: 45px; height: 45px; object-fit: cover; border-radius: 8px; border: 1px solid #edf1f5; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
</style>

<div class="container-fluid py-3">
    <!-- Header Page -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1 text-dark"><i class="fas fa-boxes text-brand-orange me-2"></i> Manajemen Stok F&B</h3>
            <span class="text-muted small">Pantau status inventaris dan lakukan restock barang masuk</span>
        </div>
        <button class="btn btn-outline-secondary rounded-pill px-4 shadow-sm fw-medium bg-white">
            <i class="fas fa-print me-2"></i> Cetak Laporan Stok
        </button>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card card-modern p-2">
        <div class="card-body">

            <!-- Search Bar -->
            <div class="row mb-4">
                <div class="col-md-6 col-lg-4 ms-auto">
                    <form action="{{ route('admin.stocks.index') }}" method="GET" class="mb-0">
                        <div class="input-group shadow-sm rounded-pill overflow-hidden border">
                            <input type="text" name="search" class="form-control border-0 px-4"
                                   placeholder="Cari nama produk..."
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
                    <thead>
                        <tr>
                            <th class="ps-3 text-center" width="70">Foto</th>
                            <th>Nama Produk & Kategori</th>
                            <th class="text-center">Sisa Stok Saat Ini</th>
                            <th>Status Inventaris</th>
                            <th class="text-center pe-3">Aksi Restock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        @php $isCritical = $product->stock <= 5; @endphp

                        <tr class="{{ $isCritical ? 'stock-critical' : '' }}">
                            <td class="ps-3 text-center">
                                @if($product->image)
                                    <img src="{{ \App\Support\MediaStorage::url($product->image) }}" class="product-thumb" alt="Foto">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center text-muted rounded-3 mx-auto" style="width: 45px; height: 45px; border: 1px dashed #ccc;">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-dark d-block">{{ $product->name }}</span>
                                <small class="text-muted text-capitalize">{{ $product->type }}</small>
                            </td>
                            <td class="text-center">
                                <span class="fs-4 fw-bold {{ $isCritical ? 'text-danger' : 'text-dark' }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td>
                                @if($isCritical)
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle rounded-pill px-3 py-1 fw-bold">
                                        <i class="fas fa-exclamation-triangle me-1"></i> Stok Kritis
                                    </span>
                                @elseif($product->stock <= 15)
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle rounded-pill px-3 py-1 fw-medium">
                                        <i class="fas fa-info-circle me-1"></i> Menipis
                                    </span>
                                @else
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill px-3 py-1 fw-medium">
                                        <i class="fas fa-check-circle me-1"></i> Stok Aman
                                    </span>
                                @endif
                            </td>
                            <td class="text-center pe-3">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-medium shadow-sm btn-restock"
                                    data-id="{{ $product->id }}"
                                    data-name="{{ $product->name }}"
                                    data-stock="{{ $product->stock }}"
                                    data-bs-toggle="modal" data-bs-target="#restockModal">
                                    <i class="fas fa-plus me-1"></i> Tambah Stok
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-box-open fs-2 mb-3 d-block text-light"></i>
                                Belum ada data produk untuk dipantau stoknya.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4 d-flex justify-content-end">
                {{ $products->appends(['search' => request('search')])->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- MODAL TAMBAH STOK (RESTOCK)                    -->
<!-- ============================================== -->
<div class="modal fade" id="restockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0 mt-3 mx-3">
                <h5 class="fw-bold mb-0"><i class="fas fa-box text-brand-orange me-2"></i> Form Stok Masuk</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <form id="restockForm" method="POST">
                @csrf
                <div class="modal-body px-4 pt-4 pb-2">

                    <div class="alert bg-light border text-dark rounded-3 mb-4 d-flex align-items-center">
                        <i class="fas fa-info-circle text-primary fs-4 me-3"></i>
                        <div>
                            <small class="text-muted d-block">Produk Terpilih:</small>
                            <strong id="display_product_name" class="fs-5">Nama Produk</strong>
                            <div class="text-muted small mt-1">Sisa Stok di Etalase: <strong id="display_current_stock" class="text-dark">0</strong> item</div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold text-uppercase">Jumlah Barang Masuk <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-plus"></i></span>
                            <input type="number" name="added_stock" class="form-control form-control-lg border-start-0 ps-0 rounded-end-3" placeholder="Masukkan jumlah stok baru" required min="1">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold text-uppercase">Perbarui Tanggal Kedaluwarsa (Opsional)</label>
                        <input type="date" name="expiry_date" class="form-control form-control-lg rounded-3">
                        <small class="text-muted" style="font-size: 11px;">Isi jika barang yang baru masuk memiliki masa kedaluwarsa yang berbeda.</small>
                    </div>

                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-medium border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-brand-orange rounded-pill px-5 fw-bold shadow-sm">Simpan Stok Masuk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const restockButtons = document.querySelectorAll('.btn-restock');
        const restockForm = document.getElementById('restockForm');

        restockButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Update URL Form dengan ID Produk
                restockForm.action = `/admin/stocks/${this.dataset.id}/add`;

                // Ubah Teks UI di dalam Modal
                document.getElementById('display_product_name').innerText = this.dataset.name;
                document.getElementById('display_current_stock').innerText = this.dataset.stock;
            });
        });
    });
</script>
@endsection
