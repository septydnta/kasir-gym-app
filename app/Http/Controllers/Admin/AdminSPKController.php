<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\SawCriterion;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminSPKController extends Controller
{
    public function index()
    {
        // 1. Ambil seluruh konfigurasi bobot kriteria SAW dari database
        $criteria = SawCriterion::all()->pluck("weight", "code")->toArray();

        $weights = [
            'C1' => ($criteria["C1"] ?? 35.0) / 100,
            'C2' => ($criteria["C2"] ?? 30.0) / 100,
            'C3' => ($criteria["C3"] ?? 20.0) / 100,
            'C4' => ($criteria["C4"] ?? 15.0) / 100,
        ];

        $rankingsMap = \App\Services\SPKService::getRankings();
        $rankings = array_values($rankingsMap);

        $maxValues = ['C1' => 1.0, 'C2' => 1.0, 'C3' => 1.0, 'C4' => 1.0];
        foreach ($rankings as $item) {
            $maxValues['C1'] = max($maxValues['C1'], $item['raw']['C1']);
            $maxValues['C2'] = max($maxValues['C2'], $item['raw']['C2']);
            $maxValues['C3'] = max($maxValues['C3'], $item['raw']['C3']);
            $maxValues['C4'] = max($maxValues['C4'], $item['raw']['C4']);
        }

        return view("admin.spk.index", compact("rankings", "weights", "maxValues"));
    }
}
