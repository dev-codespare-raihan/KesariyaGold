<?php

namespace App\Http\Controllers;

use App\Models\Investment;
use App\Models\InvestmentWallet;
use App\Models\Notice;
use App\Models\UserSalary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\CommissionWallet;
use App\Models\SalaryWallet;
use App\Models\UserNetwork;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function ManageDashboard()
    {
        $user = auth()->user();
        $user->load(['investments', 'bookings', 'account', 'salaries.salaryRank']);

        // 2. State & Warning Logic
        $hasActivePackage = $user->hasActivePackage();
        $hasActiveInvestment = $user->investments->where('status', 'active')->isNotEmpty();
        
        $activeBooking = null;
        $bookingDaysRemaining = null;
        
        // If they only have a booking (no full investment), calculate the countdown
        if (!$hasActiveInvestment && $user->bookings && $user->bookings->status === 'active') {
            $activeBooking = $user->bookings;
            // Assuming we added 'expires_at' to bookings table from our 90-day logic
            $bookingDaysRemaining = max(0, round(now()->diffInDays($activeBooking->expires_at, false)));
        }

        // Check if payout details are missing
        $missingAccount = !$user->account || (empty($user->account->account_number) && empty($user->account->crypto_wallet_address));

        // 3. Fetch Wallet Balances safely (create if they don't exist yet)
        $roiWallet = InvestmentWallet::firstOrCreate(['user_id' => $user->id], ['balance' => 0, 'locked_balance' => 0]);
        $commissionWallet = CommissionWallet::firstOrCreate(['user_id' => $user->id], ['balance' => 0, 'locked_balance' => 0]);
        $salaryWallet = SalaryWallet::firstOrCreate(['user_id' => $user->id], ['balance' => 0]);

        // 4. Calculate Growth & Achievements
        $totalDirects = $user->total_directs;

        // Calculating Total Investments
        $totalInvestments = Investment::where('user_id', $user->id)
        ->where('status', 'active')->sum('amount') ?? 0;
        
        // Calculate total downline business volume instantly using the network table
        $totalTeamBusiness = UserNetwork::where('ancestor_id', $user->id)
            ->join('investments', 'user_networks.descendant_id', '=', 'investments.user_id')
            ->where('investments.status', 'active')
            // ->where('investments.is_booking', false)
            ->sum('investments.amount');

        // Total Earned across all streams (assuming you track 'paid_amount' or similar, 
        // or we just sum total historical withdrawals. For this example, we'll use lifetime values)
        // $lifetimeWithdrawn = \App\Models\Withdrawal::where('user_id', $user->id)
        //     ->whereIn('status', ['pending', 'processed'])
        //     ->sum('amount');

        // 5. Fetch Latest Announcements (Placeholder logic, assuming you have an Announcement model)
        // $announcements = \App\Models\Announcement::latest()->take(3)->get();

        $lifetimeWithdrawn = $user->getTotalWithdrawnAmount() ?? 0;

        $announcements = collect([
            (object)['title' => 'Welcome to Kesariya Gold!', 'date' => now()->subDays(2)->format('d M Y'), 'type' => 'info'],
            (object)['title' => 'New Regional Salary Ranks Added', 'date' => now()->subDays(5)->format('d M Y'), 'type' => 'success'],
        ]);

        // Fetch all active notices that haven't expired
        $activeNotices = Notice::where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->latest()
            ->get();

        return view('Basic.Dashboard.Main', compact(
            'user', 
            'hasActivePackage', 
            'hasActiveInvestment', 
            'activeBooking', 
            'bookingDaysRemaining', 
            'missingAccount',
            'roiWallet',
            'commissionWallet',
            'salaryWallet',
            'totalDirects',
            'totalTeamBusiness',
            'totalInvestments',
            'lifetimeWithdrawn',
            'announcements',
            'activeNotices'
        ));
    }
}
