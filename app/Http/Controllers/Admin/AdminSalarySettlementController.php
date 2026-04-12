<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SalarySettlement;
use App\Models\SalaryWallet;
use App\Models\User;
use App\Models\Investment;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AdminSalarySettlementController extends Controller
{
    public function AdminSalarySettlement()
    {
        $overview = [
            'total_pending' => SalarySettlement::where('status', 'pending')->sum('amount'),
            'pending_count' => SalarySettlement::where('status', 'pending')->count(),
            'ready_to_sweep' => SalaryWallet::where('balance', '>', 0)->sum('balance'),
            'today_date' => now()->format('d M, Y')
        ];

        $settlements = SalarySettlement::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('Admin.AdminDashboard.AdminSalarySettlement', compact('overview', 'settlements'));
    }

    public function sweepWallets()
    {
        $dayOfMonth = now()->day;
        if ($dayOfMonth < 1 || $dayOfMonth > 10) {
            return redirect()->route('Admin.AdminSalarySettlement')->with('notify',['type' => 'warning','message'=>'Salary sweeps are only allowed between the 1st and 10th of the month.']);
        }

        $processedUsers = 0;
        $totalSwept = 0;

        // Pre-filter: Only sweep wallets where the user is NOT blocked
        $query = SalaryWallet::where('balance', '>', 0)
            ->whereHas('user', function ($q) {
                $q->where('is_blocked', false);
            });

        $query->chunkById(100, function ($wallets) use (&$processedUsers, &$totalSwept) {
            foreach ($wallets as $wallet) {
                try {
                    DB::transaction(function () use ($wallet, &$processedUsers, &$totalSwept) {
                        $lockedWallet = SalaryWallet::where('id', $wallet->id)->lockForUpdate()->first();
                        
                        if ($lockedWallet->balance <= 0) return; 

                        // Strict Eligibility Check: Must have active investment OR booking
                        $hasActiveInvestment = Investment::where('user_id', $lockedWallet->user_id)->where('status', 'active')->exists();
                        $hasActiveBooking = Booking::where('user_id', $lockedWallet->user_id)->where('status', 'active')->exists();

                        if (!$hasActiveInvestment && !$hasActiveBooking) {
                            Log::info("Sweep Skipped: User {$lockedWallet->user_id} lacks active investment/booking.");
                            return; 
                        }

                        $sweepAmount = $lockedWallet->balance;
                        $lockedWallet->balance = 0;
                        $lockedWallet->save();

                        SalarySettlement::create([
                            'user_id' => $lockedWallet->user_id,
                            'reference_id' => 'SET-' . strtoupper(Str::random(10)),
                            'amount' => $sweepAmount,
                            'status' => 'pending'
                        ]);

                        $processedUsers++;
                        $totalSwept += $sweepAmount;
                    });
                } catch (\Exception $e) {
                    Log::error("Sweep failed for Wallet ID {$wallet->id}: " . $e->getMessage());
                }
            }
        });

        return redirect()->route('Admin.AdminSalarySettlement')->with('success', "Successfully swept ₹" . number_format($totalSwept, 2) . " from {$processedUsers} eligible wallets.");
    }

    // Handles Bulk Approve & Reject
    public function bulkAction(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:salary_settlements,id',
            'action_type' => 'required|in:approve,reject'
        ]);

        $ids = $request->ids;
        $action = $request->action_type;
        $processed = 0;

        if ($action === 'approve') {
            // Bulk approve is safe to do in a single query since no wallet math is involved
            $processed = SalarySettlement::whereIn('id', $ids)
                ->where('status', 'pending')
                ->update(['status' => 'approved']);
                
            return redirect()->route('Admin.AdminSalarySettlement')->with('success', "Successfully approved {$processed} settlements.");
        }

        if ($action === 'reject') {
            // Rejections must be processed individually in transactions to safely refund wallets
            foreach ($ids as $id) {
                try {
                    DB::transaction(function () use ($id, &$processed) {
                        $settlement = SalarySettlement::where('id', $id)
                            ->where('status', 'pending')
                            ->lockForUpdate()
                            ->first();

                        if (!$settlement) return;

                        $wallet = SalaryWallet::firstOrCreate(
                            ['user_id' => $settlement->user_id],
                            ['balance' => 0, 'total_earned' => 0]
                        );
                        
                        $lockedWallet = SalaryWallet::where('id', $wallet->id)->lockForUpdate()->first();
                        $lockedWallet->balance += $settlement->amount;
                        $lockedWallet->save();

                        $settlement->status = 'rejected';
                        $settlement->admin_note = 'Bulk rejected. Funds refunded.';
                        $settlement->save();
                        
                        $processed++;
                    });
                } catch (\Exception $e) {
                    Log::error("Bulk reject failed for Settlement {$id}: " . $e->getMessage());
                }
            }
            return redirect()->route('Admin.AdminSalarySettlement')->with('success', "Successfully rejected {$processed} settlements and refunded wallets.");
        }
    }

    public function AdminSalarySettlementHistory(Request $request){
        $query = SalarySettlement::with('user');

        // Filter by Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by Date Range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter by User Name, Email, or Reference ID
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('reference_id', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('referral_code', 'like', "%{$search}%");
                  });
            });
        }

        // Default sorting
        $query->orderBy('created_at', 'desc');

        // withQueryString() ensures pagination links remember the applied filters
        $settlements = $query->paginate(50)->withQueryString();

        return view('Admin.AdminDashboard.AdminSalarySettlementHistory', compact('settlements'));
    
    }
}