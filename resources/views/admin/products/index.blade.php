@extends('layouts.admin')

@section('content')
<style>
    /* Custom Theme Styles */
    .text-brand-orange { color: #f26822 !important; }
    .bg-brand-orange { background: linear-gradient(135deg, #f26822 0%, #ff9259 100%) !important; }
    .btn-brand-orange { background-color: #f26822; color: white; border: none; transition: all 0.3s ease; }
    .btn-brand-orange:hover { background-color: #d95a1c; color: white; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(242, 104, 34, 0.2); }

    /* Modern Card & Table */
    .card-modern { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }
    .table-hover tbody tr:hover { background-color: #fdfdfd; transition: 0.2s; }
    .table th { font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px; color: #6c757d; border-bottom: 2px solid #edf1f5; }
    .table td { vertical-align: middle; padding: 1rem 0.75rem; border-bottom: 1px solid #edf1f5; }

    /* Form Inputs & Buttons */
    .form-control:focus, .form-select:focus { border-color: #f26822; box-shadow: 0 0 0 0.25rem rgba(242, 104, 34, 0.25); }
    .action-btn { width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; transition: 0.2s; }
    .action-btn:hover { background-color: #e9ecef; transform: translateY(-1px); }

    /* Search Bar */
    .search-input { background-color: #f8f9fa; }
    .search-input:focus { background-color: #fff; }

    /* Styling Foto Thumbnail */
    .product-thumb { width: 48px; height: 48px; object-fit: cover; border-radius: 10px; border: 1px solid #edf1f5; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
    .product-placeholder { width: 48px; height: 48px; border-radius: 10px; background-color: #f8f9fa; border: 1px dashed #ccc; display: flex; align-items: center; justify-content: center; color: #aaa; }
</style>

<div class="container-fluid py-3">
    <!-- Header Page -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1 text-dark"><i class="fas fa-box-open text-brand-orange me-2"></i> Data Produk F&B</h3>
            <span class="text-muted small">Kelola inventaris makanan, minuman, dan harga jual di etalase Kasir</span>
        </div>
        <button type="button" class="btn btn-brand-orange px-4 py-2 rounded-pill shadow-sm fw-bold" data-bs-toggle="modal" data-bs-target="#createModal">
            <i class="fas fa-plus me-2"></i> Tambah Produk Baru
        </button>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card card-modern p-2">
        <div class="card-body">

            <!-- Search Bar Fungsional -->
            <div class="row mb-4">
                <div class="col-md-6 col-lg-4 ms-auto">
                    <form action="{{ route('admin.products.index') }}" method="GET" class="mb-0">
                        <div class="input-group shadow-sm rounded-pill overflow-hidden border">
                            <input type="text" name="search" class="form-control search-input border-0 px-4"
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
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3 text-center" width="70">Foto</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga Jual</th>
                            <th class="text-center">Stok</th>
                            <th>Kedaluwarsa</th>
                            <th class="text-center pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td class="ps-3 text-center">
                                @if($product->image)
                                    <img src="{{ \App\Support\MediaStorage::url($product->image) }}" class="product-thumb" alt="Foto">
                                @else
                                    <div class="product-placeholder"><i class="fas fa-image"></i></div>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-dark d-block">{{ $product->name }}</span>
                            </td>
                            <td>
                                @if($product->type == 'makanan')
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle rounded-pill px-3 py-1 fw-medium"><i class="fas fa-hamburger me-1"></i> Makanan</span>
                                @else
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info-subtle rounded-pill px-3 py-1 fw-medium"><i class="fas fa-coffee me-1"></i> Minuman</span>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-brand-orange">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            </td>
                            <td class="text-center">
                                @if($product->stock <= 5)
                                    <span class="badge bg-danger border border-danger rounded-pill px-3 py-1 shadow-sm" title="Stok Kritis! Segera Restock" data-bs-toggle="tooltip">
                                        <i class="fas fa-exclamation-triangle me-1"></i> {{ $product->stock }}
                                    </span>
                                @else
                                    <span class="badge bg-light text-dark border rounded-pill px-3 py-1 fw-medium">{{ $product->stock }}</span>
                                @endif
                            </td>
                            <td>
                                @if($product->expiry_date)
                                    @php
                                        $isExpired = \Carbon\Carbon::parse($product->expiry_date)->isPast();
                                        $isWarning = \Carbon\Carbon::parse($product->expiry_date)->diffInDays(now()) <= 30 && !$isExpired;
                                    @endphp

                                    @if($isExpired)
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle rounded-pill px-3 py-1 fw-bold"><i class="fas fa-times-circle me-1"></i> Kadaluarsa: {{ \Carbon\Carbon::parse($product->expiry_date)->translatedFormat('d M Y') }}</span>
                                    @elseif($isWarning)
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle rounded-pill px-3 py-1 fw-bold"><i class="fas fa-exclamation-circle me-1"></i> {{ \Carbon\Carbon::parse($product->expiry_date)->translatedFormat('d M Y') }}</span>
                                    @else
                                        <span class="text-muted small fw-medium">{{ \Carbon\Carbon::parse($product->expiry_date)->translatedFormat('d M Y') }}</span>
                                    @endif
                                @else
                                    <span class="text-muted fst-italic small">-</span>
                                @endif
                            </td>
                            <td class="text-center pe-3">
                                <button type="button" class="btn btn-light text-primary action-btn shadow-sm border btn-edit"
                                    data-id="{{ $product->id }}"
                                    data-name="{{ $product->name }}"
                                    data-type="{{ $product->type }}"
                                    data-price="{{ (int) $product->price }}"
                                    data-stock="{{ $product->stock }}"
                                    data-expiry="{{ $product->expiry_date }}"
                                    data-bs-toggle="modal" data-bs-target="#editModal" title="Edit Produk">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini secara permanen dari etalase kasir?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-light text-danger action-btn shadow-sm border" title="Hapus Produk">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-box-open fs-2 mb-3 d-block text-light"></i>
                                    @if(request()->has('search'))
                                        Tidak ditemukan produk dengan kata kunci "<strong>{{ request('search') }}</strong>".
                                    @else
                                        Belum ada produk F&B yang didaftarkan.
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Placeholder -->
            <div class="mt-4 d-flex justify-content-end">
                {{-- {{ $products->appends(['search' => request('search')])->links() }} --}}
            </div>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- MODAL TAMBAH PRODUK                            -->
<!-- ============================================== -->
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0 mt-3 mx-3">
                <h5 class="fw-bold mb-0"><i class="fas fa-plus-circle text-brand-orange me-2"></i> Tambah Produk F&B</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body px-4 pt-4 pb-2">
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold text-uppercase">Foto Produk</label>
                        <input type="file" name="image" class="form-control form-control-lg rounded-3" accept="image/*">
                        <small class="text-muted mt-1 d-block" style="font-size: 11px;"><i class="fas fa-info-circle me-1"></i> Maksimal 2MB. Format: JPG, PNG</small>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold text-uppercase">Nama Produk</label>
                        <input type="text" name="name" class="form-control form-control-lg rounded-3" placeholder="Contoh: Air Mineral 600ml" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label text-muted small fw-bold text-uppercase">Kategori</label>
                            <select name="type" class="form-select form-select-lg rounded-3" required>
                                <option value="minuman">Minuman</option>
                                <option value="makanan">Makanan/Suplemen</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label text-muted small fw-bold text-uppercase">Harga Jual (Rp)</label>
                            <input type="number" name="price" class="form-control form-control-lg rounded-3" placeholder="Contoh: 5000" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label text-muted small fw-bold text-uppercase">Stok Awal</label>
                            <input type="number" name="stock" class="form-control form-control-lg rounded-3" placeholder="0" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label text-muted small fw-bold text-uppercase">Tanggal Kedaluwarsa</label>
                            <input type="date" name="expiry_date" class="form-control form-control-lg rounded-3">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-medium border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-brand-orange rounded-pill px-5 fw-bold shadow-sm">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- MODAL EDIT PRODUK                              -->
<!-- ============================================== -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0 mt-3 mx-3">
                <h5 class="fw-bold mb-0"><i class="fas fa-edit text-primary me-2"></i> Edit Data Produk</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-body px-4 pt-4 pb-2">
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold text-uppercase">Ganti Foto Produk</label>
                        <input type="file" name="image" class="form-control form-control-lg rounded-3" accept="image/*">
                        <small class="text-muted mt-1 d-block" style="font-size: 11px;"><i class="fas fa-info-circle me-1"></i> Biarkan kosong jika tidak ingin mengganti foto saat ini</small>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold text-uppercase">Nama Produk</label>
                        <input type="text" name="name" id="edit_name" class="form-control form-control-lg rounded-3" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label text-muted small fw-bold text-uppercase">Kategori</label>
                            <select name="type" id="edit_type" class="form-select form-select-lg rounded-3" required>
                                <option value="minuman">Minuman</option>
                                <option value="makanan">Makanan/Suplemen</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label text-muted small fw-bold text-uppercase">Harga Jual (Rp)</label>
                            <input type="number" name="price" id="edit_price" class="form-control form-control-lg rounded-3" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label text-muted small fw-bold text-uppercase">Update Stok</label>
                            <input type="number" name="stock" id="edit_stock" class="form-control form-control-lg rounded-3" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label text-muted small fw-bold text-uppercase">Tanggal Kedaluwarsa</label>
                            <input type="date" name="expiry_date" id="edit_expiry" class="form-control form-control-lg rounded-3">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-medium border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-brand-orange rounded-pill px-5 fw-bold shadow-sm">Update Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Inisialisasi Tooltip Bootstrap (Untuk Icon Warning)
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // Logika Lempar Data ke Modal Edit
        const editButtons = document.querySelectorAll('.btn-edit');
        const editForm = document.getElementById('editForm');

        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                editForm.action = `/admin/products/${this.dataset.id}`;
                document.getElementById('edit_name').value = this.dataset.name;
                document.getElementById('edit_type').value = this.dataset.type;
                document.getElementById('edit_price').value = this.dataset.price;
                document.getElementById('edit_stock').value = this.dataset.stock;

                if(this.dataset.expiry && this.dataset.expiry !== 'null') {
                    document.getElementById('edit_expiry').value = this.dataset.expiry.split(' ')[0];
                } else {
                    document.getElementById('edit_expiry').value = '';
                }
            });
        });
    });
</script>
@endsection
