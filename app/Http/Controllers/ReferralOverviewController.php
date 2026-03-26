<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReferralCommission;
use App\Models\UserNetwork;
use App\Models\CommissionEarning;

class ReferralOverviewController extends Controller
{
    public function ReferralOverview(){
        $user = auth()->user();

        // 1. KPI Cards (Top Row)
        $totalCommission = ReferralCommission::where('user_id', $user->id)->sum('paid_amount');
        $totalNetwork = UserNetwork::where('ancestor_id', $user->id)->count();
        $directs = UserNetwork::where('ancestor_id', $user->id)->where('level', 1)->count();
        
        // Count how many descendants have an 'active' investment
        $activeInvestors = UserNetwork::where('ancestor_id', $user->id)
            ->whereHas('descendant.investments', function ($query) {
                $query->where('status', 'active');
            })->count();

        // 2. Chart Data (Last 7 Days)
        $last7Days = collect(range(6, 0))->map(function ($daysAgo) use ($user) {
            $date = today()->subDays($daysAgo);
            
            // Sum only referral earnings for this specific day
            $amount = CommissionEarning::where('user_id', $user->id)
                ->where('type', 'credit')
                ->where('source', 'referral')
                ->whereDate('created_at', $date)
                ->sum('amount');
                
            return [
                'day' => $date->format('D'), // e.g., 'Mon', 'Tue'
                'amount' => round($amount, 2)
            ];
        });

        $chartLabels = $last7Days->pluck('day')->toJson();
        $chartSeries = $last7Days->pluck('amount')->toJson();

        // 3. Income by Level Breakdown
        $incomeByLevel = ReferralCommission::where('user_id', $user->id)
            ->selectRaw('level, SUM(paid_amount) as total_earned')
            ->groupBy('level')
            ->orderBy('level')
            ->get()
            // Map our percentage logic to the UI
            ->map(function ($level) {
                $percentages = [1 => 1.5, 2 => 1.0, 3 => 0.75, 4 => 0.50];
                $level->percentage = $percentages[$level->level] ?? 0.05;
                return $level;
            });

        // 4. Recent Signups (Optimized to prevent N+1 Queries)
        $recentSignups = UserNetwork::with(['descendant' => function ($query) {
                // Eager load a boolean flag to check if they are an active investor
                $query->withExists(['investments as is_active_investor' => function ($subQuery) {
                    $subQuery->where('status', 'active');
                }]);
            }])
            ->where('ancestor_id', $user->id)
            ->latest('id') // Get newest network joins
            ->take(5)
            ->get();

        // Get the total commission earned from these 5 specific users in one query
        $descendantIds = $recentSignups->pluck('descendant_id');
        $earnedFromRecent = ReferralCommission::where('user_id', $user->id)
            ->whereIn('from_user_id', $descendantIds)
            ->selectRaw('from_user_id, SUM(paid_amount) as total')
            ->groupBy('from_user_id')
            ->pluck('total', 'from_user_id');

        return view('Basic.Dashboard.ReferralOverview', compact(
            'totalCommission', 'totalNetwork', 'directs', 'activeInvestors',
            'chartLabels', 'chartSeries', 'incomeByLevel', 
            'recentSignups', 'earnedFromRecent'
        ));
    }
}
