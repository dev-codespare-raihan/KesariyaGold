<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use App\Models\UserSalary;
use App\Models\User;
use App\Models\SalaryWallet;
use App\Models\SalaryTransaction;
use App\Models\Investment;
use App\Models\Booking;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;


#[Signature('app:SalarySettlements')]
#[Description('Settle Salaries')]
class SalarySettlements extends Command
{
    public function handle()
    {
        $this->info('Initializing Enterprise Salary Settlement Engine...');

        // 1. Memory-Safe Processing: We use chunkById to process 100 users at a time.
        // If you have 50,000 users, this ensures your server RAM never maxes out.
        $query = UserSalary::with('salaryRank')
            ->where('status', 'active')
            ->whereDate('next_payout_date', '<=', today());

        $processedCount = 0;
        $skippedCount = 0;

        $query->chunkById(100, function ($salaries) use (&$processedCount, &$skippedCount) {
            foreach ($salaries as $salary) {
                try {
                    DB::transaction(function () use ($salary, &$processedCount, &$skippedCount) {
                        
                        // 2. VULNERABILITY PREVENTION: Row Locking
                        // Lock the exact salary row so no other process can touch it right now.
                        $lockedSalary = UserSalary::where('id', $salary->id)->lockForUpdate()->first();
                        
                        // Double-check condition inside the lock just in case it was processed a millisecond ago
                        if ($lockedSalary->status !== 'active' || Carbon::parse($lockedSalary->next_payout_date)->isFuture()) {
                            return; 
                        }

                        // 3. Lock the User row to strictly check their status
                        $user = User::where('id', $lockedSalary->user_id)->lockForUpdate()->firstOrFail();

                        // 4. VULNERABILITY: Is the user blocked?
                        if ($user->is_blocked) {
                            Log::warning("Salary skipped: User {$user->id} is blocked.");
                            $skippedCount++;
                            return;
                        }

                        // 5. VULNERABILITY: Do they actually have an active investment or booking?
                        $hasActiveInvestment = Investment::where('user_id', $user->id)->where('status', 'active')->exists();
                        $hasActiveBooking = Booking::where('user_id', $user->id)->where('status', 'active')->exists();

                        if (!$hasActiveInvestment && !$hasActiveBooking) {
                            Log::warning("Salary skipped: User {$user->id} has no active investment or booking.");
                            $skippedCount++;
                            return; // They don't get paid this month!
                        }

                        $rank = $lockedSalary->salaryRank;

                        // 6. VULNERABILITY: The 12-Month Hard Limit Check
                        if ($lockedSalary->months_paid >= $rank->payout_duration_months) {
                            $lockedSalary->update([
                                'status' => 'completed',
                                'next_payout_date' => null
                            ]);
                            return;
                        }

                        // 7. Wallet Management (Create if doesn't exist, lock if it does)
                        $wallet = SalaryWallet::firstOrCreate(
                            ['user_id' => $user->id],
                            ['balance' => 0, 'total_earned' => 0]
                        );
                        $lockedWallet = SalaryWallet::where('id', $wallet->id)->lockForUpdate()->first();

                        // 8. Distribute the Funds
                        $lockedWallet->balance += $rank->monthly_income;
                        $lockedWallet->total_earned += $rank->monthly_income;
                        $lockedWallet->save();

                        // // 9. Generate the Immutable Ledger Receipt
                        SalaryTransaction::create([
                            'user_id'        => $user->id,
                            'user_salary_id' => $lockedSalary->id,
                            'tnx_id'         => 'SAL-' . strtoupper(Str::random(12)),
                            'amount'         => $rank->monthly_income,
                            'description'    => "Salary Payout: {$rank->name} (Month " . ($lockedSalary->months_paid + 1) . " of {$rank->payout_duration_months})",
                        ]);

                        // 10. Update the Cycle
                        $lockedSalary->months_paid += 1;

                        // Did this payment just hit the 12-month limit?
                        if ($lockedSalary->months_paid >= $rank->payout_duration_months) {
                            $lockedSalary->status = 'completed';
                            $lockedSalary->next_payout_date = null;
                        } else {
                            // Roll the date forward precisely one month
                            $lockedSalary->next_payout_date = Carbon::parse($lockedSalary->next_payout_date)->addMonth();
                        }

                        $lockedSalary->save();
                        $processedCount++;
                    });

                } catch (\Exception $e) {
                    Log::error("CRITICAL ERROR on Salary ID {$salary->id} / User {$salary->user_id}: " . $e->getMessage());
                }
            }
        });

        $this->info("Execution Complete. Processed: {$processedCount} | Skipped: {$skippedCount}");
    }
}