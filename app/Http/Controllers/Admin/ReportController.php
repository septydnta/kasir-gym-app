<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function transactions(Request $request)
    {
        $query = Transaction::with([
            "cashier",
            "member",
            "membershipTransaction.package",
        ]);

        // 1. Filter Waktu (Harian vs Bulanan)
        $filterMode = $request->get('filter_mode', 'harian');
        if ($filterMode === 'bulanan') {
            $month = $request->get('month', Carbon::now()->format('Y-m'));
            if ($month) {
                $carbonMonth = Carbon::parse($month);
                $query->whereYear('created_at', $carbonMonth->year)
                      ->whereMonth('created_at', $carbonMonth->month);
            }
        } else {
            // Default Harian (Tanggal Mulai s/d Tanggal Akhir)
            $startDate = $request->get('start_date', Carbon::today()->format('Y-m-d'));
            $endDate = $request->get('end_date', Carbon::today()->format('Y-m-d'));
            if ($startDate && $endDate) {
                $query->whereDate('created_at', '>=', $startDate)
                      ->whereDate('created_at', '<=', $endDate);
            }
        }

        // 2. Filter Tipe & Kategori Paket Transaksi
        $type = $request->get('type');
        if ($type === 'fnb') {
            $query->where('transaction_type', 'fnb');
        } elseif ($type === 'membership') {
            $query->where('transaction_type', 'membership');
        } elseif ($type === 'membership_pelajar_lansia') {
            $query->where('transaction_type', 'membership')
                  ->whereHas('membershipTransaction.package', function ($q) {
                      $q->where('name', 'like', '%PELAJAR%')
                        ->orWhere('name', 'like', '%LANSIA%');
                  });
        } elseif ($type === 'membership_umum') {
            $query->where('transaction_type', 'membership')
                  ->whereHas('membershipTransaction.package', function ($q) {
                      $q->where('name', 'like', '%UMUM%');
                  });
        } elseif ($type === 'membership_harian') {
            $query->where('transaction_type', 'membership')
                  ->whereHas('membershipTransaction.package', function ($q) {
                      $q->where('name', 'like', '%HARIAN%');
                  });
        }

        $transactions = $query->orderBy('created_at', 'desc')->get();

        if ($request->get('export') === 'pdf') {
            $pdf = Pdf::loadView("admin.reports.transactions_pdf", compact("transactions", "filterMode"));
            $pdf->setPaper("A4", "landscape");
            return $pdf->stream("Laporan_Transaksi_Global.pdf");
        }

        return view("admin.reports.transactions", compact("transactions"));
    }

    public function products(Request $request)
    {
        $query = Transaction::with(["cashier", "member"])
            ->where("transaction_type", "fnb");

        // Filter Waktu (Harian vs Bulanan)
        $filterMode = $request->get('filter_mode', 'harian');
        if ($filterMode === 'bulanan') {
            $month = $request->get('month', Carbon::now()->format('Y-m'));
            if ($month) {
                $carbonMonth = Carbon::parse($month);
                $query->whereYear('created_at', $carbonMonth->year)
                      ->whereMonth('created_at', $carbonMonth->month);
            }
        } else {
            // Default Harian
            $startDate = $request->get('start_date', Carbon::today()->format('Y-m-d'));
            $endDate = $request->get('end_date', Carbon::today()->format('Y-m-d'));
            if ($startDate && $endDate) {
                $query->whereDate('created_at', '>=', $startDate)
                      ->whereDate('created_at', '<=', $endDate);
            }
        }

        $transactions = $query->orderBy("created_at", "desc")->get();

        // Mengambil detail item barang apa saja yang dibeli menggunakan Query Builder
        $fnbDetails = DB::table("fnb_transaction_details")
            ->join(
                "products",
                "fnb_transaction_details.product_id",
                "=",
                "products.id",
            )
            ->select(
                "fnb_transaction_details.*",
                "products.name as product_name",
            )
            ->get()
            ->groupBy("transaction_id");

        if ($request->get('export') === 'pdf') {
            $pdf = Pdf::loadView("admin.reports.products_pdf", compact("transactions", "fnbDetails", "filterMode"));
            $pdf->setPaper("A4", "landscape");
            return $pdf->stream("Laporan_Penjualan_FnB.pdf");
        }

        return view(
            "admin.reports.products",
            compact("transactions", "fnbDetails"),
        );
    }
}
