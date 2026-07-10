<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminShiftController extends Controller
{
    public function index(Request $request)
    {
        $cashiers = User::orderBy('name')->get();

        $query = Shift::with('cashier');

        if ($request->has('cashier_id') && $request->cashier_id != '') {
            $query->where('cashier_id', $request->cashier_id);
        }

        if ($request->has('date') && $request->date != '') {
            $query->whereDate('start_time', $request->date);
        }

        $shifts = $query->orderBy('start_time', 'desc')->paginate(15);

        return view('admin.shifts.index', compact('shifts', 'cashiers'));
    }

    public function show(Shift $shift)
    {
        $shift->load('cashier');

        // Tarik semua transaksi yang dibuat oleh kasir ini di jam shift berjalan
        $transactions = Transaction::where('cashier_id', $shift->cashier_id)
            ->where('created_at', '>=', $shift->start_time)
            ->when($shift->end_time, function ($query) use ($shift) {
                $query->where('created_at', '<=', $shift->end_time);
            })
            ->with(['member'])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalMembershipRevenue = $transactions->where('transaction_type', 'membership')->sum('total_amount');
        $totalFnBRevenue = $transactions->where('transaction_type', 'fnb')->sum('total_amount');

        return view('admin.shifts.show', compact('shift', 'transactions', 'totalMembershipRevenue', 'totalFnBRevenue'));
    }
}
