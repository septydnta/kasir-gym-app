<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Member - Hasya Gym</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 10px;
            color: #334155;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
        }

        /* Letterhead Table */
        .letterhead-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            border: none;
        }

        .letterhead-table td {
            border: none;
            padding: 0;
        }

        .brand-title {
            font-size: 24px;
            font-weight: 800;
            color: #1e293b;
            letter-spacing: -0.5px;
            line-height: 1.1;
        }

        .brand-orange {
            color: #f26822;
        }

        .brand-subtitle {
            font-size: 11px;
            font-weight: 600;
            color: #475569;
            margin-top: 4px;
        }

        .brand-address {
            font-size: 9.5px;
            color: #64748b;
            margin-top: 2px;
            line-height: 1.3;
        }

        .divider {
            border: none;
            border-top: 2px solid #f26822;
            margin-bottom: 20px;
        }

        /* Subtitle Bar */
        .title-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            border: none;
        }

        .title-table td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        .report-title {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            border-left: 4px solid #f26822;
            padding-left: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .print-date {
            font-size: 9.5px;
            color: #64748b;
            text-align: right;
        }

        /* Summary Cards Table */
        .summary-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: separate;
            border-spacing: 8px 0;
        }

        .summary-table td {
            border: none;
            padding: 0;
        }

        .summary-card {
            border-radius: 6px;
            padding: 10px 8px;
            text-align: center;
        }

        .card-orange {
            background-color: #fff8f5;
            border: 1px solid #ffdcd0;
            border-left: 4px solid #f26822;
        }

        .card-blue {
            background-color: #f5faff;
            border: 1px solid #cfe2ff;
            border-left: 4px solid #0d6efd;
        }

        .card-green {
            background-color: #f7fcf9;
            border: 1px solid #d1e7dd;
            border-left: 4px solid #198754;
        }

        .card-slate {
            background-color: #fafbfc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #64748b;
        }

        .summary-value {
            font-size: 18px;
            font-weight: 800;
            line-height: 1.1;
        }

        .value-orange { color: #f26822; }
        .value-blue { color: #0d6efd; }
        .value-green { color: #198754; }
        .value-slate { color: #334155; }

        .summary-label {
            font-size: 8px;
            color: #64748b;
            font-weight: 700;
            margin-top: 3px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* Data Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        .data-table th {
            background-color: #1e293b;
            color: #ffffff;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 8.5px;
            text-align: center;
            border: 1px solid #334155;
            padding: 8px 5px;
            letter-spacing: 0.5px;
        }

        .data-table td {
            border: 1px solid #cbd5e1;
            padding: 8px 6px;
            font-size: 9.5px;
            color: #334155;
            vertical-align: middle;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* Text Utilities */
        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .member-code {
            font-family: 'Courier New', Courier, monospace;
            font-weight: 700;
            color: #f26822;
            font-size: 9px;
            letter-spacing: -0.2px;
        }

        /* Badges */
        .badge-category-umum {
            color: #1e3a8a;
            background-color: #dbeafe;
            padding: 3px 6px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 8px;
            display: inline-block;
            letter-spacing: 0.2px;
        }

        .badge-category-pelajar {
            color: #115e59;
            background-color: #ccfbf1;
            padding: 3px 6px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 8px;
            display: inline-block;
            letter-spacing: 0.2px;
        }

        .badge-category-default {
            color: #374151;
            background-color: #f3f4f6;
            padding: 3px 6px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 8px;
            display: inline-block;
            letter-spacing: 0.2px;
        }

        .badge-status-aktif {
            color: #065f46;
            background-color: #d1fae5;
            padding: 3px 6px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 8px;
            display: inline-block;
        }

        .badge-status-off {
            color: #991b1b;
            background-color: #fee2e2;
            padding: 3px 6px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 8px;
            display: inline-block;
        }

        .footer {
            position: fixed;
            bottom: -15px;
            width: 100%;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
        }
    </style>
</head>

<body>

    <table class="letterhead-table">
        <tr>
            <td width="70">
                <img src="{{ public_path('images/logo.png') }}" alt="Hasya Gym Logo" style="width: 55px; height: 55px; object-fit: contain;">
            </td>
            <td style="padding-left: 12px; vertical-align: middle;">
                <div class="brand-title">HASYA <span class="brand-orange">GYM</span></div>
                <div class="brand-subtitle">Gym Pontianak Pertama Khusus Wanita</div>
                <div class="brand-address">Gg. Wisata No.4, Bangka Belitung Darat, Kec. Pontianak Tenggara, Kota Pontianak, Kalimantan Barat 78116</div>
            </td>
        </tr>
    </table>

    <hr class="divider">

    <table class="title-table">
        <tr>
            <td class="text-left">
                <div class="report-title">Laporan Data Keanggotaan (Member)</div>
            </td>
            <td class="text-right">
                <div class="print-date">Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }} WIB</div>
            </td>
        </tr>
    </table>

    <!-- Kotak Ringkasan Statistik -->
    <table class="summary-table">
        <tr>
            <td width="25%">
                <div class="summary-card card-orange">
                    <div class="summary-value value-orange">{{ $totalUmum }}</div>
                    <div class="summary-label">Member Umum</div>
                </div>
            </td>
            <td width="25%">
                <div class="summary-card card-blue">
                    <div class="summary-value value-blue">{{ $totalPelajarLansia }}</div>
                    <div class="summary-label">Member Pelajar/Lansia</div>
                </div>
            </td>
            <td width="25%">
                <div class="summary-card card-green">
                    <div class="summary-value value-green">{{ $totalHarian }}</div>
                    <div class="summary-label">Tiket Harian Terjual</div>
                </div>
            </td>
            <td width="25%">
                <div class="summary-card card-slate">
                    <div class="summary-value value-slate">{{ $totalAktif }}</div>
                    <div class="summary-label">Total Bulan {{ $currentMonthName }}</div>
                </div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="14%">ID Member</th>
                <th width="16%">Nama Lengkap</th>
                <th width="12%">Kategori Paket</th>
                <th width="13%">Instagram</th>
                <th width="16%">Paket Terakhir</th>
                <th width="7%">Kunjungan</th>
                <th width="11%">Masa Aktif</th>
                <th width="8%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($members as $index => $member)
                @php
                    $latestTx = $member->membershipTransactions->first();
                    $packageName = $latestTx && $latestTx->package ? $latestTx->package->name : '-';
                    $category = $latestTx && $latestTx->package ? strtoupper(str_replace('_', ' ', $latestTx->package->category)) : '-';
                    $activeUntil = $latestTx ? \Carbon\Carbon::parse($latestTx->active_until)->format('d-m-Y') : '-';
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center member-code">{{ $member->member_code }}</td>
                    <td style="font-weight: 500;">{{ $member->name }}</td>
                    <td class="text-center">
                        @if($category == 'UMUM')
                            <span class="badge-category-umum">UMUM</span>
                        @elseif($category == 'PELAJAR LANSIA')
                            <span class="badge-category-pelajar">PELAJAR/LANSIA</span>
                        @else
                            <span class="badge-category-default">{{ $category }}</span>
                        @endif
                    </td>
                    <td class="text-center">{{ $member->instagram ? '@' . ltrim($member->instagram, '@') : '-' }}</td>
                    <td class="text-center">{{ $packageName }}</td>
                    <td class="text-center" style="font-weight: bold; color: #1e293b;">{{ $member->attendances_count }}x</td>
                    <td class="text-center">{{ $activeUntil }}</td>
                    <td class="text-center">
                        @if ($member->status == 'aktif')
                            <span class="badge-status-aktif">AKTIF</span>
                        @else
                            <span class="badge-status-off">OFF</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 20px; color: #64748b;">Belum ada data member yang terdaftar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tanda Tangan Cetak PDF -->
    <div style="margin-top: 35px; width: 100%;">
        <table style="width: 100%; border: none;">
            <tr>
                <td style="border: none; width: 70%;"></td>
                <td style="border: none; width: 30%; text-align: center; font-size: 10px;">
                    <p style="margin-bottom: 50px; color: #334155;">Pontianak, {{ now()->format('d-m-Y') }}</p>
                    <p style="font-weight: bold; text-decoration: underline; color: #0f172a; margin-bottom: 2px;">{{ Auth::user()->name }}</p>
                    <p style="color: #64748b; font-size: 8.5px; text-transform: uppercase;">{{ Auth::user()->role }} HASYA GYM</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Dokumen Laporan Data Keanggotaan Hasya Gym. Dicetak otomatis &copy; {{ date('Y') }}
    </div>

</body>

</html>
