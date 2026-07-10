<?php

namespace App\Services;

use App\Models\Member;
use App\Models\SawCriterion;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class SPKService
{
    public static function getRankings()
    {
        return Cache::remember('spk_rankings', 60, function () {
            return self::calculateRankings();
        });
    }

    public static function calculateRankings()
    {
        // 1. Ambil seluruh konfigurasi bobot kriteria SAW dari database
        $criteria = SawCriterion::all()->pluck("weight", "code")->toArray();

        $weights = [
            'C1' => ($criteria["C1"] ?? 35.0) / 100, // Kehadiran
            'C2' => ($criteria["C2"] ?? 30.0) / 100, // Perpanjangan
            'C3' => ($criteria["C3"] ?? 20.0) / 100, // Lama Member
            'C4' => ($criteria["C4"] ?? 15.0) / 100, // Transaksi
        ];

        // 2. Ambil data agregat mentah member via Eloquent
        $membersRaw = Member::withCount("attendances")
            ->withSum("transactions", "total_amount")
            ->where("status", "aktif")
            ->get();

        if ($membersRaw->isEmpty()) {
            return [];
        }

        $matrixX = [];
        $maxValues = ['C1' => 1.0, 'C2' => 1.0, 'C3' => 1.0, 'C4' => 1.0];

        // 3. Konstruksi Matriks Keputusan Awal (X) & Cari Max Value
        foreach ($membersRaw as $member) {
            $c1 = (float) $member->attendances_count;
            $c2 = (float) $member->renewal_count;
            $c3 = (int) ($member->created_at ? $member->created_at->diffInMonths(Carbon::now()) : 0);
            $c4 = (float) ($member->transactions_sum_total_amount ?? 0);

            $matrixX[$member->id] = [
                'member' => $member,
                'C1' => $c1, 'C2' => $c2, 'C3' => $c3, 'C4' => $c4
            ];

            // Mencari Nilai Maksimum (Benefit)
            $maxValues['C1'] = max($maxValues['C1'], $c1);
            $maxValues['C2'] = max($maxValues['C2'], $c2);
            $maxValues['C3'] = max($maxValues['C3'], $c3);
            $maxValues['C4'] = max($maxValues['C4'], $c4);
        }

        $rankings = [];

        // 4. Tahap Normalisasi Matriks (R) & Perhitungan Preferensi Akhir (V)
        foreach ($matrixX as $id => $item) {
            $r1 = $item['C1'] / ($maxValues['C1'] ?: 1.0);
            $r2 = $item['C2'] / ($maxValues['C2'] ?: 1.0);
            $r3 = $item['C3'] / ($maxValues['C3'] ?: 1.0);
            $r4 = $item['C4'] / ($maxValues['C4'] ?: 1.0);

            $finalScore = ($r1 * $weights['C1']) +
                          ($r2 * $weights['C2']) +
                          ($r3 * $weights['C3']) +
                          ($r4 * $weights['C4']);

            $rankings[$id] = [
                'member' => $item['member'],
                'raw' => ['C1' => $item['C1'], 'C2' => $item['C2'], 'C3' => $item['C3'], 'C4' => $item['C4']],
                'normalized' => ['C1' => $r1, 'C2' => $r2, 'C3' => $r3, 'C4' => $r4],
                'score' => round($finalScore, 4)
            ];
        }

        // Urutkan preferensi tertinggi ke terendah
        uasort($rankings, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        return $rankings;
    }
}
