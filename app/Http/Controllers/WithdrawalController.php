<?php

namespace App\Http\Controllers;

use App\Models\SalarySettlement;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WithdrawalController extends Controller
{
    public function ManageWithdrawal(Request $request){
        // 1. Base Query: STRICTLY scoped to the logged-in user
        $query = Withdrawal::where('user_id', Auth::id());

        // 2. Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 3. Date Filters
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // 4. Paginate and append URL queries
        $withdrawals = $query->latest('updated_at')->paginate(15)->appends($request->all());

        return view('Basic.Dashboard.ManageWithdrawal', compact('withdrawals'));
    }

    public function salarySettlementsHistory(Request $request)
    {
        // 1. Base Query: Only fetch the logged-in user's settlements
        $query = SalarySettlement::where('user_id', Auth::id());

        // 2. Apply Status Filter
        if ($request->filled('status') && in_array($request->status, ['pending', 'approved', 'rejected'])) {
            $query->where('status', $request->status);
        }

        // 3. Apply Date Range Filters
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // 4. Paginate and remember filter queries for page 2, 3, etc.
        $settlements = $query->latest()
                             ->paginate(15)
                             ->withQueryString();

        return view('Basic.Dashboard.SalarySettlementHistory', compact('settlements'));
    }
}
