<?php

namespace App\Http\Controllers;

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
}
