@extends('layouts.kasir')

@section('title', 'Point of Sale')
@section('page-title', 'Point of Sale')
@section('page-subtitle', 'Pusat Transaksi Kasir')

@section('content')
    <style>
        /* Custom Theme & Utilities (Dari Desain Asli Anda) */
        .text-brand-orange {
            color: #f26822 !important;
        }

        .bg-brand-orange-subtle {
            background-color: rgba(242, 104, 34, 0.08) !important;
        }

        .btn-brand-orange {
            background-color: #f26822;
            color: white;
            border: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-brand-orange:hover {
            background-color: #d95a1c;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(242, 104, 34, 0.25);
        }

        /* Package Cards */
        .package-card {
            cursor: pointer;
            border: 1.5px solid #edf1f5;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            background: #ffffff;
        }

        .package-card:hover {
            border-color: #ffb894;
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(242, 104, 34, 0.06);
        }

        .package-card.selected {
            border-color: #f26822;
            background-color: rgba(242, 104, 34, 0.04);
            box-shadow: 0 8px 20px rgba(242, 104, 34, 0.1);
        }

        /* Modernized Dropdown Select */
        .select-modern {
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            padding: 12px 18px !important;
            font-size: 0.95rem !important;
            background-color: #f8fafc !important;
            transition: all 0.25s ease !important;
            cursor: pointer;
        }

        .select-modern:focus {
            background-color: #ffffff !important;
            border-color: #f26822 !important;
            box-shadow: 0 0 0 0.25rem rgba(242, 104, 34, 0.15) !important;
        }

        /* Payment Summary Card */
        .payment-summary-card {
            border: 1px solid rgba(242, 104, 34, 0.08) !important;
            border-radius: 24px !important;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.03) !important;
            background: #ffffff;
            overflow: hidden;
        }

        .payment-summary-header {
            background: linear-gradient(180deg, #fdfdfd 0%, #f9fafb 100%);
            border-bottom: 1px solid #edf1f5 !important;
        }

        /* Tabs Styling (URL Mode) */
        .nav-pills .nav-link {
            color: #6c757d;
            border-radius: 50rem;
            padding: 12px 24px;
            font-weight: 600;
            margin-right: 10px;
            transition: 0.3s;
            background-color: #ffffff;
            border: 1px solid #edf1f5;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.02);
        }

        .nav-pills .nav-link:hover {
            background-color: #f8f9fa;
        }

        .nav-pills .nav-link.active {
            background-color: #f26822;
            color: white;
            border-color: #f26822;
            box-shadow: 0 4px 12px rgba(242, 104, 34, 0.25);
        }

        /* Quantity & Struk */
        .qty-input {
            text-align: center;
            font-weight: bold;
        }

        .qty-input::-webkit-outer-spin-button,
        .qty-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .struk-virtual {
            background: linear-gradient(180deg, #ffffff 0%, #f9fafb 100%);
            border-radius: 24px;
            border: 1px solid rgba(242, 104, 34, 0.12);
            box-shadow: 0 18px 50px rgba(0, 0, 0, 0.08);
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        .receipt-header {
            border-bottom: 1px solid rgba(148, 163, 184, 0.2);
            padding-bottom: 1rem;
            margin-bottom: 1rem;
        }

        .receipt-header h5 {
            font-size: 1.05rem;
            letter-spacing: 0.05em;
        }

        .receipt-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
            font-size: 0.82rem;
            color: #6b7280;
        }

        .receipt-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(148, 163, 184, 0.15);
        }

        .receipt-line:last-child {
            border-bottom: none;
        }

        .receipt-item-name {
            color: #111827;
            font-weight: 600;
        }

        .receipt-item-sub {
            color: #6b7280;
            font-size: 0.82rem;
            margin-top: 0.25rem;
        }

        .receipt-summary {
            padding-top: 1rem;
            border-top: 1px dashed rgba(148, 163, 184, 0.3);
            margin-top: 1rem;
        }

        .receipt-summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
            font-size: 0.95rem;
        }

        .receipt-summary-row.total {
            font-size: 1.2rem;
            font-weight: 800;
            color: #f26822;
        }

        .receipt-note {
            font-size: 0.78rem;
            color: #6b7280;
            margin-top: 1rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #f26822 !important;
            box-shadow: 0 0 0 0.25rem rgba(242, 104, 34, 0.15) !important;
        }
    </style>

    {{-- Pesan Sukses/Error --}}
    @if (session('success'))
        <div class="alert alert-success mb-4 d-flex align-items-center justify-content-between rounded-4 shadow-sm border-0"
            role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                <div class="fw-medium">{{ session('success') }}</div>
            </div>
            @if (session()->has('pending_harian_member'))
                <form action="{{ route('kasir.pos.clear-pending') }}" method="POST" class="m-0 ms-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold bg-white">Batal
                        Registrasi</button>
                </form>
            @endif
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger mb-4 d-flex align-items-center rounded-4 shadow-sm border-0" role="alert">
            <i class="bi bi-x-circle-fill fs-4 me-3"></i>
            <div class="fw-medium">{{ session('error') }}</div>
        </div>
    @endif

    {{-- Banner Tambahan jika ada pendaftaran harian pending namun tidak ada session success --}}
    @if (session()->has('pending_harian_member') && !session('success'))
        <div class="alert alert-warning mb-4 d-flex align-items-center justify-content-between rounded-4 shadow-sm border-0"
            role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill fs-4 me-3 text-warning"></i>
                <div class="fw-medium text-dark">Anda memiliki pendaftaran member harian sementara:
                    <strong>{{ session('pending_harian_member.name') }}</strong>. Silakan selesaikan pembayaran untuk
                    menyimpannya.</div>
            </div>
            <form action="{{ route('kasir.pos.clear-pending') }}" method="POST" class="m-0 ms-3">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold bg-white">Batal
                    Registrasi</button>
            </form>
        </div>
    @endif

    {{-- Logika Tab Berdasarkan URL --}}
    @php
        $activeTab = request('tab', 'membership'); // Default tab
    @endphp

    <div class="row g-4 mt-2">
        <div class="col-lg-8">

            <ul class="nav nav-pills mb-4">
                <li class="nav-item">
                    <a href="?tab=membership" class="nav-link {{ $activeTab == 'membership' ? 'active' : '' }}">
                        <i class="fas fa-dumbbell me-2"></i> Pilih Akses Gym
                    </a>
                </li>
                <li class="nav-item">
                    <a href="?tab=fnb" class="nav-link {{ $activeTab == 'fnb' ? 'active' : '' }}">
                        <i class="fas fa-hamburger me-2"></i> Produk F&B
                    </a>
                </li>
            </ul>

            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">

                {{-- ========================================== --}}
                {{-- KONTEN TAB: MEMBERSHIP                     --}}
                {{-- ========================================== --}}
                @if ($activeTab == 'membership')
                    <form action="{{ route('kasir.pos.membership') }}" method="POST" id="formMembership">
                        @csrf
                        <input type="hidden" name="payment_method" class="hidden-payment">
                        <input type="hidden" name="cash_received" class="hidden-cash">
                        <input type="hidden" name="discount" class="hidden-discount">

                        <div class="mb-5">
                            <label class="form-label fw-bold text-dark text-uppercase small" style="letter-spacing: 1px;">1.
                                Pilih Member (Opsional untuk Harian)</label>
                            <div class="position-relative w-100">
                                <input type="text" id="member_search_input"
                                    class="form-select form-select-lg select-modern w-100"
                                    placeholder="Ketik Nama atau Scan ID Member..." autocomplete="off">
                                <div id="member_dropdown_list"
                                    class="dropdown-menu shadow-lg w-100 border-0 rounded-4 mt-2 overflow-y-auto"
                                    style="max-height: 250px; display: none; position: absolute; z-index: 1050; border: 1px solid rgba(242, 104, 34, 0.15) !important;">
                                </div>
                            </div>
                            <select name="member_id" id="member_select" style="display: none;" required>
                                <option value="">-- Ketik Nama atau Scan ID Member --</option>
                                @if (session()->has('pending_harian_member'))
                                    @php
                                        $pending = session('pending_harian_member');
                                    @endphp
                                    <option value="pending_harian" data-name="{{ $pending['name'] }}"
                                        data-member-code="HRN-BARU" selected>
                                        HRN-BARU - {{ $pending['name'] }}
                                    </option>
                                @endif
                                @foreach ($members as $member)
                                    <option value="{{ $member->id }}" data-name="{{ $member->name }}"
                                        data-renewal-count="{{ $member->renewal_count }}"
                                        data-daily-visit-count="{{ $member->daily_visit_count }}"
                                        data-member-code="{{ $member->member_code }}"
                                        {{ request('auto_member_id') == $member->id ? 'selected' : '' }}>
                                        {{ $member->member_code }} - {{ $member->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- ===== MEMBER DETAIL CARD (hidden until member selected) ===== --}}
                        <div id="member_detail_card" style="display:none;" class="mb-5 animate__animated animate__fadeIn">
                            <div class="rounded-4 border overflow-hidden shadow-sm" style="border-color: rgba(242,104,34,0.2) !important;">
                                {{-- Header strip --}}
                                <div class="px-4 py-3 d-flex align-items-center gap-3"
                                     style="background: linear-gradient(135deg, #f26822 0%, #ff9259 100%);">
                                    <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="width:44px;height:44px;">
                                        <span id="mdc_initials" class="fw-black text-white" style="font-size:1.1rem;">--</span>
                                    </div>
                                    <div class="flex-grow-1 min-w-0">
                                        <div id="mdc_name" class="fw-black text-white text-truncate" style="font-size:1rem;"></div>
                                        <div id="mdc_code" class="text-white text-opacity-75 fw-semibold" style="font-size:0.78rem;"></div>
                                    </div>
                                    <div id="mdc_status_badge"></div>
                                </div>

                                {{-- Body --}}
                                <div class="px-4 py-3 bg-white">
                                    <div class="row g-3">
                                        {{-- Renewal count --}}
                                        <div class="col-6 col-md-3">
                                            <div class="rounded-3 p-3 text-center h-100" style="background:#fafafa;border:1px solid #f0f0f0;">
                                                <div class="text-muted small fw-semibold mb-1" style="font-size:0.7rem;letter-spacing:.05em;text-transform:uppercase;">Perpanjangan</div>
                                                <div id="mdc_renewal" class="fw-black text-brand-orange" style="font-size:1.4rem;"></div>
                                                <div class="text-muted" style="font-size:0.7rem;">kali</div>
                                            </div>
                                        </div>
                                        {{-- Last package name --}}
                                        <div class="col-6 col-md-3">
                                            <div class="rounded-3 p-3 text-center h-100" style="background:#fafafa;border:1px solid #f0f0f0;">
                                                <div class="text-muted small fw-semibold mb-1" style="font-size:0.7rem;letter-spacing:.05em;text-transform:uppercase;">Paket Terakhir</div>
                                                <div id="mdc_pkg_name" class="fw-bold text-dark" style="font-size:0.85rem;line-height:1.3;"></div>
                                            </div>
                                        </div>
                                        {{-- Active until --}}
                                        <div class="col-6 col-md-3">
                                            <div class="rounded-3 p-3 text-center h-100" style="background:#fafafa;border:1px solid #f0f0f0;">
                                                <div class="text-muted small fw-semibold mb-1" style="font-size:0.7rem;letter-spacing:.05em;text-transform:uppercase;">Aktif Hingga</div>
                                                <div id="mdc_until" class="fw-bold" style="font-size:0.82rem;line-height:1.3;"></div>
                                            </div>
                                        </div>
                                        {{-- Amount paid --}}
                                        <div class="col-6 col-md-3">
                                            <div class="rounded-3 p-3 text-center h-100" style="background:#fafafa;border:1px solid #f0f0f0;">
                                                <div class="text-muted small fw-semibold mb-1" style="font-size:0.7rem;letter-spacing:.05em;text-transform:uppercase;">Harga Paket</div>
                                                <div id="mdc_amount" class="fw-bold text-dark" style="font-size:0.82rem;line-height:1.3;"></div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- No package yet --}}
                                    <div id="mdc_no_package" style="display:none;" class="text-center py-3">
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3 py-2" style="font-size:0.78rem;">
                                            <i class="fas fa-exclamation-triangle me-1"></i> Belum memiliki riwayat paket
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- ===== END MEMBER DETAIL CARD ===== --}}

                        <div>
                            <label class="form-label fw-bold text-dark text-uppercase small mb-3"
                                style="letter-spacing: 1px;">2. Pilih Paket Olahraga</label>
                            <div class="row g-3">
                                @foreach ($packages as $pkg)
                                    <div class="col-md-6 col-xl-4">
                                        <input type="radio" name="package_id" class="btn-check package-radio"
                                            id="pkg_{{ $pkg->id }}" value="{{ $pkg->id }}"
                                            data-price="{{ $pkg->is_promo_active ? $pkg->promo_price : $pkg->price }}"
                                            data-name="{{ $pkg->name }}" data-duration="{{ $pkg->duration_days }}"
                                            data-category="{{ $pkg->category }}" data-package-id="{{ $pkg->id }}"
                                            {{ request('auto_package_id') == $pkg->id ? 'checked' : '' }}>

                                        <label for="pkg_{{ $pkg->id }}"
                                            class="package-card card h-100 p-4 rounded-4 text-center d-block position-relative">
                                            @if ($pkg->is_promo_active)
                                                <span class="badge bg-danger position-absolute top-0 end-0 m-3 px-3 py-1 rounded-pill fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px; box-shadow: 0 4px 8px rgba(220, 53, 69, 0.2);">PROMO</span>
                                            @endif
                                            <div class="bg-brand-orange-subtle text-brand-orange rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                                style="width: 50px; height: 50px;">
                                                <i
                                                    class="fas {{ $pkg->category == 'harian' ? 'fa-ticket-alt' : 'fa-medal' }} fs-5"></i>
                                            </div>
                                            <h6 class="fw-bolder text-dark mb-1">{{ $pkg->name }}</h6>
                                            <p class="text-muted small mb-3 fw-medium">{{ $pkg->duration_days }} Hari</p>
                                            @if ($pkg->is_promo_active)
                                                <small class="text-muted text-decoration-line-through d-block mb-1" style="font-size: 0.8rem;">
                                                    Rp{{ number_format($pkg->price, 0, ',', '.') }}
                                                </small>
                                                <h5 class="text-danger fw-black mb-0" style="letter-spacing: -0.5px;">
                                                    Rp{{ number_format($pkg->promo_price, 0, ',', '.') }}
                                                </h5>
                                            @else
                                                <h5 class="text-brand-orange fw-black mb-0" style="letter-spacing: -0.5px;">
                                                    Rp{{ number_format($pkg->price, 0, ',', '.') }}
                                                </h5>
                                            @endif
                                            @if ($pkg->category != 'umum' && $pkg->category != 'harian')
                                                <span class="badge bg-info bg-opacity-10 text-info mt-2"
                                                    style="font-size: 0.65rem;">{{ strtoupper(str_replace('_', ' ', $pkg->category)) }}</span>
                                            @endif
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </form>

                    {{-- ========================================== --}}
                    {{-- KONTEN TAB: F&B                            --}}
                    {{-- ========================================== --}}
                @elseif($activeTab == 'fnb')
                    <form action="{{ route('kasir.pos.product') }}" method="POST" id="formFnb">
                        @csrf
                        <input type="hidden" name="payment_method" class="hidden-payment">
                        <input type="hidden" name="cash_received" class="hidden-cash">
                        <input type="hidden" name="discount" class="hidden-discount">

                        <div class="mb-5">
                            <label class="form-label fw-bold text-dark text-uppercase small"
                                style="letter-spacing: 1px;">Hubungkan ke Member (Opsional)</label>
                            <div class="position-relative w-100">
                                <input type="text" id="fnb_member_search_input"
                                    class="form-select form-select-lg select-modern w-100"
                                    placeholder="Ketik Nama atau Scan ID Member..." autocomplete="off">
                                <div id="fnb_member_dropdown_list"
                                    class="dropdown-menu shadow-lg w-100 border-0 rounded-4 mt-2 overflow-y-auto"
                                    style="max-height: 250px; display: none; position: absolute; z-index: 1050; border: 1px solid rgba(242, 104, 34, 0.15) !important;">
                                </div>
                            </div>
                            <select name="member_id" id="fnb_member_select" style="display: none;">
                                <option value="">-- Pengunjung Umum (Non-Member) --</option>
                                @foreach ($members as $member)
                                    <option value="{{ $member->id }}" data-name="{{ $member->name }}"
                                        {{ request('auto_member_id') == $member->id ? 'selected' : '' }}>
                                        {{ $member->member_code }} - {{ $member->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <label class="form-label fw-bold text-dark text-uppercase small mb-3"
                            style="letter-spacing: 1px;">Katalog Produk F&B</label>
                        <div class="row g-3" style="max-height: 450px; overflow-y: auto; padding-right: 5px;">
                            @foreach ($products as $product)
                                <div class="col-md-6 col-xl-4">
                                    <div class="card h-100 p-3 shadow-sm rounded-4 border-light text-center package-card">
                                        @if ($product->image)
                                            <img src="{{ \App\Support\MediaStorage::url($product->image) }}"
                                                class="rounded-3 mb-3 shadow-sm"
                                                style="height: 120px; object-fit: cover; width:100%;">
                                        @else
                                            <div class="bg-light rounded-3 mb-3 d-flex align-items-center justify-content-center text-muted shadow-sm"
                                                style="height: 120px; width:100%;"><i
                                                    class="fas fa-box fs-1 opacity-50"></i></div>
                                        @endif

                                        <h6 class="fw-bolder mb-1 text-dark text-truncate" title="{{ $product->name }}">
                                            {{ $product->name }}</h6>
                                        <p class="text-brand-orange fw-black mb-3 small">
                                            Rp{{ number_format($product->price, 0, ',', '.') }}</p>

                                        <div class="input-group mb-2 shadow-sm rounded-pill overflow-hidden">
                                            <button class="btn btn-light border-0 btn-minus px-3 text-danger fw-bold"
                                                style="background: #f8f9fa;" type="button"><i
                                                    class="fas fa-minus"></i></button>
                                            <input type="number" name="products[{{ $product->id }}]"
                                                class="form-control border-0 text-center qty-input bg-light fw-bolder fnb-qty"
                                                value="0" min="0" max="{{ $product->stock }}"
                                                data-price="{{ $product->price }}" data-name="{{ $product->name }}"
                                                readonly>
                                            <button class="btn btn-light border-0 btn-plus px-3 text-success fw-bold"
                                                style="background: #f8f9fa;" type="button"><i
                                                    class="fas fa-plus"></i></button>
                                        </div>
                                        <small class="text-muted fw-medium" style="font-size: 11px;">Sisa Stok: <b
                                                class="text-dark">{{ $product->stock }}</b></small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 sticky-top payment-summary-card" style="top: 20px;">
                <div
                    class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4 d-flex justify-content-between align-items-center payment-summary-header">
                    <h6 class="text-secondary fw-bold text-uppercase mb-0"
                        style="letter-spacing: 0.5px; font-size: 0.85rem;">Rincian Pembayaran</h6>
                    <span
                        class="badge bg-brand-orange-subtle text-brand-orange rounded-pill px-3 py-2 fw-bold text-uppercase"
                        style="font-size: 0.75rem;">
                        {{ $activeTab }}
                    </span>
                </div>

                <div class="card-body p-4 pt-2">
                    <!-- Area Diskon Loyalitas -->
                    <div id="loyalty_discount_area"
                        class="p-3 rounded-4 bg-success bg-opacity-10 mb-3 border border-success-subtle"
                        style="display: none;">
                        <div class="text-center mb-2">
                            <span id="loyalty_badge" class="badge bg-success">🎉 Diskon Loyalitas Aktif!</span>
                        </div>
                        <div id="loyalty_price_rows">
                            <div class="d-flex justify-content-between align-items-center mt-1" style="font-size: 0.85rem;">
                                <span class="text-muted fw-semibold">Harga Normal:</span>
                                <span class="text-dark fw-bold" id="display_normal_price">Rp0</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center" style="font-size: 0.85rem;">
                                <span class="text-success fw-bold">Potongan Diskon:</span>
                                <span class="text-success fw-bold" id="display_discount_amount">-Rp0</span>
                            </div>
                        </div>
                        <div id="loyalty_free_row" style="display:none;" class="text-center mt-1">
                            <span class="fw-bold text-success" style="font-size:1rem;">🎁 KUNJUNGAN GRATIS!</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary fw-bold text-uppercase"
                            style="font-size: 0.75rem; letter-spacing: 0.5px;">Diskon Tambahan (Opsional)</label>
                        <div class="input-group mb-2 shadow-sm rounded-3 overflow-hidden border">
                            <span class="input-group-text bg-light border-0 fw-bold text-muted">Rp</span>
                            <input type="text" id="manual_discount"
                                class="form-control border-0 fw-bold text-dark text-end" placeholder="0">
                        </div>
                    </div>

                    <div class="p-3 rounded-4 bg-brand-orange-subtle mb-4 border border-warning-subtle text-end"
                        style="background-color: rgba(242, 104, 34, 0.05) !important; border-color: rgba(242, 104, 34, 0.15) !important;">
                        <small class="text-brand-orange fw-bold text-uppercase mb-1 d-block"
                            style="font-size: 0.75rem; letter-spacing: 1px;">Total Tagihan</small>
                        <h2 class="fw-black text-brand-orange mb-0" id="display_total"
                            style="letter-spacing: -0.5px; font-weight: 800;">Rp0</h2>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-secondary fw-bold text-uppercase"
                            style="font-size: 0.75rem; letter-spacing: 0.5px;">Metode Pembayaran</label>
                        <select id="payment_method"
                            class="form-select rounded-3 bg-white border shadow-none fw-semibold text-dark px-3 py-2"
                            required>
                            <option value="Tunai">Uang Tunai</option>
                            <option value="Qris">QRIS / E-Wallet</option>
                            <option value="Transfer">Transfer Bank</option>
                        </select>
                    </div>

                    <div id="cash_input_area" class="mb-4">
                        <label class="form-label text-secondary fw-bold text-uppercase"
                            style="font-size: 0.75rem; letter-spacing: 0.5px;">Uang Diterima</label>
                        <div class="input-group mb-2">
                            <span class="input-group-text bg-light border-end-0 fw-bold text-muted border">Rp</span>
                            <input type="text" id="cash_received"
                                class="form-control fw-bold border-start-0 border shadow-none text-brand-orange text-end"
                                style="font-size: 1.25rem;" placeholder="0">
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-2" id="quick_cash_buttons">
                            <button type="button"
                                class="btn btn-light btn-sm rounded-pill px-3 py-1 text-dark fw-semibold quick-cash-btn border border-secondary-subtle bg-white"
                                data-value="20000" style="font-size: 0.8rem;">Rp20k</button>
                            <button type="button"
                                class="btn btn-light btn-sm rounded-pill px-3 py-1 text-dark fw-semibold quick-cash-btn border border-secondary-subtle bg-white"
                                data-value="50000" style="font-size: 0.8rem;">Rp50k</button>
                            <button type="button"
                                class="btn btn-light btn-sm rounded-pill px-3 py-1 text-dark fw-semibold quick-cash-btn border border-secondary-subtle bg-white"
                                data-value="100000" style="font-size: 0.8rem;">Rp100k</button>
                            <button type="button"
                                class="btn btn-outline-brand-orange btn-sm rounded-pill px-3 py-1 fw-bold text-brand-orange quick-cash-pas"
                                style="font-size: 0.8rem; border: 1.5px solid #f26822; background: transparent;">Uang
                                Pas</button>
                        </div>
                    </div>

                    <!-- AREA BARCODE QRIS (DINAMIS) -->
                    <div id="qris_barcode_sidebar"
                        class="mb-4 text-center p-3 rounded-4 border border-info-subtle bg-info bg-opacity-10"
                        style="display: none;">
                        <small class="text-info fw-bold text-uppercase mb-2 d-block" style="font-size: 0.7rem;">Scan QRIS
                            Hasya Gym</small>
                        <div class="bg-white p-2 d-inline-block rounded-3 shadow-sm mb-2">
                            <img src="{{ asset('images/qris.png') }}" alt="QRIS Barcode"
                                style="width: 150px; height: 150px; object-fit: contain;">
                        </div>
                        <p class="text-muted mb-0" style="font-size: 0.75rem;">Silakan arahkan pelanggan untuk scan kode
                            di atas.</p>
                    </div>

                    <hr class="text-muted opacity-25 mb-4">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-secondary fw-bold text-uppercase"
                            style="font-size: 0.8rem; letter-spacing: 0.5px;">Kembalian</span>
                        <h4 class="fw-bold text-secondary mb-0" id="display_change" style="letter-spacing: -0.5px;">Rp0
                        </h4>
                    </div>

                    <button type="button" id="btnPreview"
                        class="btn btn-brand-orange w-100 rounded-3 fw-bold shadow-sm d-flex align-items-center justify-content-center py-3"
                        style="letter-spacing: 0.5px;">
                        <i class="fas fa-receipt me-2"></i> Tinjau & Proses
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="receiptModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-light border-0 p-4">
                    <h5 class="fw-bolder mb-0 text-dark d-flex align-items-center gap-2">
                        <div class="bg-brand-orange-subtle text-brand-orange rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 35px; height: 35px;"><i class="fas fa-receipt"></i></div>
                        Verifikasi Transaksi
                    </h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 pb-0">

                    <div class="struk-virtual p-4 rounded-4 mb-4 text-dark shadow-sm">
                        <div class="receipt-header text-center">
                            <h5 class="fw-black mb-1">HASYA GYM</h5>
                            <small class="text-muted fw-bold">E-Receipt</small>
                        </div>

                        <div class="receipt-meta mb-3">
                            <div>
                                <div class="text-uppercase text-muted" style="letter-spacing: .08em; font-size: .72rem;">
                                    Customer</div>
                                <div class="fw-bold text-dark" id="receipt_customer">-</div>
                            </div>
                            <div>
                                <div class="text-uppercase text-muted" style="letter-spacing: .08em; font-size: .72rem;">
                                    Tipe</div>
                                <div class="fw-bold text-dark" id="receipt_type">-</div>
                            </div>
                            <div>
                                <div class="text-uppercase text-muted" style="letter-spacing: .08em; font-size: .72rem;">
                                    Metode</div>
                                <div class="fw-bold text-dark" id="receipt_payment_method">-</div>
                            </div>
                            <div>
                                <div class="text-uppercase text-muted" style="letter-spacing: .08em; font-size: .72rem;">
                                    Tanggal</div>
                                <div class="fw-bold text-dark" id="receipt_date">-</div>
                            </div>
                        </div>

                        <div id="receipt_items" class="receipt-items"></div>

                        <div class="receipt-summary">
                            <div class="receipt-summary-row">
                                <span class="text-muted">Sub Total</span>
                                <span class="fw-semibold" id="receipt_subtotal">Rp0</span>
                            </div>
                            <div class="receipt-summary-row total">
                                <span>Total Bayar</span>
                                <span id="receipt_total">Rp0</span>
                            </div>
                            <div class="receipt-summary-row mt-2">
                                <span class="text-muted">Dibayar</span>
                                <span id="receipt_cash">Rp0</span>
                            </div>
                            <div class="receipt-summary-row fw-bold text-success" id="receipt_change_wrapper">
                                <span>Kembalian</span>
                                <span id="receipt_change">Rp0</span>
                            </div>
                        </div>

                        <div class="receipt-note text-center">
                            Terima kasih telah bertransaksi di Hasya Gym.
                        </div>
                    </div>

                    <div id="qris_warning_area"
                        class="alert bg-warning bg-opacity-10 border border-warning-subtle text-dark rounded-4 p-3 mb-4 shadow-sm"
                        style="display: none;">

                        <!-- Mini Barcode di Modal -->
                        <div class="text-center mb-3">
                            <div class="bg-white p-2 d-inline-block rounded-3 shadow-sm border">
                                <img src="{{ asset('images/qris.png') }}" alt="QRIS Barcode"
                                    style="width: 100px; height: 100px; object-fit: contain;">
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <i class="fas fa-exclamation-triangle text-warning fs-4 mt-1"></i>
                            <div>
                                <strong class="d-block mb-1">Verifikasi Pembayaran Digital!</strong>
                                <div class="form-check">
                                    <input class="form-check-input border-warning shadow-none" type="checkbox"
                                        id="qris_verified" style="cursor: pointer;">
                                    <label class="form-check-label fw-bold text-dark" for="qris_verified"
                                        style="font-size: 0.8rem; cursor: pointer;">
                                        Ya, uang sudah berhasil masuk.
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light">
                    <button type="button" class="btn btn-white text-secondary rounded-pill px-4 fw-bold border shadow-sm"
                        data-bs-dismiss="modal">Batal / Revisi</button>
                    <button type="button" id="btnFinalSubmit"
                        class="btn btn-brand-orange rounded-pill px-5 fw-bold shadow">
                        Konfirmasi Pembayaran
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Ambil status tab dari PHP
            let activeTab = '{{ $activeTab }}';
            let baseTotal = 0;
            let currentTotal = 0;
            let manualDiscount = 0;
            let selectedItemName = "";

            // Map promo prices from PHP
            const loyaltyPromoPrices = @json($loyaltyPromoPrices);

            const displayTotal = document.getElementById('display_total');
            const manualDiscountInput = document.getElementById('manual_discount');
            const paymentMethod = document.getElementById('payment_method');
            const cashInputArea = document.getElementById('cash_input_area');
            const cashReceived = document.getElementById('cash_received');
            const displayChange = document.getElementById('display_change');
            const qrisArea = document.getElementById('qris_warning_area');
            const receiptModal = new bootstrap.Modal(document.getElementById('receiptModal'));

            const memberSelect = document.getElementById('member_select');
            const loyaltyDiscountArea = document.getElementById('loyalty_discount_area');
            const displayNormalPrice = document.getElementById('display_normal_price');
            const displayDiscountAmount = document.getElementById('display_discount_amount');

            function formatRupiah(value) {
                if (!value && value !== 0) return '';
                let clean = value.toString().replace(/[^0-9]/g, '');
                if (clean === '') return '';
                return new Intl.NumberFormat('id-ID').format(clean);
            }

            if (manualDiscountInput) {
                manualDiscountInput.addEventListener('input', function() {
                    let cleanValue = this.value.replace(/[^0-9]/g, '');
                    this.value = formatRupiah(cleanValue);
                    manualDiscount = parseInt(cleanValue) || 0;
                    applyDiscountAndTotal();
                });
            }

            function applyDiscountAndTotal() {
                let netTotal = baseTotal - manualDiscount;
                if (netTotal < 0) netTotal = 0;
                currentTotal = netTotal;

                displayTotal.innerText = 'Rp' + currentTotal.toLocaleString('id-ID');
                calculateChange();
            }

            function updateTotal(amount) {
                baseTotal = amount;
                applyDiscountAndTotal();
            }

            function initSearchableSelect(selectId, searchInputId, dropdownId) {
                const selectEl = document.getElementById(selectId);
                const searchInput = document.getElementById(searchInputId);
                const dropdownList = document.getElementById(dropdownId);

                if (!selectEl || !searchInput || !dropdownList) return;

                function populate(filterText = '') {
                    dropdownList.innerHTML = '';
                    let count = 0;

                    Array.from(selectEl.options).forEach((option) => {
                        if (option.value === '' && filterText !== '') return;

                        let name = option.dataset.name || option.text;
                        let code = option.dataset.memberCode || '';
                        let searchText = (code + ' ' + name).toLowerCase();

                        if (option.value === '' || searchText.includes(filterText.toLowerCase())) {
                            count++;
                            let item = document.createElement('a');
                            item.href = '#';
                            item.className =
                                'dropdown-item d-flex justify-content-between align-items-center py-2 px-3 fw-medium text-dark border-bottom border-light';
                            item.style.fontSize = '0.9rem';
                            item.style.transition = 'all 0.15s ease';

                            if (option.value === '') {
                                item.innerHTML = `<span class="text-secondary">${option.text}</span>`;
                            } else {
                                let renewalBadge = option.dataset.renewalCount !== undefined ? `
                                    <span class="badge bg-light text-muted border rounded-pill py-1 px-2" style="font-size: 0.7rem;">
                                        ${option.dataset.renewalCount}x Renew
                                    </span>
                                ` : '';

                                item.innerHTML = `
                                    <span>
                                        <span class="text-brand-orange fw-bold">${code}</span> - ${name}
                                    </span>
                                    ${renewalBadge}
                                `;
                            }

                            item.addEventListener('click', function(e) {
                                e.preventDefault();
                                selectEl.value = option.value;
                                searchInput.value = option.value === '' ? '' : option.text;
                                dropdownList.style.display = 'none';
                                selectEl.dispatchEvent(new Event('change'));
                            });

                            item.addEventListener('mouseenter', function() {
                                this.style.backgroundColor = 'rgba(242, 104, 34, 0.08)';
                                this.style.color = '#f26822';
                            });
                            item.addEventListener('mouseleave', function() {
                                this.style.backgroundColor = '';
                                this.style.color = '';
                            });

                            dropdownList.appendChild(item);
                        }
                    });

                    if (count === 0) {
                        let emptyMsg = document.createElement('div');
                        emptyMsg.className = 'text-center text-muted py-3 small';
                        emptyMsg.innerText = 'Tidak ditemukan member';
                        dropdownList.appendChild(emptyMsg);
                    }
                }

                searchInput.addEventListener('focus', function() {
                    populate(this.value);
                    dropdownList.style.display = 'block';
                });

                searchInput.addEventListener('input', function() {
                    populate(this.value);
                    dropdownList.style.display = 'block';
                });

                document.addEventListener('click', function(e) {
                    if (!searchInput.contains(e.target) && !dropdownList.contains(e.target)) {
                        dropdownList.style.display = 'none';

                        let selectedOption = selectEl.options[selectEl.selectedIndex];
                        if (selectedOption) {
                            searchInput.value = selectedOption.value === '' ? '' : selectedOption.text;
                        }
                    }
                });

                // Sync initial selection
                let selectedOption = selectEl.options[selectEl.selectedIndex];
                if (selectedOption && selectedOption.value !== '') {
                    searchInput.value = selectedOption.text;
                }
            }

            // Initialize Searchable Dropdowns
            initSearchableSelect('member_select', 'member_search_input', 'member_dropdown_list');
            initSearchableSelect('fnb_member_select', 'fnb_member_search_input', 'fnb_member_dropdown_list');

            // ===== MEMBER DETAIL CARD LOGIC =====
            const memberDetailCard = document.getElementById('member_detail_card');
            const memberDetailUrl  = '{{ route("kasir.pos.member-detail") }}';

            function formatDate(dateStr) {
                if (!dateStr) return '-';
                const d = new Date(dateStr);
                return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
            }
            function formatRupiahVal(num) {
                return 'Rp' + parseInt(num).toLocaleString('id-ID');
            }
            function getInitials(name) {
                let words = name.trim().split(' ');
                let ini = words[0][0].toUpperCase();
                if (words.length > 1) ini += words[1][0].toUpperCase();
                return ini;
            }

            function fetchAndShowMemberDetail(memberId) {
                if (!memberDetailCard) return;
                if (!memberId || memberId === '' || memberId === 'pending_harian') {
                    memberDetailCard.style.display = 'none';
                    return;
                }

                fetch(`${memberDetailUrl}?member_id=${memberId}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.error) { memberDetailCard.style.display = 'none'; return; }

                    // Header
                    document.getElementById('mdc_initials').innerText = getInitials(data.name);
                    document.getElementById('mdc_name').innerText    = data.name;
                    document.getElementById('mdc_code').innerText    = data.member_code;

                    // Status badge
                    const isActive = data.status === 'aktif';
                    document.getElementById('mdc_status_badge').innerHTML = isActive
                        ? `<span class="badge bg-white text-success fw-bold rounded-pill px-3 py-2" style="font-size:0.72rem;"><i class="fas fa-check-circle me-1"></i>Aktif</span>`
                        : `<span class="badge bg-white text-danger fw-bold rounded-pill px-3 py-2" style="font-size:0.72rem;"><i class="fas fa-times-circle me-1"></i>Tidak Aktif</span>`;

                    // Renewal
                    document.getElementById('mdc_renewal').innerText = data.renewal_count;

                    // Last package info
                    const pkgGrid  = memberDetailCard.querySelector('.row.g-3');
                    const noPkgEl  = document.getElementById('mdc_no_package');

                    if (data.last_package) {
                        pkgGrid.style.display = '';
                        noPkgEl.style.display = 'none';

                        document.getElementById('mdc_pkg_name').innerText = data.last_package.package_name || '-';

                        const untilEl = document.getElementById('mdc_until');
                        untilEl.innerText   = formatDate(data.last_package.active_until);
                        untilEl.className   = 'fw-bold ' + (data.last_package.is_active ? 'text-success' : 'text-danger');

                        document.getElementById('mdc_amount').innerText = formatRupiahVal(data.last_package.amount_paid);
                    } else {
                        pkgGrid.style.display = 'none';
                        noPkgEl.style.display = 'block';
                    }

                    // Show card with animation
                    memberDetailCard.style.display = 'block';
                })
                .catch(() => { memberDetailCard.style.display = 'none'; });
            }

            // Wire up: fire fetch on every memberSelect change
            if (memberSelect) {
                memberSelect.addEventListener('change', function() {
                    fetchAndShowMemberDetail(this.value);
                });
                // Auto-load if a member is pre-selected (from auto_member_id param)
                if (memberSelect.value && memberSelect.value !== '') {
                    fetchAndShowMemberDetail(memberSelect.value);
                }
            }
            // ===== END MEMBER DETAIL CARD LOGIC =====

            function recalculateMembershipPrice() {
                if (activeTab !== 'membership') {
                    if (loyaltyDiscountArea) loyaltyDiscountArea.style.display = 'none';
                    return;
                }

                let selectedRadio = document.querySelector('.package-radio:checked');
                if (!selectedRadio) {
                    updateTotal(0);
                    if (loyaltyDiscountArea) loyaltyDiscountArea.style.display = 'none';
                    return;
                }

                let basePrice = parseInt(selectedRadio.dataset.price) || 0;
                let durationDays = parseInt(selectedRadio.dataset.duration) || 0;
                let packageId = parseInt(selectedRadio.dataset.packageId) || 0;

                let isEligible = false;
                let promoPrice = basePrice;
                let discountAmount = 0;

                if (memberSelect) {
                    let selectedOption = memberSelect.options[memberSelect.selectedIndex];
                    if (selectedOption && selectedOption.value !== '') {
                        let memberCode       = selectedOption.dataset.memberCode || '';
                        let renewalCount     = parseInt(selectedOption.dataset.renewalCount) || 0;
                        let dailyVisitCount  = parseInt(selectedOption.dataset.dailyVisitCount) || 0;
                        let isHarianPackage  = (selectedRadio && selectedRadio.dataset.category === 'harian');

                        // === Monthly loyalty: every 4 renewals → promo price ===
                        if (memberCode.startsWith('MEM-') && durationDays > 1) {
                            if (renewalCount > 0 && renewalCount % 4 === 0) {
                                if (loyaltyPromoPrices && loyaltyPromoPrices[packageId] !== undefined) {
                                    promoPrice = parseInt(loyaltyPromoPrices[packageId]);
                                    discountAmount = basePrice - promoPrice;
                                    isEligible = true;
                                }
                            }
                        }

                        // === Daily loyalty: every 10 visits → free ===
                        if (memberCode.startsWith('HRN-') && isHarianPackage) {
                            if (dailyVisitCount > 0 && dailyVisitCount % 10 === 0) {
                                promoPrice     = 0;
                                discountAmount = basePrice;
                                isEligible     = true;
                            }
                        }
                    }
                }

                if (isEligible) {
                    // Determine if this is a "free" loyalty (harian) or discount (bulanan)
                    const isFreeVisit = (promoPrice === 0 && basePrice > 0);
                    const loyaltyBadge    = document.getElementById('loyalty_badge');
                    const loyaltyPriceRows = document.getElementById('loyalty_price_rows');
                    const loyaltyFreeRow  = document.getElementById('loyalty_free_row');

                    if (isFreeVisit) {
                        if (loyaltyBadge) loyaltyBadge.innerText = '🎁 10 Kunjungan Harian Gratis!';
                        if (loyaltyPriceRows) loyaltyPriceRows.style.display = 'none';
                        if (loyaltyFreeRow)   loyaltyFreeRow.style.display   = 'block';
                    } else {
                        if (loyaltyBadge) loyaltyBadge.innerText = '🎉 Diskon Perpanjangan Ke-5 Aktif!';
                        if (loyaltyPriceRows) loyaltyPriceRows.style.display = '';
                        if (loyaltyFreeRow)   loyaltyFreeRow.style.display   = 'none';
                        displayNormalPrice.innerText = 'Rp' + basePrice.toLocaleString('id-ID');
                        displayDiscountAmount.innerText = '-Rp' + discountAmount.toLocaleString('id-ID');
                    }
                    if (loyaltyDiscountArea) loyaltyDiscountArea.style.display = 'block';
                    updateTotal(promoPrice);
                } else {
                    if (loyaltyDiscountArea) loyaltyDiscountArea.style.display = 'none';
                    updateTotal(basePrice);
                }
            }

            paymentMethod.addEventListener('change', function() {
                const qrisSidebar = document.getElementById('qris_barcode_sidebar');
                if (this.value === 'Tunai') {
                    cashInputArea.style.display = 'block';
                    if (qrisSidebar) qrisSidebar.style.display = 'none';
                } else if (this.value === 'Qris') {
                    cashInputArea.style.display = 'none';
                    if (qrisSidebar) qrisSidebar.style.display = 'block';
                    cashReceived.value = '';
                    displayChange.innerText = 'Rp0';
                } else {
                    cashInputArea.style.display = 'none';
                    if (qrisSidebar) qrisSidebar.style.display = 'none';
                    cashReceived.value = '';
                    displayChange.innerText = 'Rp0';
                    displayChange.classList.replace('text-success', 'text-secondary');
                    displayChange.classList.replace('text-danger', 'text-secondary');
                }
            });

            cashReceived.addEventListener('input', function() {
                let clean = this.value.replace(/[^0-9]/g, '');
                this.value = formatRupiah(clean);
                calculateChange();
            });

            // Quick cash buttons click handler
            document.querySelectorAll('.quick-cash-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    cashReceived.value = formatRupiah(this.dataset.value);
                    calculateChange();
                });
            });

            const btnQuickPas = document.querySelector('.quick-cash-pas');
            if (btnQuickPas) {
                btnQuickPas.addEventListener('click', function() {
                    cashReceived.value = formatRupiah(currentTotal);
                    calculateChange();
                });
            }

            function calculateChange() {
                if (paymentMethod.value !== 'Tunai') return;
                let cash = parseInt(cashReceived.value.replace(/[^0-9]/g, '')) || 0;
                let change = cash - currentTotal;

                if (change >= 0 && currentTotal > 0) {
                    displayChange.innerText = 'Rp' + change.toLocaleString('id-ID');
                    displayChange.classList.remove('text-danger', 'text-secondary');
                    displayChange.classList.add('text-success');
                } else {
                    displayChange.innerText = 'Uang Kurang!';
                    displayChange.classList.remove('text-success', 'text-secondary');
                    displayChange.classList.add('text-danger');
                }
            }

            // --- Event Listener Berdasarkan Tab Aktif ---
            if (activeTab === 'membership') {
                document.querySelectorAll('.package-radio').forEach(radio => {
                    radio.addEventListener('change', function() {
                        document.querySelectorAll('.package-card').forEach(el => el.classList
                            .remove('selected'));
                        this.nextElementSibling.classList.add('selected');
                        selectedItemName = this.dataset.name;
                        recalculateMembershipPrice();
                    });
                });

                if (memberSelect) {
                    memberSelect.addEventListener('change', recalculateMembershipPrice);
                }

                // [PERBAIKAN] Auto-trigger jika ada paket yang dilempar dari halaman pendaftaran
                let autoSelectedPkg = document.querySelector('.package-radio:checked');
                if (autoSelectedPkg) {
                    autoSelectedPkg.dispatchEvent(new Event('change'));
                }
                recalculateMembershipPrice();

            } else if (activeTab === 'fnb') {
                const calculateFnbTotal = () => {
                    let total = 0;
                    document.querySelectorAll('.qty-input').forEach(inp => {
                        total += parseInt(inp.value) * parseInt(inp.dataset.price);
                    });
                    updateTotal(total);
                };

                document.querySelectorAll('.btn-plus').forEach(btn => {
                    btn.addEventListener('click', function() {
                        let input = this.previousElementSibling;
                        if (parseInt(input.value) < parseInt(input.max)) {
                            input.value = parseInt(input.value) + 1;
                            calculateFnbTotal();
                        }
                    });
                });

                document.querySelectorAll('.btn-minus').forEach(btn => {
                    btn.addEventListener('click', function() {
                        let input = this.nextElementSibling;
                        if (parseInt(input.value) > 0) {
                            input.value = parseInt(input.value) - 1;
                            calculateFnbTotal();
                        }
                    });
                });
            }

            // --- Tombol Preview Transaksi ---
            document.getElementById('btnPreview').addEventListener('click', function() {
                // Allow currentTotal === 0 ONLY when a loyalty free-visit is active
                const isFreeVisit = loyaltyDiscountArea && loyaltyDiscountArea.style.display !== 'none'
                    && currentTotal === 0;
                if (currentTotal === 0 && !isFreeVisit) {
                    alert('Pilih produk atau paket terlebih dahulu!');
                    return;
                }
                if (paymentMethod.value === 'Tunai' && (parseInt(cashReceived.value.replace(/[^0-9]/g, '')) || 0) < currentTotal) {
                    alert('Nominal uang tunai tidak mencukupi!');
                    return;
                }

                const rItems = document.getElementById('receipt_items');
                rItems.innerHTML = '';
                let formToSubmit = activeTab === 'membership' ? document.getElementById('formMembership') :
                    document.getElementById('formFnb');

                document.getElementById('receipt_date').innerText = new Date().toLocaleString('id-ID', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });

                if (activeTab === 'membership') {
                    let memberSel = formToSubmit.querySelector('[name="member_id"]');
                    let selectedRadio = document.querySelector('.package-radio:checked');
                    let isHarian = selectedRadio && selectedRadio.dataset.category === 'harian';

                    if (!isHarian && memberSel.value === '') {
                        alert('Pilih Member terlebih dahulu untuk paket bulanan!');
                        return;
                    }

                    document.getElementById('receipt_customer').innerText = memberSel.value !== '' ?
                        memberSel.options[memberSel.selectedIndex].dataset.name : "Pengunjung Umum";
                    document.getElementById('receipt_type').innerText = isHarian ? "Akses Gym Harian" :
                        "Paket Latihan";

                    let selectedOption = memberSel.options[memberSel.selectedIndex];
                    let memberCode = selectedOption ? (selectedOption.dataset.memberCode || '') : '';
                    let renewalCount = selectedOption ? (parseInt(selectedOption.dataset.renewalCount) || 0) : 0;
                    let dailyVisitCount = selectedOption ? (parseInt(selectedOption.dataset.dailyVisitCount) || 0) : 0;
                    let basePrice    = parseInt(selectedRadio.dataset.price) || 0;
                    let durationDays = parseInt(selectedRadio.dataset.duration) || 0;
                    let packageId    = parseInt(selectedRadio.dataset.packageId) || 0;

                    // Monthly loyalty: renewal_count % 4 === 0
                    let isMonthlyLoyalty = (memberCode.startsWith('MEM-') && durationDays > 1
                        && renewalCount > 0 && renewalCount % 4 === 0);
                    // Daily loyalty: dailyVisitCount % 10 === 0
                    let isDailyLoyalty = (memberCode.startsWith('HRN-') && isHarian
                        && dailyVisitCount > 0 && dailyVisitCount % 10 === 0);

                    let isEligible   = isMonthlyLoyalty || isDailyLoyalty;
                    let promoPrice   = basePrice;
                    if (isMonthlyLoyalty && loyaltyPromoPrices && loyaltyPromoPrices[packageId] !== undefined) {
                        promoPrice = parseInt(loyaltyPromoPrices[packageId]);
                    } else if (isDailyLoyalty) {
                        promoPrice = 0;
                    }
                    let discountAmount = basePrice - promoPrice;

                    if (isEligible && discountAmount > 0) {
                        const isFree = (promoPrice === 0);
                        rItems.innerHTML = `
                            <div class="receipt-line">
                                <div>
                                    <div class="receipt-item-name">${selectedItemName}</div>
                                    <div class="receipt-item-sub">Harga Normal: Rp${basePrice.toLocaleString('id-ID')}</div>
                                </div>
                                <div class="text-end fw-bold">Rp${basePrice.toLocaleString('id-ID')}</div>
                            </div>
                            <div class="receipt-line text-success">
                                <div>
                                    <div class="receipt-item-name">${isFree ? '🎁 Kunjungan Gratis (10x Visit)' : 'Potongan Diskon Perpanjangan Ke-5'}</div>
                                    <div class="receipt-item-sub">Promo Loyalty Member</div>
                                </div>
                                <div class="text-end fw-bold">-Rp${discountAmount.toLocaleString('id-ID')}</div>
                            </div>
                        `;
                    } else {
                        rItems.innerHTML =
                            `<div class="receipt-line"><div><div class="receipt-item-name">${selectedItemName}</div></div><div class="text-end fw-bold">Rp${currentTotal.toLocaleString('id-ID')}</div></div>`;
                    }

                } else if (activeTab === 'fnb') {
                    let memberSel = formToSubmit.querySelector('[name="member_id"]');
                    document.getElementById('receipt_customer').innerText = memberSel.value ? memberSel
                        .options[memberSel.selectedIndex].dataset.name : "Pengunjung Umum";
                    document.getElementById('receipt_type').innerText = "Retail F&B";

                    document.querySelectorAll('.fnb-qty').forEach(inp => {
                        let qty = parseInt(inp.value);
                        if (qty > 0) {
                            let sub = qty * parseInt(inp.dataset.price);
                            rItems.innerHTML +=
                                `<div class="receipt-line"><div><div class="receipt-item-name">${inp.dataset.name}</div><div class="receipt-item-sub">x${qty} • Rp${parseInt(inp.dataset.price).toLocaleString('id-ID')} each</div></div><div class="fw-bold">Rp${sub.toLocaleString('id-ID')}</div></div>`;
                        }
                    });
                }

                document.getElementById('receipt_subtotal').innerText = 'Rp' + baseTotal.toLocaleString(
                    'id-ID');

                // Check for manual discount in receipt
                if (manualDiscount > 0) {
                    let discountRow = document.getElementById('receipt_manual_discount_row');
                    if (!discountRow) {
                        discountRow = document.createElement('div');
                        discountRow.id = 'receipt_manual_discount_row';
                        discountRow.className = 'receipt-summary-row text-danger fw-bold';
                        discountRow.innerHTML =
                            `<span>Diskon Tambahan</span><span id="receipt_manual_discount">-Rp0</span>`;
                        document.querySelector('.receipt-summary').insertBefore(discountRow, document
                            .querySelector('.receipt-summary-row.total'));
                    }
                    document.getElementById('receipt_manual_discount').innerText = '-Rp' + manualDiscount
                        .toLocaleString('id-ID');
                    discountRow.style.display = 'flex';
                } else {
                    let discountRow = document.getElementById('receipt_manual_discount_row');
                    if (discountRow) discountRow.style.display = 'none';
                }

                document.getElementById('receipt_total').innerText = 'Rp' + currentTotal.toLocaleString(
                    'id-ID');
                document.getElementById('receipt_payment_method').innerText = paymentMethod.value
                    .toUpperCase();

                if (paymentMethod.value === 'Tunai') {
                    let cleanCashVal = parseInt(cashReceived.value.replace(/[^0-9]/g, '')) || 0;
                    document.getElementById('receipt_cash').innerText = 'Rp' + cleanCashVal.toLocaleString('id-ID');
                    document.getElementById('receipt_change').innerText = 'Rp' + (cleanCashVal - currentTotal).toLocaleString('id-ID');
                    document.getElementById('receipt_change_wrapper').style.display = 'flex';
                    qrisArea.style.display = 'none';
                } else {
                    document.getElementById('receipt_cash').innerText = 'Rp' + currentTotal.toLocaleString(
                        'id-ID');
                    document.getElementById('receipt_change_wrapper').style.display = 'none';
                    qrisArea.style.display = 'block';
                    document.getElementById('qris_verified').checked = false;
                }

                receiptModal.show();
            });

            // --- Tombol Final Submit ---
            document.getElementById('btnFinalSubmit').addEventListener('click', function() {
                if (paymentMethod.value !== 'Tunai' && !document.getElementById('qris_verified').checked) {
                    alert('Peringatan: Centang konfirmasi pembayaran digital terlebih dahulu!');
                    return;
                }

                let formId = activeTab === 'membership' ? 'formMembership' : 'formFnb';
                let form = document.getElementById(formId);

                if (form) {
                    form.querySelector('.hidden-payment').value = paymentMethod.value;
                    form.querySelector('.hidden-cash').value = (cashReceived.value || '0').replace(/[^0-9]/g, '');
                    form.querySelector('.hidden-discount').value = manualDiscount;
                    this.disabled = true;
                    this.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Memproses...';
                    form.submit();
                }
            });
        });
    </script>
@endsection
