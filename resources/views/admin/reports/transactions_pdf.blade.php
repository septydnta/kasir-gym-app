<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi Global - Hasya Gym</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .header {
            width: 100%;
            margin-bottom: 20px;
            border-bottom: 2px solid #f26822;
            padding-bottom: 10px;
        }
        .header table {
            width: 100%;
            border-collapse: collapse;
        }
        .header td {
            vertical-align: middle;
            border: none;
        }
        .logo-text {
            font-size: 24px;
            font-weight: bold;
            color: #f26822;
            letter-spacing: 1px;
        }
        .gym-info {
            text-align: left;
            font-size: 9px;
            color: #666;
        }
        .report-title {
            text-align: right;
            font-size: 16px;
            font-weight: bold;
            color: #333;
            text-transform: uppercase;
        }
        .report-meta {
            text-align: right;
            font-size: 10px;
            color: #555;
            margin-top: 5px;
        }
        .summary-box {
            width: 100%;
            margin-bottom: 20px;
        }
        .summary-box table {
            width: 100%;
            border-collapse: collapse;
        }
        .summary-card {
            background-color: #f8f9fa;
            border: 1px solid #edf1f5;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
        }
        .summary-label {
            font-size: 9px;
            text-transform: uppercase;
            color: #777;
            margin-bottom: 4px;
            font-weight: bold;
        }
        .summary-value {
            font-size: 16px;
            font-weight: bold;
            color: #f26822;
        }
        .table-title {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
            border-left: 3px solid #f26822;
            padding-left: 6px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .data-table th {
            background-color: #f8f9fa;
            color: #555;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8px;
            border-bottom: 2px solid #edf1f5;
            padding: 8px 6px;
            text-align: left;
        }
        .data-table td {
            padding: 8px 6px;
            border-bottom: 1px solid #edf1f5;
            vertical-align: middle;
        }
        .text-right {
            text-align: right !important;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 8px;
            font-weight: bold;
            border-radius: 4px;
            text-transform: uppercase;
        }
        .badge-membership {
            background-color: #e2e3e5;
            color: #383d41;
        }
        .badge-fnb {
            background-color: #fff3cd;
            color: #856404;
        }
        .badge-payment {
            background-color: #d4edda;
            color: #155724;
        }
        .footer {
            width: 100%;
            margin-top: 20px;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
        }
        .signature-table td {
            border: none;
            text-align: center;
            font-size: 10px;
        }
        .signature-space {
            height: 60px;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <table>
            <tr>
                <td>
                    <span class="logo-text">HASYA GYM</span>
                    <div class="gym-info">
                        Kawasan Ruko Hasya, Jln. Raya Gym No. 10<br>
                        Telp: 0812-XXXX-XXXX | Email: info@hasyagym.com
                    </div>
                </td>
                <td>
                    <div class="report-title">Laporan Transaksi Global</div>
                    <div class="report-meta">
                        Mode Filter: <strong>{{ ucfirst($filterMode) }}</strong><br>
                        Periode: 
                        @if($filterMode === 'bulanan')
                            <strong>{{ \Carbon\Carbon::parse(request('month', \Carbon\Carbon::today()->format('Y-m')))->translatedFormat('F Y') }}</strong>
                        @else
                            <strong>{{ \Carbon\Carbon::parse(request('start_date', \Carbon\Carbon::today()->format('Y-m-d')))->translatedFormat('d M Y') }}</strong> s/d 
                            <strong>{{ \Carbon\Carbon::parse(request('end_date', \Carbon\Carbon::today()->format('Y-m-d')))->translatedFormat('d M Y') }}</strong>
                        @endif
                        <br>
                        Tipe: <strong>
                            @if(request('type') == 'fnb') F&B Products
                            @elseif(request('type') == 'membership') Membership (Semua Paket)
                            @elseif(request('type') == 'membership_pelajar_lansia') Membership (Pelajar & Lansia)
                            @elseif(request('type') == 'membership_umum') Membership (Umum)
                            @elseif(request('type') == 'membership_harian') Membership (Harian)
                            @else Semua Transaksi
                            @endif
                        </strong><br>
                        Tanggal Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Ringkasan Finansial -->
    <div class="summary-box">
        <table style="width: 100%;">
            <tr>
                <td style="width: 33%; padding-right: 10px;">
                    <div class="summary-card">
                        <div class="summary-label">Total Transaksi</div>
                        <div class="summary-value">{{ $transactions->count() }}</div>
                    </div>
                </td>
                <td style="width: 33%; padding: 0 5px;">
                    <div class="summary-card">
                        <div class="summary-label">Total Pendapatan</div>
                        <div class="summary-value">Rp {{ number_format($transactions->sum('total_amount'), 0, ',', '.') }}</div>
                    </div>
                </td>
                <td style="width: 33%; padding-left: 10px;">
                    <div class="summary-card">
                        <div class="summary-label">Metode Tunai / Non-Tunai</div>
                        <div class="summary-value" style="font-size: 11px; color: #555; padding-top: 4px;">
                            Tunai: Rp {{ number_format($transactions->where('payment_method', 'Tunai')->sum('total_amount'), 0, ',', '.') }}<br>
                            Non-Tunai: Rp {{ number_format($transactions->whereIn('payment_method', ['QRIS', 'Transfer', 'Qris'])->sum('total_amount'), 0, ',', '.') }}
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Daftar Transaksi -->
    <div class="table-title">Daftar Transaksi Masuk</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 12%;">Waktu</th>
                <th style="width: 12%;">No. Transaksi</th>
                <th style="width: 25%;">Tipe & Keterangan</th>
                <th style="width: 13%;">Kasir</th>
                <th style="width: 18%;">Pelanggan</th>
                <th style="width: 10%;">Metode</th>
                <th style="width: 10%;" class="text-right">Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $trx)
            <tr>
                <td>
                    <strong>{{ \Carbon\Carbon::parse($trx->created_at)->format('d M Y') }}</strong><br>
                    <span style="color: #666; font-size: 9px;">{{ \Carbon\Carbon::parse($trx->created_at)->format('H:i') }} WIB</span>
                </td>
                <td>
                    <span style="font-family: monospace; font-weight: bold;">#TRX-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</span>
                </td>
                <td>
                    @if($trx->transaction_type == 'membership')
                        <span class="badge badge-membership">Membership</span>
                        <div style="font-weight: bold; color: #f26822; margin-top: 2px;">
                            {{ $trx->membershipTransaction->package->name ?? 'Paket Terhapus' }}
                        </div>
                    @else
                        <span class="badge badge-fnb">Retail F&B</span>
                        <div style="color: #555; margin-top: 2px;">Pembelian Produk F&B</div>
                    @endif
                </td>
                <td>{{ $trx->cashier->name ?? '-' }}</td>
                <td>
                    <strong>{{ $trx->member->name ?? 'Pengunjung Umum' }}</strong>
                    @if(isset($trx->member->member_code))
                        <div style="font-size: 9px; color: #666; margin-top: 1px;">{{ $trx->member->member_code }}</div>
                    @endif
                </td>
                <td>
                    <span class="badge badge-payment">{{ $trx->payment_method }}</span>
                </td>
                <td class="text-right" style="font-weight: bold; font-size: 12px;">
                    Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; color: #777; padding: 20px;">
                    Belum ada data transaksi yang tercatat pada periode ini.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tanda Tangan -->
    <div class="footer">
        <table class="signature-table">
            <tr>
                <td style="width: 70%;"></td>
                <td style="width: 30%;">
                    <div>Hasya Gym, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</div>
                    <div style="font-weight: bold; margin-top: 5px;">Mengetahui,</div>
                    <div class="signature-space"></div>
                    <div style="font-weight: bold; text-decoration: underline; text-transform: uppercase;">{{ Auth::user()->name }}</div>
                    <div style="color: #555; font-size: 9px; margin-top: 2px;">Admin Hasya Gym</div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
