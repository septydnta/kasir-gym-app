<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Attendance;
use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // 1. DATA METRIK (KARTU ATAS)
        $activeMembersCount = Member::where("status", "aktif")->count();
        
        // Members categorized by their latest package
        $memberStats = DB::table('members')
            ->join('membership_transactions', 'members.id', '=', 'membership_transactions.member_id')
            ->join('membership_packages', 'membership_transactions.package_id', '=', 'membership_packages.id')
            ->where('members.status', 'aktif')
            // Only consider the latest transaction per member
            ->whereIn('membership_transactions.id', function($query) {
                $query->select(DB::raw('MAX(id)'))
                    ->from('membership_transactions')
                    ->groupBy('member_id');
            })
            ->select('membership_packages.category', DB::raw('count(*) as total'))
            ->groupBy('membership_packages.category')
            ->get()
            ->pluck('total', 'category');

        $totalUmum = $memberStats->get('umum', 0);
        $totalPelajarLansia = $memberStats->get('pelajar_lansia', 0);

        $monthlyMemberVisits = Attendance::whereBetween("check_in_time", [$startOfMonth, $endOfMonth])->count();
        $monthlyHarianTickets = Transaction::whereHas('package', function($q) {
                $q->where('category', 'harian');
            })->whereBetween("created_at", [$startOfMonth, $endOfMonth])->count();
        $monthlyVisits = $monthlyMemberVisits + $monthlyHarianTickets;
        
        // Total Omzet Keseluruhan (Membership + F&B)
        $monthlyTotalRevenue = Transaction::whereBetween("created_at", [$startOfMonth, $endOfMonth])->sum("total_amount");

        $startOfLastMonth = Carbon::now()->subMonthNoOverflow()->startOfMonth();
        $endOfLastMonth = Carbon::now()->subMonthNoOverflow()->endOfMonth();
        $lastMonthRevenue = Transaction::whereBetween("created_at", [$startOfLastMonth, $endOfLastMonth])->sum("total_amount");
        $revenueVsLastMonthPct = $lastMonthRevenue > 0
            ? round(($monthlyTotalRevenue / $lastMonthRevenue) * 100)
            : ($monthlyTotalRevenue > 0 ? 100 : 0);

        $dailySales = Transaction::whereDate("created_at", $today)->sum("total_amount");
        $yesterdaySales = Transaction::whereDate("created_at", $today->copy()->subDay())->sum("total_amount");

        // Quota Member Bulanan (Maks 215)
        $quotaMax = 215;
        $countAktif = Member::where("status", "aktif")->where("member_code", "like", "MEM-%")->count();
        $countGrace = Member::where("status", "grace_period")->where("member_code", "like", "MEM-%")->count();
        $countNonaktif = Member::where("status", "tidak aktif")->where("member_code", "like", "MEM-%")->count();
        
        $quotaFilled = $countAktif + $countGrace;
        $quotaAvailable = max(0, $quotaMax - $quotaFilled);
        $quotaPercentage = $quotaMax > 0 ? min(100, round(($quotaFilled / $quotaMax) * 100)) : 0;

        // 2. DATA GRAFIK (BULANAN)
        // Grafik Kunjungan Bulanan (30 hari terakhir)
        $visitLabels = [];
        $visitData = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $visitLabels[] = $date->format('d/m');
            
            $memberVisits = Attendance::whereDate("check_in_time", $date->toDateString())->count();
            $harianVisits = Transaction::whereHas('package', function($q) {
                    $q->where('category', 'harian');
                })->whereDate("created_at", $date->toDateString())->count();
                
            $visitData[] = $memberVisits + $harianVisits;
        }

        // Grafik Pendapatan Bulanan (6 bulan terakhir)
        $revenueLabels = [];
        $revenueData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $revenueLabels[] = $month->translatedFormat('F');
            $revenueData[] = Transaction::whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('total_amount');
        }

        // 3. WIDGETS / ALERTS
        // Membership Akan Berakhir (<= 3 Hari)
        $expiringSoon = Member::where('status', 'aktif')
            ->whereHas('membershipTransactions', function($q) use ($today) {
                $q->whereBetween('active_until', [$today, $today->copy()->addDays(3)]);
            })->with(['membershipTransactions' => function($q) {
                $q->with('package')->orderBy('active_until', 'desc');
            }])->get();

        // Membership Kadaluarsa
        $expiredMembers = Member::where('status', 'aktif')
            ->whereHas('membershipTransactions', function($q) use ($today) {
                $q->where('active_until', '<', $today);
            })->with(['membershipTransactions' => function($q) {
                $q->with('package')->orderBy('active_until', 'desc');
            }])->get();

        // Membership Baru Bulan Ini
        $newMembersThisMonth = Member::whereBetween('created_at', [$startOfMonth, $endOfMonth])->get();

        // Top Products for F&B berdasarkan total kuantitas terjual
        $topProducts = Product::whereIn('type', ['minuman', 'makanan'])
            ->whereHas('fnbTransactionDetails', function($q) {
                $q->where('quantity', '>', 0);
            })
            ->withSum('fnbTransactionDetails as total_sold', 'quantity')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        // Peringatan Stok Hampir Habis (<= 10)
        $lowStockProducts = Product::where("stock", "<=", 10)->get();

        // Barang Mendekati Expired (Sudah Lewat atau Dalam 7 Hari Kedepan)
        $expiringProducts = Product::whereNotNull("expiry_date")
            ->where("expiry_date", "<=", Carbon::now()->addDays(7))
            ->orderBy("expiry_date", "asc")
            ->get();

        return view(
            "admin.dashboard",
            compact(
                "activeMembersCount",
                "totalUmum",
                "totalPelajarLansia",
                "monthlyVisits",
                "monthlyHarianTickets",
                "monthlyTotalRevenue",
                "lastMonthRevenue",
                "revenueVsLastMonthPct",
                "quotaMax",
                "quotaFilled",
                "quotaPercentage",
                "quotaAvailable",
                "countAktif",
                "countGrace",
                "countNonaktif",
                "dailySales",
                "yesterdaySales",
                "visitLabels",
                "visitData",
                "revenueLabels",
                "revenueData",
                "expiringSoon",
                "expiredMembers",
                "newMembersThisMonth",
                "topProducts",
                "lowStockProducts",
                "expiringProducts"
            ),
        );
    }
}
