@extends('layouts.admin')

@section('content')
    <style>
        .text-brand-orange {
            color: #f26822 !important;
        }

        .bg-brand-orange {
            background: linear-gradient(135deg, #f26822 0%, #ff9259 100%) !important;
        }

        .card-modern {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        }

        /* Styling Tabs */
        .nav-tabs {
            border-bottom: 2px solid #edf1f5;
        }

        .nav-tabs .nav-link {
            color: #6c757d;
            font-weight: 600;
            border: none;
            border-bottom: 3px solid transparent;
            padding: 12px 25px;
            transition: 0.3s;
        }

        .nav-tabs .nav-link:hover {
            color: #f26822;
        }

        .nav-tabs .nav-link.active {
            color: #f26822;
            background: transparent;
            border-bottom: 3px solid #f26822;
        }

        .table th {
            font-weight: 600;
            font-size: 0.85rem;
            color: #555;
            background-color: #f8f9fa;
        }

        .table td {
            vertical-align: middle;
        }

        .rank-badge {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: bold;
        }

        .rank-1 {
            background-color: #ffd700;
            color: #856404;
            box-shadow: 0 3px 10px rgba(255, 215, 0, 0.4);
            border: 2px solid #e5c100;
        }

        .rank-2 {
            background-color: #e0e0e0;
            color: #333;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            border: 2px solid #ccc;
        }

        .rank-3 {
            background-color: #cd7f32;
            color: #fff;
            box-shadow: 0 3px 10px rgba(205, 127, 50, 0.4);
            border: 2px solid #b8732d;
        }
    </style>

    <div class="container-fluid py-3">
        <div class="mb-4">
            <h3 class="fw-bold mb-1 text-dark">Sistem Pendukung Keputusan (SAW)</h3>
            <span class="text-muted small">Perhitungan Penilaian Member Loyal Hasya Gym Berdasarkan Laporan Proyek</span>
        </div>

        <div class="card card-modern p-2 mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3 pb-2" style="border-bottom: 1px dashed #ddd;">
                    <i class="fas fa-sliders-h me-2 text-brand-orange"></i> Parameter Bobot Kriteria
                </h6>
                <div class="row text-center g-3">
                    <div class="col-md-3 col-6">
                        <div class="p-3 bg-light rounded-4 border border-light shadow-sm">
                            <small class="d-block text-muted mb-1">C1 - Kehadiran</small>
                            <h5 class="fw-bold text-dark mb-0">{{ $weights['C1'] * 100 }}%</h5>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="p-3 bg-light rounded-4 border border-light shadow-sm">
                            <small class="d-block text-muted mb-1">C2 - Perpanjangan</small>
                            <h5 class="fw-bold text-dark mb-0">{{ $weights['C2'] * 100 }}%</h5>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="p-3 bg-light rounded-4 border border-light shadow-sm">
                            <small class="d-block text-muted mb-1">C3 - Lama Member</small>
                            <h5 class="fw-bold text-dark mb-0">{{ $weights['C3'] * 100 }}%</h5>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="p-3 bg-light rounded-4 border border-light shadow-sm">
                            <small class="d-block text-muted mb-1">C4 - Transaksi</small>
                            <h5 class="fw-bold text-dark mb-0">{{ $weights['C4'] * 100 }}%</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-modern overflow-hidden p-2">
            <div class="card-header bg-white border-bottom-0 pt-2 px-3">
                <ul class="nav nav-tabs" id="spkTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#hasil" type="button"
                            role="tab">
                            <i class="fas fa-trophy me-1"></i> Hasil Perangkingan
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#dataAwal" type="button"
                            role="tab">
                            <i class="fas fa-table me-1"></i> Data Awal (Matriks X)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#normalisasi" type="button"
                            role="tab">
                            <i class="fas fa-calculator me-1"></i> Normalisasi (Matriks R)
                        </button>
                    </li>
                </ul>
            </div>

            <div class="card-body p-0 mt-3">
                <div class="tab-content" id="spkTabsContent">

                    <div class="tab-pane fade show active px-4 pb-4" id="hasil" role="tabpanel">
                        <div
                            class="alert bg-success bg-opacity-10 border border-success-subtle rounded-3 mb-4 text-success fw-medium">
                            <i class="fas fa-info-circle me-2"></i> Member dengan <strong>Nilai SAW (V) tertinggi</strong>
                            menempati peringkat teratas dan berhak mendapat promosi atau reward.
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th class="text-center" width="80">Peringkat</th>
                                        <th>ID Member</th>
                                        <th>Nama Pelanggan</th>
                                        <th class="text-center">Nilai Akhir (V)</th>
                                        <th class="text-center">Status Keputusan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($rankings as $index => $row)
                                        <tr>
                                            <td class="text-center py-3">
                                                @if ($index == 0)
                                                    <span class="rank-badge rank-1 fs-5">1</span>
                                                @elseif($index == 1)
                                                    <span class="rank-badge rank-2 fs-6">2</span>
                                                @elseif($index == 2)
                                                    <span class="rank-badge rank-3 fs-6">3</span>
                                                @else
                                                    <span class="fw-bold text-muted">{{ $index + 1 }}</span>
                                                @endif
                                            </td>
                                            <td class="text-muted fw-medium">{{ $row['member']->member_code }}</td>
                                            <td class="fw-bold text-dark fs-6">{{ $row['member']->name }}</td>
                                            <td class="text-center fw-bold text-brand-orange fs-5">
                                                {{ number_format($row['score'], 3) }}</td>
                                            <td class="text-center">
                                                @if ($index < 3)
                                                    <span
                                                        class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill px-3 py-2">Terpilih
                                                        (Loyal)</span>
                                                @else
                                                    <span
                                                        class="badge bg-light text-muted border rounded-pill px-3 py-2 fw-normal">Reguler</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">Belum ada data member yang memadai.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade px-4 pb-4" id="dataAwal" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle text-center">
                                <thead class="table-light">
                                    <tr>
                                        <th rowspan="2" class="align-middle text-start ps-3">Nama Member</th>
                                        <th colspan="4">Nilai Kriteria Alternatif</th>
                                    </tr>
                                    <tr>
                                        <th>C1<br><small class="text-muted fw-normal">(Kehadiran)</small></th>
                                        <th>C2<br><small class="text-muted fw-normal">(Perpanjangan)</small></th>
                                        <th>C3<br><small class="text-muted fw-normal">(Lama/Bulan)</small></th>
                                        <th>C4<br><small class="text-muted fw-normal">(Transaksi Rp)</small></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rankings as $row)
                                        <tr>
                                            <td class="text-start ps-3 fw-medium text-dark">{{ $row['member']->name }}</td>
                                            <td>{{ $row['raw']['C1'] }}</td>
                                            <td>{{ $row['raw']['C2'] }}</td>
                                            <td>{{ $row['raw']['C3'] }}</td>
                                            <td class="text-end pe-3">{{ number_format($row['raw']['C4'], 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                    <tr class="table-dark fw-bold">
                                        <td class="text-start ps-3">NILAI MAKSIMUM (X-Max)</td>
                                        <td>{{ $maxValues['C1'] }}</td>
                                        <td>{{ $maxValues['C2'] }}</td>
                                        <td>{{ $maxValues['C3'] }}</td>
                                        <td class="text-end pe-3">{{ number_format($maxValues['C4'], 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade px-4 pb-4" id="normalisasi" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle text-center">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-start ps-3">Nama Member</th>
                                        <th>R1 (C1)</th>
                                        <th>R2 (C2)</th>
                                        <th>R3 (C3)</th>
                                        <th>R4 (C4)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rankings as $row)
                                        <tr>
                                            <td class="text-start ps-3 fw-medium text-dark">{{ $row['member']->name }}
                                            </td>
                                            <td>{{ round($row['normalized']['C1'] * 100, 1) }}</td>
                                            <td>{{ round($row['normalized']['C2'] * 100, 1) }}</td>
                                            <td>{{ round($row['normalized']['C3'] * 100, 1) }}</td>
                                            <td>{{ round($row['normalized']['C4'] * 100, 1) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
