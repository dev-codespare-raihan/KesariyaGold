<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Investment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\UserNetwork;
use App\Services\ReferralCommissionService;
use App\Services\SalaryAchievementService;

class AdminLegacyImport extends Controller
{
    public function AdminLagacyInvestment()
    {
        // Fetch all users, ordered alphabetically for the dropdown
        $users = User::select('id', 'name', 'referral_code', 'old_id')
            ->orderBy('name')
            ->get();

        return view('Admin.AdminDashboard.AdminLagacyInvestmentCreation', compact('users'));
    }

    public function AdminLagacyInvestmentStore(Request $request)
    {
        // 1. Strict Validation
        $validated = $request->validate([
            'referral_code' => 'required|exists:users,referral_code',
            'amount' => 'required|numeric|min:1|max:99999999',
            'investment_date' => 'required|date|before_or_equal:today',
        ]);

        // 2. Fetch the user FIRST
        $user = User::where('referral_code', $validated['referral_code'])->first();

        // 3. THE GATEKEEPER: Check for active or expired bookings
        $existingBooking = Booking::where('user_id', $user->id)
            ->whereIn('status', ['active', 'expired'])
            ->first();

        // 4. STOP EXECUTION if a booking exists
        if ($existingBooking) {
            return redirect()->back()
                ->withInput() // Keeps the data the admin already typed
                ->with('notify', [
                    'type' => 'error',
                    'message' => "This user already has an {$existingBooking->status} booking. You cannot create a Legacy Investment for them."
                ]);
        }

        try {
            DB::beginTransaction();

            // 3. Lock the user row to prevent double-click race conditions
            // We query by the ID we already fetched
            $user = User::where('id', $user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $startDate = Carbon::parse($validated['investment_date'])->startOfDay();
            $endDate = $startDate->copy()->addMonths(30)->endOfDay();

            // 4. Collision-Proof ID Generation
            do {
                $investId = 'INV-' . now()->format('Ymd') . '-' . random_int(10000, 99999);
            } while (Investment::where('invest_id', $investId)->exists());

            do {
                $tnxId = 'LEGACY-' . strtoupper(Str::random(10));
            } while (Investment::where('tnx_id', $tnxId)->exists());

            $status = now()->greaterThanOrEqualTo($endDate) ? 'completed' : 'active';

            // 5. Calculate Rates
            $amount = $validated['amount'];
            $monthlyRate = 3;
            if ($amount >= 100000 && $amount < 500000) {
                $monthlyRate = 4;
            } elseif ($amount >= 500000) {
                $monthlyRate = 5;
            }
            $dailyRate = $monthlyRate / 30;

            $investment = Investment::withoutEvents(function () use ($investId, $user, $amount, $monthlyRate, $dailyRate, $startDate, $endDate, $status, $tnxId) {
                return Investment::create([
                    'invest_id' => $investId,
                    'user_id' => $user->id,
                    'amount' => $amount,
                    'monthly_rate' => $monthlyRate,
                    'daily_rate' => $dailyRate,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'status' => $status,
                    'tnx_id' => $tnxId,
                    'receipt_image' => null,
                    'payment_screenshot' => null,
                    'created_at' => $startDate,
                    'updated_at' => now(),
                ]);
            });

            // 6. Distribution Logic
            if ($status === 'active') {
                $salaryService = app(SalaryAchievementService::class);
                $referralCommissionService = app(ReferralCommissionService::class);

                // Distribute direct referral commission
                $referralCommissionService->generateReferral($user, $investment);

                // Traverse the network to update ranks/salaries
                $uplines = UserNetwork::with('ancestor')
                    ->where('descendant_id', $user->id)
                    ->get();

                foreach ($uplines as $upline) {
                    if ($upline->ancestor && !$upline->ancestor->is_blocked) {
                        $salaryService->checkRankUpgrades($upline->ancestor);
                    }
                }
            }

            DB::commit();

            return redirect()->route('Admin.AdminLagacyInvestment')->with('notify', [
                'type' => 'success',
                'message' => 'Legacy Investment securely imported without triggering duplicate commissions!'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('Admin.AdminLagacyInvestment')->with('notify', [
                'type' => 'error',
                'message' => 'A system error occurred while importing. Check application logs for details.'
            ]);
        }
    }
}
