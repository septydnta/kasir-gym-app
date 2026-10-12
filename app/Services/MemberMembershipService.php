<?php

namespace App\Services;

use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MemberMembershipService
{
    /**
     * Menghitung status dan detail paket membership aktif member berdasarkan active_until transaksi terakhir.
     */
    public function getActiveMembership(Member $member): array
    {
        $latestTx = $member->membershipTransactions()
            ->with('package')
            ->orderBy('active_until', 'desc')
            ->first();

        if (!$latestTx) {
            return [
                'status' => 'tidak aktif',
                'status_label' => 'Belum Memiliki Paket',
                'is_active' => false,
                'is_grace_period' => false,
                'remaining_days' => 0,
                'active_from' => null,
                'active_until' => null,
                'package' => null,
            ];
        }

        $today = Carbon::today();
        $activeFrom = Carbon::parse($latestTx->active_from)->startOfDay();
        $activeUntil = Carbon::parse($latestTx->active_until)->startOfDay();

        if ($today->lte($activeUntil)) {
            $status = 'aktif';
            $statusLabel = 'Aktif';
            $remainingDays = (int) $today->diffInDays($activeUntil);
            $isActive = true;
            $isGracePeriod = false;
        } else {
            $daysPassed = (int) $activeUntil->diffInDays($today);
            if ($daysPassed <= 3) {
                $status = 'grace_period';
                $statusLabel = 'Masa Tenggang (Grace Period)';
                $remainingDays = 0;
                $isActive = false;
                $isGracePeriod = true;
            } else {
                $status = 'tidak aktif';
                $statusLabel = 'Tidak Aktif';
                $remainingDays = 0;
                $isActive = false;
                $isGracePeriod = false;
            }
        }

        return [
            'status' => $status,
            'status_label' => $statusLabel,
            'is_active' => $isActive,
            'is_grace_period' => $isGracePeriod,
            'remaining_days' => $remainingDays,
            'active_from' => $activeFrom->toDateString(),
            'active_until' => $activeUntil->toDateString(),
            'package' => $latestTx->package ? [
                'id' => $latestTx->package->id,
                'name' => $latestTx->package->name,
                'category' => $latestTx->package->category,
                'duration_days' => $latestTx->package->duration_days,
            ] : null,
        ];
    }

    /**
     * Mengambil riwayat transaksi membership milik member.
     */
    public function getMembershipHistory(Member $member, int $perPage = 15): LengthAwarePaginator
    {
        return $member->membershipTransactions()
            ->with(['package', 'transaction'])
            ->orderBy('active_until', 'desc')
            ->paginate($perPage);
    }
}
