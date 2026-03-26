<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\ReferralCommission;
use Illuminate\Support\Facades\DB;
use App\Models\CommissionWallet;
use App\Models\CommissionEarning;
use Carbon\Carbon;

#[Signature('app:processReferralCommissions')]
#[Description('Distribute daily referral commissions securely to upline wallets')]
class ProcessReferralCommissions extends Command
{
    public function handle()
    {
        $this->info('Starting Daily Referral Commission Processing...');

        // 1. Add `with('investment')` to eagerly load the relationships and prevent database strain
        ReferralCommission::with('investment')
            ->where('status', 'active')
            // 2. NEW: Only fetch commissions if the receiving user is NOT blocked
            ->whereHas('user', function ($query) {
                $query->where('is_blocked', false)
                ->where(function ($q) {
                    $q->whereHas('investments', fn($inv) => $inv->where('status', 'active'))
                    ->orWhereHas('bookings', fn($book) => $book->where('status', 'active'));
                });
            })
            ->chunkById(500, function ($commissions) {
            
            DB::beginTransaction();

            try {
                $today = today(); // Midnight of the current day

                foreach ($commissions as $comm) {
                    
                    // --- 0. INVESTMENT STATUS CHECK (UPDATED) ---
                    if (!$comm->investment) {
                        // 1. The investment was deleted entirely. Stop paying forever.
                        ReferralCommission::where('id', $comm->id)->update(['status' => 'completed']);
                        continue;
                    }

                    if ($comm->investment->status === 'stop') {
                        // 2. The investment is temporarily paused. 
                        // Skip today's payout, but DO NOT mark the commission as completed. 
                        // The cron job will check it again tomorrow!
                        continue;
                    }

                    if ($comm->investment->status === 'pending') {
                        // 2. The investment is temporarily paused. 
                        // Skip today's payout, but DO NOT mark the commission as completed. 
                        // The cron job will check it again tomorrow!
                        continue;
                    }

                    if ($comm->investment->status !== 'active') {
                        // 3. The investment is permanently dead (e.g., 'completed' or 'cancelled'). 
                        // Stop paying forever.
                        ReferralCommission::where('id', $comm->id)->update(['status' => 'completed']);
                        continue;
                    }

                    // --- 1. EXPIRATION CHECK ---
                    if (now()->greaterThanOrEqualTo($comm->end_date) || $comm->paid_amount >= $comm->total_amount) {
                        ReferralCommission::where('id', $comm->id)->update(['status' => 'completed']);
                        continue; 
                    }

                    // --- 2. DOUBLE-PAYMENT SAFEGUARD ---
                    if ($comm->last_paid_at && Carbon::parse($comm->last_paid_at)->isSameDay($today)) {
                        continue; 
                    }

                    // --- 3. PRECISION PAYOUT CALCULATION ---
                    $remainingBalance = $comm->total_amount - $comm->paid_amount;
                    $payout = min($comm->daily_amount, $remainingBalance);

                    if ($payout <= 0) {
                        ReferralCommission::where('id', $comm->id)->update(['status' => 'completed']);
                        continue;
                    }

                    // --- 4. UPDATE THE COMMISSION RECORD ---
                    $newPaidAmount = $comm->paid_amount + $payout;
                    $isCompleted = ($newPaidAmount >= $comm->total_amount);

                    ReferralCommission::where('id', $comm->id)->update([
                        'paid_amount'  => $newPaidAmount,
                        'last_paid_at' => $today,
                        'status'       => $isCompleted ? 'completed' : 'active',
                    ]);

                    // --- 5. ADD TO USER'S WALLET ---
                    $wallet = CommissionWallet::firstOrCreate(
                        ['user_id' => $comm->user_id],
                        ['balance' => 0, 'locked_balance' => 0]
                    );

                    CommissionWallet::where('id', $wallet->id)->update([
                        'balance'        => DB::raw("balance + {$payout}"),
                        'locked_balance' => DB::raw("locked_balance + {$payout}"),
                    ]);

                    // --- 6. LOG THE EARNING ---
                    CommissionEarning::create([
                        'user_id'      => $comm->user_id,
                        'amount'       => $payout,
                        'type'         => 'credit',
                        'source'       => 'referral',
                        'reference_id' => $comm->id, 
                    ]);
                }

                DB::commit();

            } catch (\Exception $e) {
                DB::rollBack();
                // Adding $e->getMessage() here makes debugging much easier if it fails!
                $this->error("A chunk failed: " . $e->getMessage());
            }
        });

        $this->info('Daily Referral Commissions distributed safely!');
    }
}
