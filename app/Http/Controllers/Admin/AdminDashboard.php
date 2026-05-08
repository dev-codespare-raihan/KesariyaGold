<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Investment;
use App\Models\Booking;
use App\Models\Withdrawal;
use App\Models\InvestmentEarning;
use App\Models\CommissionEarning;
use App\Models\SalarySettlement;

class AdminDashboard extends Controller
{
    public function AdminDashboard()
    {
        $today = Carbon::today();

        // ---------------------------------------------------------
        // 1. LIFETIME FINANCIAL METRICS (The Big Picture)
        // ---------------------------------------------------------
        $totalActiveInvestments = Investment::where('status', 'active')->sum('amount');
        $totalActiveBookings    = Booking::where('status', 'active')->sum('amount');
        $totalBusinessVolume    = $totalActiveInvestments + $totalActiveBookings;

        $totalStandardWithdrawals = Withdrawal::where('status', 'approved')->sum('net_payable');
        $totalSalaryWithdrawals   = SalarySettlement::where('status', 'approved')->sum('amount');
        $totalWithdrawnPaid       = $totalStandardWithdrawals + $totalSalaryWithdrawals;

        $totalAdminFeesCollected  = Withdrawal::where('status', 'approved')->sum('admin_fee');

        $pendingWithdrawalAmount  = Withdrawal::where('status', 'pending')->sum('gross_amount');
        $pendingWithdrawalCount   = Withdrawal::where('status', 'pending')->count();

        // ---------------------------------------------------------
        // 2. TODAY'S PULSE (Daily Operational Stats)
        // ---------------------------------------------------------
        $todayNewBusiness = Investment::whereDate('created_at', $today)->sum('amount') 
                          + Booking::whereDate('created_at', $today)->sum('amount');
                          
        $todayRoiGenerated = InvestmentEarning::whereDate('created_at', $today)->sum('amount');
        $todayCommissions  = CommissionEarning::whereDate('created_at', $today)->sum('amount');
        
        $todayWithdrawalsPaid = Withdrawal::where('status', 'approved')
                                          ->whereDate('updated_at', $today)
                                          ->sum('net_payable');

        // ---------------------------------------------------------
        // 3. USER & NETWORK DEMOGRAPHICS
        // ---------------------------------------------------------
        $totalUsers   = User::count();
        $activeUsers  = User::where('active', true)->count(); // Assumes 'active' boolean is managed
        $blockedUsers = User::where('is_blocked', true)->count();
        $newUsersToday= User::whereDate('created_at', $today)->count();

        // ---------------------------------------------------------
        // 4. CHART DATA: 7-DAY CASH FLOW TREND
        // ---------------------------------------------------------
        $chartDates = [];
        $chartBusiness = [];
        $chartPayouts = [];
        $chartWithdrawals = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartDates[] = $date->format('d M');

            // Daily Business (Investments + Bookings)
            $dailyBiz = Investment::whereDate('created_at', $date)->sum('amount') 
                      + Booking::whereDate('created_at', $date)->sum('amount');
            $chartBusiness[] = (float) $dailyBiz;

            // Daily Payouts (ROI + Commissions)
            $dailyPayout = InvestmentEarning::whereDate('created_at', $date)->sum('amount')
                         + CommissionEarning::whereDate('created_at', $date)->sum('amount');
            $chartPayouts[] = (float) $dailyPayout;

            // Daily Withdrawals Cleared
            $dailyWithdraw = Withdrawal::where('status', 'approved')
                                       ->whereDate('updated_at', $date)
                                       ->sum('net_payable');
            $chartWithdrawals[] = (float) $dailyWithdraw;
        }

        // Package all data perfectly for the view
        return view('Admin.AdminDashboard.AdminMainPage', compact(
            'totalBusinessVolume', 'totalWithdrawnPaid', 'totalAdminFeesCollected', 
            'pendingWithdrawalAmount', 'pendingWithdrawalCount',
            'todayNewBusiness', 'todayRoiGenerated', 'todayCommissions', 'todayWithdrawalsPaid',
            'totalUsers', 'activeUsers', 'blockedUsers', 'newUsersToday',
            'chartDates', 'chartBusiness', 'chartPayouts', 'chartWithdrawals'
        ));
    }
}