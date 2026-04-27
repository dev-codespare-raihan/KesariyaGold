<?php

namespace App\Http\Controllers;

use App\Models\ReferralCommission;
use Illuminate\Http\Request;

class LevelIncomeController extends Controller
{
    public function LevelIncome(Request $request){
        $userId = auth()->id();

        // 1. Build the Query with Eager Loading to prevent N+1 crashes
        $query = ReferralCommission::with(['fromUser' => function($q) {
            // Only pull the columns we actually need for the view
            $q->select('id', 'name', 'email', 'referral_code');
        }])
        ->where('user_id', $userId);

        // 2. Apply Search Filter (Search by Downline Name, Email, or ID)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('fromUser', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('id', $search);
            });
        }

        // 3. Apply Level Filter
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        // 4. Apply Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 5. Fetch Paginated Results
        $incomes = $query->orderByDesc('created_at')
                         ->paginate(20)
                         ->withQueryString();

        // 6. Calculate Quick KPIs for the Dashboard Cards
        $totalEarned = ReferralCommission::where('user_id', $userId)->sum('paid_amount');
        $activeDailyIncome = ReferralCommission::where('user_id', $userId)
                                               ->where('status', 'active')
                                               ->sum('daily_amount');

        return view('Basic.Dashboard.LevelIncome', compact('incomes', 'totalEarned', 'activeDailyIncome'));
    }
}
