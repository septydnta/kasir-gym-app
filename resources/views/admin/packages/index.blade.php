@extends('layouts.admin')

@section('content')
<style>
    /* Custom Theme Styles */
    .text-brand-orange { color: #f26822 !important; }
    .bg-brand-orange { background: linear-gradient(135deg, #f26822 0%, #ff9259 100%) !important; }
    .btn-brand-orange { background-color: #f26822; color: white; border: none; transition: all 0.3s ease; }
    .btn-brand-orange:hover { background-color: #d95a1c; color: white; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(242, 104, 34, 0.2); }

    /* Modern Card Styles */
    .card-pricing { border: 1px solid #edf1f5; border-radius: 20px; transition: all 0.3s ease; background: #fff; }
    .card-pricing:hover { transform: translateY(-8px); box-shadow: 0 12px 30px rgba(0,0,0,0.06); border-color: #f26822; }

    /* Promo Ribbon */
    .ribbon-wrapper {
        width: 100px; height: 100px; overflow: hidden; position: absolute; top: -5px; right: -5px; z-index: 2;
    }
    .ribbon {
        font-weight: 700; font-size: 11px; text-transform: uppercase; text-align: center; line-height: 25px;
        transform: rotate(45deg); width: 140px; display: block; background: linear-gradient(135deg, #dc3545 0%, #ff4b5c 100%);
        color: white; box-shadow: 0 3px 10px rgba(0,0,0,0.1); position: absolute; top: 22px; right: -28px; letter-spacing: 1px;
    }

    /* Price Box */
    .price-box { background-color: #f8f9fa; border-radius: 16px; padding: 20px; margin-bottom: 20px; transition: 0.3s; }
    .price-box.promo-active { background-color: #fff0f1; border: 1px dashed #ffc8cc; }

    /* Form & Toggle */
    .form-control:focus, .form-select:focus { border-color: #f26822; box-shadow: 0 0 0 0.25rem rgba(242, 104, 34, 0.25); }
    .promo-toggle-box { background-color: #fdfdfd; border: 1px solid #edf1f5; transition: 0.3s; }
    .promo-toggle-box.active { border-color: #f26822; background-color: #fffaf7; }
</style>

<div class="container-fluid py-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1 text-dark"><i class="fas fa-tags text-brand-orange me-2"></i> Paket & Promo</h3>
            <span class="text-muted small">Kelola master data harga dan diskon keanggotaan gym</span>
        </div>
        <button type="button" class="btn btn-brand-orange px-4 rounded-pill shadow-sm fw-medium" data-bs-toggle="modal" data-bs-target="#createModal">
            <i class="fas fa-plus me-2"></i> Tambah Paket Baru
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <i class="fas fa-times-circle me-2"></i> {{ session('error') }}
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

    <div class="row g-4">
        @forelse($packages as $pkg)
        <div class="col-md-6 col-lg-4">
            <div class="card card-pricing h-100 position-relative overflow-hidden shadow-sm">

                @if($pkg->is_promo_active)
                    <div class="ribbon-wrapper"><div class="ribbon">PROMO SPESIAL</div></div>
                @endif

                <div class="card-body d-flex flex-column p-4 text-center">
                    <div class="mb-auto">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 shadow-sm"
                             style="width: 70px; height: 70px; font-size: 28px; background-color: {{ $pkg->is_promo_active ? '#ff4b5c' : '#f26822' }}; color: white;">
                            <i class="fas {{ $pkg->duration_days == 1 ? 'fa-walking' : 'fa-id-card-alt' }}"></i>
                        </div>

                        <h4 class="fw-bold text-dark mb-2">{{ $pkg->name }}</h4>
                        <span class="badge bg-light text-dark border border-secondary-subtle rounded-pill px-3 py-1 mb-4 shadow-sm">
                            <i class="far fa-clock text-muted me-1"></i> Masa Aktif: <strong>{{ $pkg->duration_days }} Hari</strong>
                        </span>

                        <div class="price-box {{ $pkg->is_promo_active ? 'promo-active' : '' }}">
                            @if($pkg->is_promo_active)
                                <div class="mb-1 text-muted">
                                    <span class="small fw-medium">Harga Normal: </span>
                                    <span class="text-decoration-line-through small fw-bold">Rp {{ number_format($pkg->price, 0, ',', '.') }}</span>
                                </div>
                                <h2 class="text-danger fw-bold mb-2">Rp {{ number_format($pkg->promo_price, 0, ',', '.') }}</h2>
                                <div class="badge bg-white text-danger border border-danger-subtle rounded-pill px-3 py-2 shadow-sm fw-medium w-100 mt-2">
                                    <i class="fas fa-stopwatch me-1"></i> Berakhir: {{ \Carbon\Carbon::parse($pkg->promo_end_date)->translatedFormat('d M Y') }}
                                </div>
                            @else
                                <span class="d-block text-muted small fw-medium mb-1">Harga Berlaku</span>
                                <h2 class="text-dark fw-bold mb-0 py-2">Rp {{ number_format($pkg->price, 0, ',', '.') }}</h2>
                            @endif
                        </div>
                    </div>

                    <div class="d-flex justify-content-center gap-2 mt-2 pt-3 border-top">
                        <button type="button" class="btn btn-light text-primary rounded-pill px-4 fw-medium border shadow-sm btn-edit flex-grow-1"
                            data-id="{{ $pkg->id }}"
                            data-name="{{ $pkg->name }}"
                            data-duration="{{ $pkg->duration_days }}"
                            data-price="{{ (int) $pkg->price }}"
                            data-ispromo="{{ $pkg->is_promo_active }}"
                            data-promoprice="{{ (int) $pkg->promo_price }}"
                            data-start="{{ $pkg->promo_start_date }}"
                            data-end="{{ $pkg->promo_end_date }}"
                            data-bs-toggle="modal" data-bs-target="#editModal">
                            <i class="fas fa-edit me-1"></i> Sesuaikan
                        </button>

                        <form action="{{ route('admin.packages.destroy', $pkg->id) }}" method="POST" onsubmit="return confirm('Peringatan: Menghapus paket ini akan menghilangkan datanya dari kasir. Yakin?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-light text-danger rounded-pill px-3 border shadow-sm h-100" title="Hapus Paket">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5 bg-white rounded-4 shadow-sm border-0 mt-3">
                <div class="text-brand-orange mb-3" style="font-size: 60px; opacity: 0.2;">
                    <i class="fas fa-tags"></i>
                </div>
                <h4 class="fw-bold text-dark">Belum ada paket latihan</h4>
                <p class="text-muted mb-4">Silakan tambah paket atau tiket harian baru agar kasir dapat memproses transaksi.</p>
                <button type="button" class="btn btn-brand-orange px-5 py-2 rounded-pill fw-bold shadow" data-bs-toggle="modal" data-bs-target="#createModal">
                    <i class="fas fa-plus me-2"></i> Buat Paket Pertama
                </button>
            </div>
        </div>
        @endforelse
    </div>
</div>

<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0 mt-3 mx-3">
                <h5 class="fw-bold mb-0"><i class="fas fa-plus-circle text-brand-orange me-2"></i> Tambah Paket Baru</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.packages.store') }}" method="POST">
                @csrf
                <div class="modal-body px-4 pt-4 pb-2">
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold text-uppercase">Nama Paket</label>
                        <input type="text" name="name" class="form-control form-control-lg rounded-3" placeholder="Contoh: Tiket Harian Umum" required>
                    </div>
                    <div class="row">
                        <div class="col-sm-5 mb-4">
                            <label class="form-label text-muted small fw-bold text-uppercase">Durasi (Hari)</label>
                            <input type="number" name="duration_days" class="form-control form-control-lg rounded-3" placeholder="Contoh: 1" required>
                        </div>
                        <div class="col-sm-7 mb-4">
                            <label class="form-label text-muted small fw-bold text-uppercase">Harga Normal (Rp)</label>
                            <input type="number" name="price" class="form-control form-control-lg rounded-3" placeholder="Contoh: 25000" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-medium border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-brand-orange rounded-pill px-5 fw-bold shadow-sm">Simpan Paket</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0 mt-3 mx-3">
                <h5 class="fw-bold mb-0"><i class="fas fa-edit text-primary me-2"></i> Edit Data & Promo</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm" method="POST">
                @csrf @method('PUT')
                <div class="modal-body px-4 pt-4 pb-2">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold text-uppercase">Nama Paket</label>
                        <input type="text" name="name" id="edit_name" class="form-control rounded-3" required>
                    </div>
                    <div class="row mb-4">
                        <div class="col-5">
                            <label class="form-label text-muted small fw-bold text-uppercase">Durasi (Hari)</label>
                            <input type="number" name="duration_days" id="edit_duration" class="form-control rounded-3" required>
                        </div>
                        <div class="col-7">
                            <label class="form-label text-muted small fw-bold text-uppercase">Harga Normal (Rp)</label>
                            <input type="number" name="price" id="edit_price" class="form-control rounded-3" required>
                        </div>
                    </div>

                    <div class="promo-toggle-box p-3 rounded-4 mb-3" id="promoContainer">
                        <div class="form-check form-switch mb-0 d-flex align-items-center">
                            <input class="form-check-input mt-0 fs-4" type="checkbox" role="switch" id="togglePromo" name="is_promo_active" style="cursor: pointer;">
                            <label class="form-check-label fw-bold ms-3" for="togglePromo" style="cursor: pointer; user-select: none;">Jalankan Program Diskon?</label>
                        </div>

                        <div id="promoFields" class="mt-4 pt-3 border-top border-secondary-subtle" style="display: none;">
                            <div class="mb-3">
                                <label class="form-label text-danger small fw-bold text-uppercase">Harga Diskon (Rp)</label>
                                <input type="number" name="promo_price" id="edit_promo_price" class="form-control form-control-lg rounded-3 border-danger shadow-none text-danger fw-bold" placeholder="Masukkan harga promo">
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label text-muted small fw-bold text-uppercase">Mulai Promo</label>
                                    <input type="date" name="promo_start_date" id="edit_start" class="form-control rounded-3">
                                </div>
                                <div class="col-6">
                                    <label class="form-label text-muted small fw-bold text-uppercase">Akhir Promo</label>
                                    <input type="date" name="promo_end_date" id="edit_end" class="form-control rounded-3">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-medium border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-brand-orange rounded-pill px-5 fw-bold shadow-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const editButtons = document.querySelectorAll('.btn-edit');
        const editForm = document.getElementById('editForm');

        // Elemen Promo
        const togglePromo = document.getElementById('togglePromo');
        const promoFields = document.getElementById('promoFields');
        const promoInputs = promoFields.querySelectorAll('input');
        const promoContainer = document.getElementById('promoContainer');

        // Fungsi mengubah UI saat promo diaktifkan
        function applyPromoUI(isActive) {
            if (isActive) {
                promoFields.style.display = 'block';
                promoContainer.classList.add('active');
                promoInputs.forEach(input => input.setAttribute('required', 'required'));
            } else {
                promoFields.style.display = 'none';
                promoContainer.classList.remove('active');
                promoInputs.forEach(input => input.removeAttribute('required'));
            }
        }

        // Listener Switch Toggle
        togglePromo.addEventListener('change', function() {
            applyPromoUI(this.checked);
        });

        // Listener Tombol Edit
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Isi Form Dasar
                editForm.action = `/admin/packages/${this.dataset.id}`;
                document.getElementById('edit_name').value = this.dataset.name;
                document.getElementById('edit_duration').value = this.dataset.duration;
                document.getElementById('edit_price').value = this.dataset.price;

                // Cek status promo dari database
                const isPromo = this.dataset.ispromo === '1';
                togglePromo.checked = isPromo;
                applyPromoUI(isPromo); // Terapkan UI sesuai status

                // Isi Form Promo
                document.getElementById('edit_promo_price').value = this.dataset.promoprice || '';

                // Pisahkan tanggal agar bisa masuk ke input type="date"
                if(this.dataset.start) document.getElementById('edit_start').value = this.dataset.start.split(' ')[0];
                if(this.dataset.end) document.getElementById('edit_end').value = this.dataset.end.split(' ')[0];
            });
        });
    });
</script>
@endsection
