<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Models\Member;
use App\Models\Transaction;
use App\Models\Attendance; // Pastikan model Attendance di-import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CashierDashboardController extends Controller
{
    public function index()
    {
        // 1. Cek status Shift Kasir
        $activeShift = Shift::where("cashier_id", Auth::id())
            ->where("status", "open")
            ->first();

        $todayTransactions = collect();
        if ($activeShift) {
            $todayTransactions = Transaction::where("cashier_id", Auth::id())
                ->where("created_at", ">=", $activeShift->start_time)
                ->get();
        }

        // ==========================================
        // DATA TAMBAHAN UNTUK WIDGET ATAS & CHECK-IN
        // ==========================================

        // Menghitung jumlah check-in hari ini
        $checkinsToday = Attendance::whereDate(
            "created_at",
            Carbon::today(),
        )->count();

        // Menghitung total member aktif
        $activeMembers = Member::where("status", "aktif")->count();

        // Total pendapatan shift berjalan
        $shiftRevenue = $todayTransactions->sum("total_amount");

        // Tiket harian terjual hari ini
        $dailyTickets = Transaction::whereDate("created_at", Carbon::today())
            ->whereHas('package', function($q) {
                $q->where('category', 'harian');
            })->count();

        // Mengambil 4 data check-in terbaru
        $recentCheckins = Attendance::with("member")
            ->orderBy("created_at", "desc")
            ->take(4)
            ->get();

        // ==========================================
        // 2. LOGIKA SPK SAW (AMBIL TOP 3 MEMBER)
        // ==========================================
        $rankingsMap = \App\Services\SPKService::getRankings();
        $topLoyalMembers = array_slice(array_values($rankingsMap), 0, 3);

        return view(
            "kasir.dashboard",
            compact(
                "activeShift",
                "todayTransactions",
                "topLoyalMembers",
                "checkinsToday",
                "activeMembers",
                "shiftRevenue",
                "dailyTickets",
                "recentCheckins",
            ),
        );
    }

    public function openShift(Request $request)
    {
        if ($request->has('start_balance')) {
            $request->merge([
                'start_balance' => str_replace('.', '', $request->start_balance)
            ]);
        }

        $request->validate(["start_balance" => "required|numeric|min:0"]);

        Shift::create([
            "cashier_id" => Auth::id(),
            "start_balance" => $request->start_balance,
            "start_time" => Carbon::now(),
            "status" => "open",
        ]);

        return back()->with(
            "success",
            "Shift berhasil dibuka! Anda sekarang dapat melakukan transaksi.",
        );
    }

    public function closeShift(Request $request)
    {
        if ($request->has('end_balance')) {
            $request->merge([
                'end_balance' => str_replace('.', '', $request->end_balance)
            ]);
        }
        if ($request->has('total_revenue')) {
            $request->merge([
                'total_revenue' => str_replace('.', '', $request->total_revenue)
            ]);
        }

        $request->validate([
            "end_balance" => "required|numeric|min:0",
            "total_revenue" => "required|numeric|min:0",
        ]);

        $activeShift = Shift::where("cashier_id", Auth::id())
            ->where("status", "open")
            ->first();

        if (!$activeShift) {
            return back()->with("error", "Tidak ada shift yang sedang aktif.");
        }

        $todayTransactions = Transaction::where("cashier_id", Auth::id())
            ->where("created_at", ">=", $activeShift->start_time)
            ->get();

        // Pendapatan tunai menurut sistem (yang masuk ke laci kasir)
        $cashRevenue = $todayTransactions->where("payment_method", "Tunai")->sum("total_amount");
        
        // Ekspektasi saldo laci = modal awal + pendapatan tunai
        $expectedBalance = $activeShift->start_balance + $cashRevenue;
        
        // Selisih kas laci = saldo fisik akhir - ekspektasi saldo laci
        $difference = $request->end_balance - $expectedBalance;

        $activeShift->update([
            "end_balance" => $request->end_balance,
            "end_time" => Carbon::now(),
            "status" => "closed",
            "total_revenue" => $request->total_revenue, // Nominal uang masuk fisik yang dilaporkan kasir
            "expected_balance" => $expectedBalance,
            "difference" => $difference,
        ]);

        $differenceInRibu = $difference / 1000;
        $message = "Shift berhasil ditutup. ";
        if ($difference > 0) {
            $message .= "Selisih Kas: Rp " . number_format($difference, 0, ",", ".") . " (" . $differenceInRibu . " Ribu Lebih)";
        } elseif ($difference < 0) {
            $message .= "Selisih Kas: Rp " . number_format(abs($difference), 0, ",", ".") . " (" . abs($differenceInRibu) . " Ribu Kurang)";
        } else {
            $message .= "Rekonsiliasi kas sempurna.";
        }

        return redirect()
            ->route("kasir.dashboard")
            ->with("success", $message);
    }
}
