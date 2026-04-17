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
        // 1. Fetch User with all related wallets and relationships
        $user = User::with([
            'account', 'investment_wallet', 'commissionWallet', 'salaryWallet', 
            'referrer', 'bookings', 'investments', 'activeSalary.salaryRank'
        ])
        ->withSum(['investments as total_invested' => fn($q) => $q->where('status', 'active')], 'amount')
        ->withExists(['investments as has_active_investment' => fn($q) => $q->where('status', 'active')])
        ->withExists(['bookings as has_booking' => fn($q) => $q->where('status', 'active')]) // Assuming 'active' booking
        ->findOrFail($id);

        // 2. Determine Exact Account Status based on your FinTech logic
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

        // 3. Team Business Volume (Subquery via UserNetwork)
        $totalTeamBV = DB::table('investments')
            ->where('status', 'active')
            ->whereIn('user_id', function ($query) use ($user) {
                $query->select('descendant_id')
                      ->from('user_networks')
                      ->where('ancestor_id', $user->id)
                      ->where('level', '>', 0);
            })->sum('amount');

        // 4. Calculate Earnings from All Sources
        $totalRoiEarned = $user->investmentEarnings()->sum('amount');
        $totalCommissionEarned = $user->commissionEarnings()->sum('amount');
        
        // Fetch Level-wise Income from ReferralCommissions
        $levelIncome = ReferralCommission::select('level', DB::raw('SUM(total_amount) as total_earned'))
            ->where('user_id', $user->id)
            ->groupBy('level')
            ->orderBy('level', 'asc')
            ->get();

        return view('Admin.AdminDashboard.AdminSingleUserOverview', compact(
            'user', 'accountStatus', 'statusColor', 'totalTeamBV', 
            'totalRoiEarned', 'totalCommissionEarned', 'levelIncome'
        ));
    }

    /**
     * Toggle User Access (Block / Unblock)
     */
    public function toggleUserBlockStatus(Request $request, $id)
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
    public function showNetworkTree($id)
    {
        $user = User::findOrFail($id);
        
        // Fetch direct referrals (Level 1) eager-loaded with their active status metrics
        $directs = User::where('referred_by', $user->id)
            ->withExists(['investments as has_active_investment' => fn($q) => $q->where('status', 'active')])
            ->withSum(['investments as total_invested' => fn($q) => $q->where('status', 'active')], 'amount')
            ->get();

        // Calculate total network size
        $totalNetworkSize = UserNetwork::where('ancestor_id', $user->id)->count();

        return view('Admin.Users.NetworkTree', compact('user', 'directs', 'totalNetworkSize'));
    }
}