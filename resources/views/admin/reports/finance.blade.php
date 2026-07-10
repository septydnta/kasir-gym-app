@extends('layouts.admin')

@section('content')
<style>
    .text-brand-orange { color: #f26822 !important; }
    .card-modern { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid #edf1f5; }
    .stat-box { padding: 25px; border-radius: 16px; color: white; }

    @media print {
        /* General print resets */
        body {
            background-color: #fff !important;
            color: #000 !important;
            font-size: 11pt !important;
        }

        .container-fluid {
            padding: 0 !important;
        }
        
        /* Stat boxes print styling */
        .stat-box {
            border: 1px solid #dee2e6 !important;
            color: #212529 !important;
            background: #fff !important;
            box-shadow: none !important;
            padding: 15px !important;
            border-radius: 12px !important;
            margin-bottom: 15px !important;
        }
        
        .stat-box h6 {
            color: #495057 !important;
            font-size: 9.5pt !important;
            font-weight: 700 !important;
        }
        
        .stat-box h2 {
            color: #000 !important;
            font-size: 16pt !important;
            font-weight: 800 !important;
            margin-top: 5px !important;
            margin-bottom: 5px !important;
        }
        
        /* Specific border accents for visual balance in print */
        .stat-box.bg-success {
            border-left: 5px solid #198754 !important;
        }
        
        .stat-box.bg-danger {
            border-left: 5px solid #dc3545 !important;
        }
        
        .stat-box-orange {
            border-left: 5px solid #f26822 !important;
        }
        
        .stat-box .d-flex {
            border-top: 1px solid #dee2e6 !important;
            margin-top: 10px !important;
            padding-top: 8px !important;
            color: #212529 !important;
        }
        
        .stat-box .d-flex span {
            color: #495057 !important;
            font-size: 8.5pt !important;
        }

        .stat-box .text-white-50 {
            color: #6c757d !important;
        }
        
        .stat-box .text-white {
            color: #212529 !important;
        }

        /* Card container adjustments */
        .card-modern {
            border: 1px solid #dee2e6 !important;
            box-shadow: none !important;
            background-color: #fff !important;
            border-radius: 12px !important;
            padding: 20px !important;
        }

        /* Layout columns override for print side-by-side */
        .row > [class*="col-"] {
            flex: 0 0 auto !important;
        }
        
        .col-md-4 {
            width: 33.3333% !important;
        }
        
        .print-full-width {
            width: 100% !important;
        }
    }
</style>

<div class="container-fluid py-3">
    <!-- Header Cetak PDF (Hanya muncul saat print) -->
    <div class="d-none d-print-block text-center mb-4 pb-3 border-bottom">
        <div class="d-flex align-items-center justify-content-center gap-3 mb-2">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width: 50px; height: 50px; object-fit: contain;">
            <h2 class="fw-bold mb-0" style="color: #2b2b2b; letter-spacing: -0.5px;">HASYA GYM</h2>
        </div>
        <h4 class="fw-bold text-dark mb-1">LAPORAN LABA RUGI</h4>
        <p class="text-muted mb-0">Periode: {{ date('F', mktime(0, 0, 0, $month, 1)) }} {{ $year }}</p>
        <p class="text-muted small mb-0" style="font-size: 0.8rem;">Dicetak oleh: {{ Auth::user()->name }} pada {{ now()->format('d-m-Y H:i') }}</p>
    </div>

    <!-- Header Tampilan Layar (Disembunyikan saat print) -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3 d-print-none">
        <div>
            <h3 class="fw-bold mb-1 text-dark"><i class="fas fa-chart-line text-brand-orange me-2"></i> Laporan Laba Rugi</h3>
            <span class="text-muted small">Rekapitulasi total Pemasukan vs Pengeluaran Gym</span>
        </div>

        <form action="{{ route('admin.reports.finance') }}" method="GET" class="d-flex gap-2">
            <select name="month" class="form-select rounded-pill shadow-sm border" onchange="this.form.submit()">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                @endfor
            </select>
            <select name="year" class="form-select rounded-pill shadow-sm border" onchange="this.form.submit()">
                @for($y = date('Y'); $y >= date('Y')-2; $y--)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </form>
    </div>

    <!-- Kotak Ringkasan -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-box bg-success shadow-sm">
                <h6 class="text-white-50 text-uppercase fw-bold mb-2"><i class="fas fa-arrow-down me-2"></i>Total Pemasukan (Kotor)</h6>
                <h2 class="fw-bold mb-3">Rp {{ number_format($income, 0, ',', '.') }}</h2>
                <div class="d-flex justify-content-between text-white" style="font-size: 0.75rem; border-top: 1px solid rgba(255,255,255,0.2); padding-top: 8px;">
                    <span><i class="fas fa-id-card me-1"></i> Membership: Rp {{ number_format($incomeMembership, 0, ',', '.') }}</span>
                    <span><i class="fas fa-hamburger me-1"></i> F&B: Rp {{ number_format($incomeFnb, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-box bg-danger shadow-sm">
                <h6 class="text-white-50 text-uppercase fw-bold mb-2"><i class="fas fa-arrow-up me-2"></i>Total Beban / Pengeluaran</h6>
                <h2 class="fw-bold mb-0">Rp {{ number_format($expense, 0, ',', '.') }}</h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-box shadow-sm stat-box-orange" style="background: linear-gradient(135deg, #f26822 0%, #ff9259 100%);">
                <h6 class="text-white-50 text-uppercase fw-bold mb-2"><i class="fas fa-wallet me-2"></i>Laba Bersih (Net Profit)</h6>
                <h2 class="fw-bold mb-0">Rp {{ number_format($netProfit, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>

    <!-- Status Keuangan Laporan (Hanya muncul saat cetak PDF) -->
    <div class="d-none d-print-block mb-4 p-3 bg-light border rounded-3">
        <h5 class="fw-bold text-dark mb-0 d-flex align-items-center justify-content-between">
            <span>Status Keuangan Bulan Ini:</span>
            @if($netProfit > 0) 
                <span class="text-success fw-bold"><i class="fas fa-arrow-up me-1"></i> PROFIT (UNTUNG)</span>
            @elseif($netProfit < 0) 
                <span class="text-danger fw-bold"><i class="fas fa-arrow-down me-1"></i> DEFISIT (RUGI)</span>
            @else 
                <span class="text-secondary fw-bold">STABIL (BEP)</span> 
            @endif
        </h5>
    </div>

    <div class="row g-4">
        <!-- Rincian Pengeluaran (Mengambil lebar penuh saat cetak) -->
        <div class="col-lg-6 print-full-width">
            <div class="card card-modern p-3 h-100">
                <h6 class="fw-bold text-dark border-bottom pb-3 mb-3"><i class="fas fa-list-ul text-brand-orange me-2"></i> Rincian Pengeluaran Bulan Ini</h6>
                <ul class="list-group list-group-flush">
                    @forelse($expenseByCategory as $cat)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span class="fw-medium text-dark">{{ $cat->title }}</span>
                        <span class="fw-bold text-danger">- Rp {{ number_format($cat->total, 0, ',', '.') }}</span>
                    </li>
                    @empty
                    <li class="list-group-item text-center text-muted py-5 border-0">
                        <i class="fas fa-check-circle fs-2 text-success opacity-25 d-block mb-3"></i>
                        Tidak ada pengeluaran operasional di bulan ini.
                    </li>
                    @endforelse
                </ul>
            </div>
        </div>

        <!-- Kolom Status Keuangan Layar (Disembunyikan saat cetak) -->
        <div class="col-lg-6 d-print-none">
            <div class="card card-modern p-4 h-100 bg-light d-flex align-items-center justify-content-center text-center">
                <div class="text-muted opacity-25 mb-4" style="font-size: 60px;"><i class="fas fa-file-invoice-dollar"></i></div>
                <h5 class="fw-bold text-dark mb-2">Status Keuangan:
                    @if($netProfit > 0) <span class="badge bg-success rounded-pill px-3 py-2 ms-1"><i class="fas fa-arrow-up me-1"></i> PROFIT</span>
                    @elseif($netProfit < 0) <span class="badge bg-danger rounded-pill px-3 py-2 ms-1"><i class="fas fa-arrow-down me-1"></i> DEFISIT</span>
                    @else <span class="badge bg-secondary rounded-pill px-3 py-2 ms-1">STABIL (BEP)</span> @endif
                </h5>
                <p class="small text-muted mt-2 mx-md-4">Laporan laba rugi ini membandingkan seluruh total pendapatan dari Kasir (Membership & Produk F&B) dengan total pengeluaran operasional yang Anda catat pada bulan terkait.</p>
                <button class="btn btn-brand-orange rounded-pill px-4 py-2 mt-3 shadow-sm fw-bold" onclick="window.print()"><i class="fas fa-print me-2"></i> Cetak Dokumen</button>
            </div>
        </div>
    </div>

    <!-- Tanda Tangan Cetak PDF (Hanya muncul saat cetak) -->
    <div class="d-none d-print-block mt-5 pt-4">
        <div class="row justify-content-end">
            <div class="col-4 text-center">
                <p class="mb-5">Medan, {{ now()->format('d-m-Y') }}</p>
                <br><br>
                <p class="fw-bold text-dark mb-0" style="text-decoration: underline;">{{ Auth::user()->name }}</p>
                <p class="text-muted small">{{ strtoupper(Auth::user()->role) }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
