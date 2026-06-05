<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Investment;
use App\Models\Booking;
use App\Models\InvestmentEarning;
use App\Models\CommissionEarning;
use App\Models\ReferralCommission;
use App\Models\SalaryRank;
use App\Models\SalaryTransaction;
use App\Models\UserSalary;

class LeaderReportController extends Controller
{
    /**
     * Display the search page to select a leader.
     */
    public function index()
    {
        // Fetch top leaders to quickly populate a dropdown
        $topLeaders = User::where('active', true)
            ->where('total_directs', '>', 0)
            ->orderByDesc('total_directs')
            ->take(50)
            ->get(['id', 'name', 'referral_code', 'total_directs']);

        return view('Admin.AdminDashboard.AdminLeaderIndex', compact('topLeaders'));
    }

    /**
     * Generate the comprehensive A-Z report for a specific leader.
     */
    public function show(Request $request, $id)
    {
        // 1. Fetch Leader & Validate Date Range
        $leader = User::with([
            'account', 
            'investment_wallet', 
            'commissionWallet', 
            'salaryWallet'
        ])->findOrFail($id);

        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
        $endDate   = $request->input('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : null;

        // ---------------------------------------------------------
        // 2. Personal Earnings (Filtered by Date + Lifetime Salary)
        // ---------------------------------------------------------
        $roiQuery = InvestmentEarning::where('user_id', $leader->id);
        $commQuery = CommissionEarning::where('user_id', $leader->id);
        
        // Date filtered queries
        if ($startDate && $endDate) {
            $roiQuery->whereBetween('created_at', [$startDate, $endDate]);
            $commQuery->whereBetween('created_at', [$startDate, $endDate]);
        }

        $totalRoiEarned  = $roiQuery->sum('amount');
        $totalCommEarned = $commQuery->sum('amount');
        
        // Lifetime Salary Received (From the starting till now)
        $totalSalaryEarned = SalaryTransaction::where('user_id', $leader->id)->sum('amount');

        // Grand Total
        $totalEarnings = $totalRoiEarned + $totalCommEarned + $totalSalaryEarned;

        // ---------------------------------------------------------
        // 3. Career Achievements & Salary History (NEW)
        // ---------------------------------------------------------
        
        // A. Fetch the entire platform roadmap of ranks
        $allRanks = SalaryRank::orderBy('target_volume', 'asc')->get();
        
        // B. Fetch what the leader has actually achieved
        $achievedSalaries = UserSalary::where('user_id', $leader->id)->get();
        $achievedRankIds = $achievedSalaries->pluck('salary_rank_id')->toArray();
        $activeSalary = $achievedSalaries->where('status', 'active')->first();
        
        // C. Fetch the complete history of salary credits
        $salaryTransactions = SalaryTransaction::with('userSalary.salaryRank')
            ->where('user_id', $leader->id)
            ->orderByDesc('created_at')
            ->get();

        // ---------------------------------------------------------
        // 4. Level-Wise Detailed Business (SQL UNION & JOIN)
        // ---------------------------------------------------------
        $investmentsSub = DB::table('investments')
            ->select('user_id', 'amount', 'created_at')
            ->where('status', 'active');
            
        $bookingsSub = DB::table('bookings')
            ->select('user_id', 'amount', 'created_at')
            ->where('status', 'active');

        if ($startDate && $endDate) {
            $investmentsSub->whereBetween('created_at', [$startDate, $endDate]);
            $bookingsSub->whereBetween('created_at', [$startDate, $endDate]);
        }

        $businessUnion = $investmentsSub->unionAll($bookingsSub);

        $levelDetails = DB::table('user_networks')
            ->joinSub($businessUnion, 'biz', function ($join) {
                $join->on('user_networks.descendant_id', '=', 'biz.user_id');
            })
            ->join('users', 'user_networks.descendant_id', '=', 'users.id')
            ->where('user_networks.ancestor_id', $leader->id)
            ->where('user_networks.level', '>', 0) 
            ->select(
                'user_networks.level',
                'users.id as user_id',
                'users.name',
                'users.referral_code',
                DB::raw('SUM(biz.amount) as total_volume')
            )
            ->groupBy('user_networks.level', 'users.id', 'users.name', 'users.referral_code')
            ->orderBy('user_networks.level', 'asc')
            ->orderByDesc('total_volume')
            ->get();

        $levelWiseData = $levelDetails->groupBy('level');
        $totalTeamBusiness = $levelDetails->sum('total_volume');

        // ---------------------------------------------------------
        // 5. Direct Referrals Analysis (The Frontline)
        // ---------------------------------------------------------
        $directsQuery = User::where('referred_by', $leader->id)
            ->withSum(['investments as personal_business' => function ($q) use ($startDate, $endDate) {
                $q->where('status', 'active');
                if ($startDate && $endDate) $q->whereBetween('created_at', [$startDate, $endDate]);
            }], 'amount')
            ->withSum(['bookings as personal_booking' => function ($q) use ($startDate, $endDate) {
                $q->where('status', 'active');
                if ($startDate && $endDate) $q->whereBetween('created_at', [$startDate, $endDate]);
            }], 'amount');

        $directs = $directsQuery->get();
        $directIds = $directs->pluck('id')->toArray();

        $directsTeamBusiness = [];
        
        if (!empty($directIds)) {
            $directsTeamInvQuery = DB::table('user_networks')
                ->join('investments', 'user_networks.descendant_id', '=', 'investments.user_id')
                ->whereIn('user_networks.ancestor_id', $directIds)
                ->where('user_networks.level', '>', 0)
                ->where('investments.status', 'active');

            if ($startDate && $endDate) {
                $directsTeamInvQuery->whereBetween('investments.created_at', [$startDate, $endDate]);
            }

            $directsTeamBusiness = $directsTeamInvQuery
                ->select('user_networks.ancestor_id', DB::raw('SUM(investments.amount) as team_total'))
                ->groupBy('user_networks.ancestor_id')
                ->pluck('team_total', 'ancestor_id')
                ->toArray();
        }

        // ---------------------------------------------------------
        // 6. Master Daily Commission Analytics (STRICTLY ACTIVE ONLY)
        // ---------------------------------------------------------
        
        // A. Fetch ONLY Active Commissions linked to ONLY Active Investments
        $commissionsQuery = ReferralCommission::with([
            'fromUser:id,name,referral_code', 
            'investment:id,invest_id,amount,status'
        ])
        ->where('user_id', $leader->id)
        ->where('status', 'active') // STRICT: Only Active Commissions
        ->whereHas('investment', function($q) {
            $q->where('status', 'active'); // STRICT: Only Active Underlying Investments
        });

        if ($startDate && $endDate) {
            $commissionsQuery->where(function ($query) use ($startDate, $endDate) {
                $query->whereRaw("COALESCE(start_date, created_at) <= ?", [$endDate])
                      ->where(function($q2) use ($startDate) {
                          $q2->whereNull('end_date')
                             ->orWhere('end_date', '>=', $startDate);
                      });
            });
        }

        $allCommissions = $commissionsQuery->orderByDesc('created_at')->get();
        $groupedCommissions = $allCommissions->groupBy('level');

        $maxLevels = 24; 
        $dailyCommissionAnalytics = [];
        $grandTotalEarnedInPeriod = 0; 
        $grandTotalDailyRate = 0; 
        $grandTotalCommVolume = 0; 

        // CRITICAL MLM FIX: THE REALITY CAP (Never calculate past yesterday)
        $maxPayoutDate = Carbon::yesterday()->endOfDay(); 

        for ($i = 1; $i <= $maxLevels; $i++) {
            $levelComms = $groupedCommissions->get($i, collect([]));
            
            $levelEarnedInPeriod = 0;
            $levelDailyRate = 0;
            $levelTotalVolume = 0;

            foreach($levelComms as $c) {
                // 1. Contract Lifespan Dates
                $cStart = $c->start_date ? Carbon::parse($c->start_date)->startOfDay() : $c->created_at->startOfDay();
                $cEnd = $c->end_date ? Carbon::parse($c->end_date)->endOfDay() : $maxPayoutDate;

                // 2. Bound the calculation by the User's Date Filter
                $overlapStart = $startDate ? max($cStart, $startDate->copy()->startOfDay()) : $cStart;
                $overlapEndBound = $endDate ? min($cEnd, $endDate->copy()->endOfDay()) : $cEnd;
                
                // 3. APPLY THE REALITY CAP
                $overlapEnd = min($overlapEndBound, $maxPayoutDate);

                // 4. Calculate exact PAID days
                $daysInPeriod = 0;
                if ($overlapStart->lte($overlapEnd)) {
                    $daysInPeriod = $overlapStart->diffInDays($overlapEnd) + 1; // Inclusive of bounds
                }

                // 5. Calculate Exact Money Earned & Accumulate Totals
                $earnedInPeriod = $daysInPeriod * (float)$c->daily_amount;
                
                // Save values to the object for the view
                $c->earned_in_period = $earnedInPeriod;
                $c->days_in_period = $daysInPeriod;

                $levelEarnedInPeriod += $earnedInPeriod;
                $levelTotalVolume += $c->investment ? (float)$c->investment->amount : 0;
                
                // Since the DB query guarantees these are active, we just add the daily rate
                $levelDailyRate += (float)$c->daily_amount;
            }

            $grandTotalEarnedInPeriod += $levelEarnedInPeriod;
            $grandTotalDailyRate += $levelDailyRate;
            $grandTotalCommVolume += $levelTotalVolume;

            $levelPercentage = $levelComms->first()->percentage ?? 0;

            $dailyCommissionAnalytics[$i] = [
                'level'               => $i,
                'daily_rate'          => $levelDailyRate, 
                'earned_in_period'    => $levelEarnedInPeriod,
                'total_volume'        => $levelTotalVolume,
                'transaction_count'   => $levelComms->count(),
                'percentage'          => $levelPercentage,
                'details'             => $levelComms
            ];
        }

        // ---------------------------------------------------------
        // 6. Return to View
        // ---------------------------------------------------------
        return view('Admin.AdminDashboard.AdminLeaderShow', compact(
            'leader', 'startDate', 'endDate', 
            'totalRoiEarned', 'totalCommEarned', 'totalSalaryEarned', 'totalEarnings',
            'allRanks', 'achievedRankIds', 'activeSalary', 'salaryTransactions',
            'levelWiseData', 'totalTeamBusiness',
            'directs', 'directsTeamBusiness',
            'dailyCommissionAnalytics', 'grandTotalEarnedInPeriod', 'grandTotalDailyRate', 'grandTotalCommVolume'
        ));
    }
}