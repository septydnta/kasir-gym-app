<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\AttendanceResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * Mengambil riwayat absensi milik member yang sedang login (paginated, opsional filter bulan: YYYY-MM).
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = min(50, max(1, (int) $request->input('per_page', 15)));

        $query = $request->user()->attendances()->orderBy('check_in_time', 'desc');

        // Filter bulan (format: YYYY-MM, contoh: 2026-10)
        $month = $request->input('month');
        if ($month !== null && $month !== '') {
            if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
                return response()->json([
                    'message' => 'Format parameter month tidak valid. Gunakan format YYYY-MM (contoh: 2026-10).',
                    'data' => null,
                ], 422);
            }

            [$year, $m] = explode('-', $month);
            $query->whereYear('check_in_time', (int) $year)
                  ->whereMonth('check_in_time', (int) $m);
        }

        $attendances = $query->paginate($perPage);

        return response()->json([
            'message' => 'Riwayat absensi berhasil diambil.',
            'data' => [
                'items' => AttendanceResource::collection($attendances),
                'pagination' => [
                    'current_page' => $attendances->currentPage(),
                    'last_page' => $attendances->lastPage(),
                    'per_page' => $attendances->perPage(),
                    'total' => $attendances->total(),
                ],
            ],
        ]);
    }
}
