<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MemberProfileResource;
use App\Http\Resources\MembershipTransactionResource;
use App\Services\MemberMembershipService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    protected MemberMembershipService $membershipService;

    public function __construct(MemberMembershipService $membershipService)
    {
        $this->membershipService = $membershipService;
    }

    /**
     * Mengambil profil lengkap member yang sedang login.
     */
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'message' => 'Data profil member berhasil diambil.',
            'data' => new MemberProfileResource($request->user()),
        ]);
    }

    /**
     * Mengambil status paket membership aktif, tanggal mulai/akhir, dan sisa hari.
     */
    public function membership(Request $request): JsonResponse
    {
        $activeMembership = $this->membershipService->getActiveMembership($request->user());

        return response()->json([
            'message' => 'Data membership berhasil diambil.',
            'data' => $activeMembership,
        ]);
    }

    /**
     * Mengambil riwayat transaksi membership milik member yang sedang login.
     */
    public function membershipHistory(Request $request): JsonResponse
    {
        $perPage = (int) $request->input('per_page', 15);
        if ($perPage < 1 || $perPage > 100) {
            $perPage = 15;
        }

        $history = $this->membershipService->getMembershipHistory($request->user(), $perPage);

        return response()->json([
            'message' => 'Riwayat transaksi membership berhasil diambil.',
            'data' => [
                'items' => MembershipTransactionResource::collection($history),
                'pagination' => [
                    'current_page' => $history->currentPage(),
                    'last_page' => $history->lastPage(),
                    'per_page' => $history->perPage(),
                    'total' => $history->total(),
                ],
            ],
        ]);
    }
}
