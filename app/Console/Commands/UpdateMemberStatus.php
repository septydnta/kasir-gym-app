<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class UpdateMemberStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gym:update-member-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Periksa dan perbarui status member (Aktif -> Grace Period -> Tidak Aktif) berdasarkan masa tenggang 3 hari.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Memulai proses update status member...");
        Log::info("Scheduler: Memulai proses update status member.");

        $today = Carbon::today();
        
        // Hanya proses member yang saat ini aktif atau dalam masa tenggang
        $members = Member::whereIn('status', ['aktif', 'grace_period'])
            ->where('member_code', 'like', 'MEM-%')
            ->with(['membershipTransactions' => function($q) {
                $q->orderBy('active_until', 'desc');
            }])
            ->get();

        $graceCount = 0;
        $inactiveCount = 0;

        foreach ($members as $member) {
            $latestTx = $member->membershipTransactions->first();
            
            if ($latestTx) {
                $activeUntil = Carbon::parse($latestTx->active_until)->startOfDay();
                
                // Jika sudah melewati masa aktif
                if ($today->gt($activeUntil)) {
                    $daysPassed = $today->diffInDays($activeUntil);
                    
                    if ($daysPassed <= 3) {
                        // Masih dalam masa tenggang 3 hari
                        if ($member->status !== 'grace_period') {
                            $member->update(['status' => 'grace_period']);
                            $graceCount++;
                            Log::info("Member {$member->member_code} masuk Grace Period (Lewat {$daysPassed} hari).");
                        }
                    } else {
                        // Sudah lewat dari 3 hari, nonaktifkan dan kosongkan slot
                        if ($member->status !== 'tidak aktif') {
                            $member->update(['status' => 'tidak aktif']);
                            $inactiveCount++;
                            Log::info("Member {$member->member_code} Nonaktif (Lewat {$daysPassed} hari). Slot dikosongkan.");
                        }
                    }
                } else {
                    // Jika ada member grace period yang tiba-tiba aktif (misal karena admin edit manual tanggalnya mundur)
                    if ($member->status !== 'aktif') {
                        $member->update(['status' => 'aktif']);
                    }
                }
            } else {
                // Jika member tidak punya transaksi (anomali), nonaktifkan
                 if ($member->status !== 'tidak aktif') {
                     $member->update(['status' => 'tidak aktif']);
                 }
            }
        }

        $this->info("Selesai. {$graceCount} member masuk Grace Period, {$inactiveCount} member dinonaktifkan.");
        Log::info("Scheduler: Selesai update. Grace Period: {$graceCount}, Nonaktif: {$inactiveCount}.");
    }
}
