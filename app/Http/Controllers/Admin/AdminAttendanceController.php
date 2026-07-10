<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class AdminAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $filterDate = $request->input('date', Carbon::today()->format('Y-m-d'));

        // 1. Ambil data absensi Member Bulanan
        $attendances = Attendance::with("member")
            ->whereDate("check_in_time", $filterDate)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'Member Bulanan',
                    'member_code' => $item->member->member_code ?? '-',
                    'member_name' => $item->member->name ?? 'Unknown',
                    'time' => Carbon::parse($item->check_in_time),
                ];
            });

        // 2. Ambil data Tiket Harian (Dari tabel transaksi paket Harian)
        $harianVisits = Transaction::with(['member', 'package'])
            ->whereHas('package', function($q) {
                $q->where('category', 'harian');
            })
            ->whereDate('created_at', $filterDate)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'Tiket Harian',
                    'member_code' => $item->member->member_code ?? 'PENGUNJUNG UMUM',
                    'member_name' => $item->member->name ?? 'Pengunjung Umum',
                    'time' => Carbon::parse($item->created_at),
                ];
            });

        // 3. Gabungkan dan urutkan berdasarkan waktu terbaru
        $combinedVisits = $attendances->concat($harianVisits)->sortByDesc('time')->values();

        // 4. Buat paginasi manual untuk Collection
        $perPage = 50;
        $page = $request->input('page', 1);
        $paginatedVisits = new LengthAwarePaginator(
            $combinedVisits->forPage($page, $perPage),
            $combinedVisits->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view("admin.attendances.index", [
            'visits' => $paginatedVisits,
            'filterDate' => $filterDate
        ]);
    }
}
