<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ReferralCommission;
use App\Models\UserNetwork;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminUserController extends Controller
{
    public function AdminGetAllUSers(Request $request)
    {
        // 1. Base Query with ultra-fast subqueries for status and metrics
        $query = User::query()
            ->withSum(['investments as total_invested' => fn($q) => $q->where('status', 'active')], 'amount')
            ->withExists(['investments as has_active_investment' => fn($q) => $q->where('status', 'active')])
            ->withExists(['bookings as has_booking' => fn($q) => $q->where('status', 'active')]); // If bookings have active status

        // 2. Apply Search Filter (Name, Email, or Referral Code)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('referral_code', 'like', "%{$search}%");
            });
        }

        // 3. Apply Status Filter
        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === 'blocked') {
                $query->where('is_blocked', true);
            } elseif ($status === 'active') {
                $query->where('is_blocked', false)
                      ->whereHas('investments', fn($q) => $q->where('status', 'active'));
            } elseif ($status === 'booking') {
                $query->where('is_blocked', false)
                      ->whereHas('bookings')
                      ->whereDoesntHave('investments', fn($q) => $q->where('status', 'active'));
            } elseif ($status === 'inactive') {
                $query->where('is_blocked', false)
                      ->whereDoesntHave('investments', fn($q) => $q->where('status', 'active'))
                      ->whereDoesntHave('bookings');
            }
        }

        // 4. Apply Sorting
        $sort = $request->input('sort', 'latest'); // Default to latest
        if ($sort === 'oldest') {
            $query->oldest();
        } elseif ($sort === 'highest_investment') {
            $query->orderByDesc('total_invested');
        } else {
            $query->latest();
        }

        // 5. Execute with Pagination and preserve query strings in URLs
        $users = $query->paginate(20)->withQueryString();

        return view('Admin.AdminDashboard.AdminGetAllUSers', compact('users'));
    }
    /**
     * The Master User Detail Command Center
     */
    public function AdminSingleUserOverview($id)
    {
        // 1. Fetch User
        $user = User::with([
            'account', 'investment_wallet', 'commissionWallet', 'salaryWallet', 
            'referrer', 'bookings', 'investments', 'activeSalary.salaryRank'
        ])
        ->withSum(['investments as total_invested' => fn($q) => $q->where('status', 'active')], 'amount')
        ->withExists(['investments as has_active_investment' => fn($q) => $q->where('status', 'active')])
        ->withExists(['bookings as has_booking' => fn($q) => $q->where('status', 'active')])
        ->findOrFail($id);

        // 2. Exact Account Status
        $accountStatus = 'Inactive';
        $statusColor = 'gray-500';
        if ($user->is_blocked) {
            $accountStatus = 'Blocked';
            $statusColor = 'danger';
        } elseif ($user->has_active_investment) {
            $accountStatus = 'Active Investment';
            $statusColor = 'success';
        } elseif ($user->has_booking) {
            $accountStatus = 'Booking Only';
            $statusColor = 'warning';
        }

        // 3. Team Business Volume
        $totalTeamBV = DB::table('investments')
            ->where('status', 'active')
            ->whereIn('user_id', function ($query) use ($user) {
                $query->select('descendant_id')->from('user_networks')
                      ->where('ancestor_id', $user->id)->where('level', '>', 0);
            })->sum('amount');

        $totalRoiEarned = $user->investmentEarnings()->sum('amount');
        $totalCommissionEarned = $user->commissionEarnings()->sum('amount');
        
        // 4. Matrix Level Breakdown (Total Target Amount vs Daily Drip Amount)
        $levelIncome = ReferralCommission::select(
                'level', 
                DB::raw('SUM(total_amount) as total_level_amount'),
                DB::raw('SUM(daily_amount) as daily_payout')
            )
            ->where('user_id', $user->id)
            ->groupBy('level')
            ->orderBy('level', 'asc')
            ->get();

        // ==========================================
        // 5. 60:40 Salary Achievement Logic
        // ==========================================
        $directLegs = UserNetwork::where('ancestor_id', $user->id)->where('level', 1)->pluck('descendant_id')->toArray();
        $legVolumes = [];

        foreach ($directLegs as $legUserId) {
            $teamIds = UserNetwork::where('ancestor_id', $legUserId)->pluck('descendant_id')->push($legUserId)->toArray();
            $legVolumes[] = DB::table('investments')->whereIn('user_id', $teamIds)->where('status', 'active')->sum('amount');
        }

        rsort($legVolumes);
        $powerLegVolume = $legVolumes[0] ?? 0;
        $weakerLegsVolume = array_sum(array_slice($legVolumes, 1));

        // Determine Next Target Rank
        $currentRank = $user->activeSalary?->salaryRank;
        if ($currentRank) {
            $nextRank = \App\Models\SalaryRank::where('target_volume', '>', $currentRank->target_volume)->orderBy('target_volume')->first();
        } else {
            $nextRank = \App\Models\SalaryRank::orderBy('target_volume')->first();
        }

        $targetVolume = $nextRank ? $nextRank->target_volume : 0;
        $maxPowerAllowed = $targetVolume * 0.60;
        $maxWeakerRequired = $targetVolume * 0.40;

        $validPowerLeg = min($powerLegVolume, $maxPowerAllowed);
        $totalValid = min($validPowerLeg + $weakerLegsVolume, $targetVolume);
        
        $progressPercentage = $targetVolume > 0 ? ($totalValid / $targetVolume) * 100 : 0;
        $progressPercentage = min($progressPercentage, 100);

        return view('Admin.AdminDashboard.AdminSingleUserOverview', compact(
            'user', 'accountStatus', 'statusColor', 'totalTeamBV', 
            'totalRoiEarned', 'totalCommissionEarned', 'levelIncome',
            'powerLegVolume', 'weakerLegsVolume', 'validPowerLeg',
            'nextRank', 'targetVolume', 'maxPowerAllowed', 'maxWeakerRequired', 'progressPercentage'
        ));
    }

    /**
     * Admin Force Password Change
     */
    public function AdminUpdateUserPassword(Request $request, $id)
    {
        $request->validate([
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = User::findOrFail($id);
        $user->password = \Illuminate\Support\Facades\Hash::make($request->new_password);
        $user->save();

        return back()->with('notify', ['type' => 'success', 'message' => "Password for {$user->name} has been securely changed."]);
    }

    /**
     * Toggle User Access (Block / Unblock)
     */
    public function AdminToggleUserBlockStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->is_blocked = !$user->is_blocked;
        $user->save();

        $action = $user->is_blocked ? 'blocked' : 'unblocked';
        return back()->with('notify', ['type' => 'success', 'message' => "User account successfully {$action}."]);
    }

    /**
     * Visual Network Tree View
     */
    public function AdminShowNetworkTree($id)
    {
        $user = User::findOrFail($id);
        
        // Fetch direct referrals (Level 1) eager-loaded with their active status metrics
        $directs = User::where('referred_by', $user->id)
            ->withExists(['investments as has_active_investment' => fn($q) => $q->where('status', 'active')])
            ->withSum(['investments as total_invested' => fn($q) => $q->where('status', 'active')], 'amount')
            ->get();

        // Calculate total network size
        $totalNetworkSize = UserNetwork::where('ancestor_id', $user->id)->count();

        return view('Admin.AdminDashboard.AdminShowNetworkTree', compact('user', 'directs', 'totalNetworkSize'));
    }

    /* =========================================== */
    public function showNetworkTreeView($id)
    {
        $user = User::findOrFail($id);
        return view('Admin.AdminDashboard.NetworkTree', compact('user'));
    }

    /**
     * API: Get the Root Node Data for the specific user
     */
    public function getTreeRootData($id)
    {
        // Leverage the helper method for the root node
        $node = $this->formatNodeData(User::where('id', $id));
        return response()->json($node[0] ?? []);
    }

    /**
     * API: Lazy Load Children Data (Highly Optimized against N+1 queries)
     */
    public function getTreeChildrenData($id)
    {
        // Pass the base query for all direct referrals
        $query = User::where('referred_by', $id);
        $childrenNodes = $this->formatNodeData($query);

        return response()->json($childrenNodes);
    }

    /**
     * Core Engine: Processes a User Query Builder and attaches all FinTech aggregates efficiently
     */
    /**
     * Core Engine: Processes a User Query Builder and attaches all FinTech aggregates efficiently
     */
    private function formatNodeData($query)
    {
        $users = $query->with(['activeSalary.salaryRank'])
            ->withCount('referrals as total_directs')
            ->withExists(['investments as has_active_investment' => fn($q) => $q->where('status', 'active')])
            ->withExists(['bookings as has_active_booking' => fn($q) => $q->where('status', 'active')])
            ->withSum(['investments as total_invested' => fn($q) => $q->where('status', 'active')], 'amount')
            ->withSum('investmentEarnings as roi_earned', 'amount')
            ->withSum('commissionEarnings as commission_earned', 'amount')
            ->get();

        $formattedNodes = [];

        foreach ($users as $user) {
            $totalTeamBV = DB::table('investments')
                ->where('status', 'active')
                ->whereIn('user_id', function ($q) use ($user) {
                    $q->select('descendant_id')
                      ->from('user_networks')
                      ->where('ancestor_id', $user->id)
                      ->where('level', '>', 0);
                })->sum('amount');

            $totalIncome = ($user->roi_earned ?? 0) + ($user->commission_earned ?? 0);
            
            // 1. Unified Status Engine
            $status = 'inactive'; // Default
            if ($user->is_blocked) {
                $status = 'blocked';
            } elseif ($user->has_active_investment) {
                $status = 'active';
            } elseif ($user->has_active_booking) {
                $status = 'booking';
            }

            $rankName = $user->activeSalary?->salaryRank?->name ?? 'Unranked';

            $formattedNodes[] = [
                'id' => $user->id,
                'name' => $user->name,
                'code' => $user->referral_code,
                'status' => $status, // 'active', 'booking', 'inactive', 'blocked'
                'invest_amount' => $user->total_invested ?? 0,
                'team_bv' => $totalTeamBV ?? 0,
                'income' => $totalIncome,
                'directs' => $user->total_directs,
                'rank' => $rankName,
                'join_date' => $user->created_at->format('M Y'),
                'has_children' => $user->total_directs > 0,
            ];
        }

        return $formattedNodes;
    }
}