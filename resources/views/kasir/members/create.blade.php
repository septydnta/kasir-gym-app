@extends('layouts.kasir')

@section('content')
<style>
    .text-brand-orange { color: #f26822 !important; }
    .bg-brand-orange { background-color: #f26822 !important; }
    .bg-brand-orange-subtle { background-color: rgba(242, 104, 34, 0.08) !important; }

    .card-modern { border: 1px solid #edf1f5; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.02); }

    .form-control:focus { border-color: #f26822; box-shadow: 0 0 0 0.25rem rgba(242, 104, 34, 0.15); }
    .form-label { font-size: 0.85rem; font-weight: 600; color: #4b5563; }

    .btn-outline-brand-orange { border: 1px solid #f26822; color: #f26822; background: transparent; font-weight: 500; }
    .btn-outline-brand-orange:hover { background-color: rgba(242, 104, 34, 0.1); color: #f26822; }
    .btn-check:checked + .btn-outline-brand-orange { background-color: #f26822; color: white; box-shadow: 0 4px 10px rgba(242, 104, 34, 0.2); }

    .pkg-label { border: 1.5px solid #edf1f5; transition: all 0.2s; cursor: pointer; height: 100%; display: flex; flex-direction: column; justify-content: center;}
    .pkg-label:hover { border-color: #ffb894; background-color: #fffaf7; }
    .btn-check:checked + .pkg-label { border-color: #f26822; background-color: rgba(242, 104, 34, 0.05); }

    .summary-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .summary-item { background-color: #f8f9fa; border-radius: 10px; padding: 0.8rem 1rem; }
    .summary-label { font-size: 0.75rem; color: #6b7280; font-weight: 600; margin-bottom: 0.2rem; }
    .summary-value { font-size: 0.95rem; font-weight: 700; color: #111827; }
</style>

<div class="row mt-3">
    <div class="col-12 mb-3">
        <a href="{{ route('kasir.members.index') }}" class="btn btn-light border rounded-pill px-4 shadow-sm text-muted fw-medium" style="font-size: 0.85rem;">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Data Pelanggan
        </a>
    </div>

    <form action="{{ route('kasir.members.store') }}" method="POST" class="row g-4 w-100 m-0">
        @csrf

        <div class="col-lg-7 px-0 pe-lg-3">
            <div class="card card-modern p-4 bg-white h-100">
                <h5 class="fw-bold text-dark mb-4 d-flex align-items-center">
                    <i class="fas fa-user-plus text-brand-orange me-2"></i> Daftar Member Baru
                </h5>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control form-control-lg rounded-3" required placeholder="Nama lengkap..." style="font-size: 0.95rem;">
                </div>

                <div class="row" id="extra_fields">
                    <div class="col-md-7 mb-3">
                        <label class="form-label">Akun Instagram</label>
                        <input type="text" name="instagram" id="input_instagram" class="form-control form-control-lg rounded-3" placeholder="@username" style="font-size: 0.95rem;">
                    </div>
                    <div class="col-md-5 mb-3">
                        <label class="form-label">Usia</label>
                        <input type="number" name="age" id="input_age" class="form-control form-control-lg rounded-3" placeholder="Usia..." style="font-size: 0.95rem;">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Jenis Keanggotaan</label>
                    <div class="d-flex gap-3">
                        <div class="w-100">
                            <input type="radio" class="btn-check" name="member_type" id="type_bulanan" value="bulanan" checked autocomplete="off">
                            <label class="btn btn-outline-brand-orange w-100 rounded-3 py-2" for="type_bulanan">Bulanan</label>
                        </div>
                        <div class="w-100">
                            <input type="radio" class="btn-check" name="member_type" id="type_harian" value="harian" autocomplete="off">
                            <label class="btn btn-outline-brand-orange w-100 rounded-3 py-2" for="type_harian">Harian</label>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="form-label">Pilih Paket</label>

                    <div class="row g-3" id="package_container_bulanan">
                        @forelse($packagesBulanan as $index => $pkg)
                            @php
                                $now = \Carbon\Carbon::now();
                                $isPromo = $pkg->is_promo_active && $pkg->promo_start_date <= $now->toDateString() && $pkg->promo_end_date >= $now->toDateString();
                                $finalPrice = $isPromo ? $pkg->promo_price : $pkg->price;
                                $endDate = $now->copy()->addDays($pkg->duration_days)->translatedFormat('d M Y');
                            @endphp
                            <div class="col-sm-6">
                                <input type="radio" class="btn-check pkg-radio" name="package_id" id="pkg_{{ $pkg->id }}" value="{{ $pkg->id }}"
                                    data-price="{{ $finalPrice }}" data-paket="{{ $pkg->name }}" data-durasi="{{ $pkg->duration_days }} Hari" data-end="{{ $endDate }}" {{ $index == 0 ? 'checked' : '' }} autocomplete="off">
                                <label class="btn btn-light text-start p-3 w-100 rounded-3 pkg-label bg-white" for="pkg_{{ $pkg->id }}">
                                    <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $pkg->name }}</div>
                                    <div class="text-brand-orange fw-bolder fs-5 mb-1">Rp {{ number_format($finalPrice, 0, ',', '.') }}</div>
                                    <div class="small text-muted" style="font-size: 0.75rem;">
                                        @if($isPromo)
                                            <del class="text-danger">Rp {{ number_format($pkg->price, 0, ',', '.') }}</del> <span class="text-success fw-bold">(Promo)</span>
                                        @else
                                            Durasi {{ $pkg->duration_days }} Hari
                                        @endif
                                    </div>
                                </label>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-light text-muted small border border-dashed rounded-3 text-center">
                                    Belum ada paket Bulanan di sistem. Hubungi Admin.
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <div class="row g-3" id="package_container_harian" style="display: none;">
                        @forelse($packagesHarian as $index => $pkg)
                            @php
                                $now = \Carbon\Carbon::now();
                                $isPromo = $pkg->is_promo_active && $pkg->promo_start_date <= $now->toDateString() && $pkg->promo_end_date >= $now->toDateString();
                                $finalPrice = $isPromo ? $pkg->promo_price : $pkg->price;
                                $endDate = $now->copy()->addDays($pkg->duration_days)->translatedFormat('d M Y');
                            @endphp
                            <div class="col-sm-6">
                                <input type="radio" class="btn-check pkg-radio-harian" name="package_id" id="pkg_{{ $pkg->id }}" value="{{ $pkg->id }}"
                                    data-price="{{ $finalPrice }}" data-paket="{{ $pkg->name }}" data-durasi="{{ $pkg->duration_days }} Hari" data-end="{{ $endDate }}" autocomplete="off">
                                <label class="btn btn-light text-start p-3 w-100 rounded-3 pkg-label bg-white" for="pkg_{{ $pkg->id }}">
                                    <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $pkg->name }}</div>
                                    <div class="text-brand-orange fw-bolder fs-5 mb-1">Rp {{ number_format($finalPrice, 0, ',', '.') }}</div>
                                    <div class="small text-muted" style="font-size: 0.75rem;">Berlaku untuk {{ $pkg->duration_days }} hari</div>
                                </label>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-light text-muted small border border-dashed rounded-3 text-center">
                                    Belum ada paket Harian di sistem. Hubungi Admin.
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>

        <div class="col-lg-5 px-0 ps-lg-1">
            <div class="card card-modern p-4 bg-white h-100 d-flex flex-column">
                <h5 class="fw-bold text-dark mb-4 d-flex align-items-center">
                    <i class="fas fa-file-invoice text-brand-orange me-2"></i> Ringkasan
                </h5>

                <div class="bg-brand-orange-subtle rounded-3 p-3 mb-4">
                    <small class="text-muted fw-bold d-block mb-1" style="font-size: 0.8rem;">ID akan di-generate otomatis</small>
                    <h3 class="text-brand-orange fw-bolder mb-0" id="display_id" style="letter-spacing: 1px;">MEM-IG-0001</h3>
                </div>

                <div class="summary-grid mb-4 flex-grow-1">
                    <div class="summary-item border shadow-sm border-light">
                        <div class="summary-label">Paket</div>
                        <div class="summary-value" id="summary_paket">-</div>
                    </div>
                    <div class="summary-item border shadow-sm border-light">
                        <div class="summary-label">Durasi</div>
                        <div class="summary-value" id="summary_durasi">-</div>
                    </div>
                    <div class="summary-item border shadow-sm border-light">
                        <div class="summary-label">Aktif Dari</div>
                        <div class="summary-value" id="summary_start">{{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}</div>
                    </div>
                    <div class="summary-item border shadow-sm border-light">
                        <div class="summary-label">Expired</div>
                        <div class="summary-value" id="summary_end">-</div>
                    </div>
                </div>

                <div class="border-top pt-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="fw-bold text-dark mb-0">Total Bayar</h6>
                        <h4 class="fw-bolder text-brand-orange mb-0" id="summary_total">Rp 0</h4>
                    </div>

                    <button type="submit" class="btn btn-brand-orange btn-lg w-100 rounded-pill fw-bold shadow-sm d-flex justify-content-center align-items-center gap-2">
                        <i class="fas fa-user-check"></i> Daftarkan Member
                    </button>
                    <small class="d-block text-center text-muted mt-2" style="font-size: 0.7rem;">Anda akan diarahkan ke halaman POS untuk pembayaran</small>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const typeBulanan = document.getElementById('type_bulanan');
        const typeHarian = document.getElementById('type_harian');
        const instagramInput = document.getElementById('input_instagram');
        const ageInput = document.getElementById('input_age');
        const displayId = document.getElementById('display_id');
        const extraFields = document.getElementById('extra_fields');

        const containerBulanan = document.getElementById('package_container_bulanan');
        const containerHarian = document.getElementById('package_container_harian');

        const summaryPaket = document.getElementById('summary_paket');
        const summaryDurasi = document.getElementById('summary_durasi');
        const summaryEnd = document.getElementById('summary_end');
        const summaryTotal = document.getElementById('summary_total');

        const formatRupiah = (angka) => {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
        };

        function updateSummary(radioElement) {
            if(!radioElement) return;
            summaryPaket.textContent = radioElement.getAttribute('data-paket');
            summaryDurasi.textContent = radioElement.getAttribute('data-durasi');
            summaryEnd.textContent = radioElement.getAttribute('data-end');
            // MENGAMBIL HARGA DARI DATA-PRICE
            summaryTotal.textContent = formatRupiah(radioElement.getAttribute('data-price'));
        }

        instagramInput.addEventListener('input', function() {
            if (typeBulanan.checked) {
                let ig = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
                if (ig.length > 0) {
                    displayId.textContent = "MEM-" + ig + "-0001";
                } else {
                    displayId.textContent = "MEM-IG-0001";
                }
            }
        });

        function toggleFields() {
            if (typeHarian.checked) {
                instagramInput.removeAttribute('required');
                ageInput.removeAttribute('required');
                extraFields.style.opacity = '0.4';
                extraFields.style.pointerEvents = 'none';

                displayId.textContent = "HRN-XXXX";
                containerBulanan.style.display = 'none';
                containerHarian.style.display = 'flex';

                const firstHarian = document.querySelector('.pkg-radio-harian');
                if(firstHarian) {
                    firstHarian.checked = true;
                    updateSummary(firstHarian);
                }

            } else {
                instagramInput.setAttribute('required', 'required');
                ageInput.setAttribute('required', 'required');
                extraFields.style.opacity = '1';
                extraFields.style.pointerEvents = 'auto';

                let ig = instagramInput.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
                displayId.textContent = ig.length > 0 ? "MEM-" + ig + "-0001" : "MEM-IG-0001";
                containerBulanan.style.display = 'flex';
                containerHarian.style.display = 'none';

                const firstBulanan = document.querySelector('.pkg-radio');
                if(firstBulanan) {
                    firstBulanan.checked = true;
                    updateSummary(firstBulanan);
                }
            }
        }

        typeBulanan.addEventListener('change', toggleFields);
        typeHarian.addEventListener('change', toggleFields);

        const urlParams = new URLSearchParams(window.location.search);
        const requestedType = urlParams.get('member_type');
        if (requestedType === 'harian') {
            typeHarian.checked = true;
            typeBulanan.checked = false;
        }

        const allPackageRadios = document.querySelectorAll('.pkg-radio, .pkg-radio-harian');
        allPackageRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                updateSummary(this);
            });
        });

        toggleFields();
    });
</script>
@endsection
