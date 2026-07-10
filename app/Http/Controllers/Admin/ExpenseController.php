<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    // Menampilkan Halaman Catat Pengeluaran
    public function index(Request $request)
    {
        // Menampilkan data beserta nama user pencatatnya
        $expenses = Expense::with('user')->orderBy('expense_date', 'desc')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.expenses.index', compact('expenses'));
    }

    // Menyimpan Pengeluaran Baru
    public function store(Request $request)
    {
        $request->validate([
            'expense_date' => 'required|date',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'notes' => 'nullable|string'
        ]);

        $data = $request->all();
        // Otomatis masukkan ID User yang sedang login
        $data['user_id'] = Auth::id();

        Expense::create($data);

        return back()->with('success', 'Data pengeluaran berhasil dicatat!');
    }

    // Menghapus Pengeluaran
    public function destroy($id)
    {
        Expense::findOrFail($id)->delete();
        return back()->with('success', 'Data pengeluaran berhasil dihapus.');
    }

    // ==========================================
    // HALAMAN LAPORAN LABA RUGI (FINANSIAL)
    // ==========================================
    public function financialReport(Request $request)
    {
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);

        // 1. Total Pemasukan Membership (Bulanan + Harian)
        $incomeMembership = Transaction::where('transaction_type', 'membership')
                             ->whereMonth('created_at', $month)
                             ->whereYear('created_at', $year)
                             ->sum('total_amount');

        // Total Pemasukan F&B
        $incomeFnb = Transaction::where('transaction_type', 'fnb')
                             ->whereMonth('created_at', $month)
                             ->whereYear('created_at', $year)
                             ->sum('total_amount');

        $income = $incomeMembership + $incomeFnb;

        // 2. Total Pengeluaran
        $expense = Expense::whereMonth('expense_date', $month)
                          ->whereYear('expense_date', $year)
                          ->sum('amount');

        // 3. Laba Bersih
        $netProfit = $income - $expense;

        // 4. Breakdown berdasarkan 'title' (kategori/judul pengeluaran)
        $expenseByCategory = Expense::selectRaw('title, SUM(amount) as total')
                                    ->whereMonth('expense_date', $month)
                                    ->whereYear('expense_date', $year)
                                    ->groupBy('title')
                                    ->get();

        return view('admin.reports.finance', compact('month', 'year', 'income', 'incomeMembership', 'incomeFnb', 'expense', 'netProfit', 'expenseByCategory'));
    }
}
