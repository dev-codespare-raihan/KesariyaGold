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
        ReferralCommission::with('investment')
            ->where('status', 'active')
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
                $today = today();

                foreach ($commissions as $comm) {
                    if (!$comm->investment) {
                        ReferralCommission::where('id', $comm->id)->update(['status' => 'completed']);
                        continue;
                    }

                    if ($comm->investment->status === 'stop') {
                        continue;
                    }

                    if ($comm->investment->status === 'reject') {
                        continue;
                    }

                    if ($comm->investment->status === 'pending') {
                        continue;
                    }

                    if ($comm->investment->status !== 'active') {
                        ReferralCommission::where('id', $comm->id)->update(['status' => 'completed']);
                        continue;
                    }

                    // Expiration Check
                    if (now()->greaterThanOrEqualTo($comm->end_date) || $comm->paid_amount >= $comm->total_amount) {
                        ReferralCommission::where('id', $comm->id)->update(['status' => 'completed']);
                        continue; 
                    }

                    // Prevent Double Payment
                    if ($comm->last_paid_at && Carbon::parse($comm->last_paid_at)->isSameDay($today)) {
                        continue; 
                    }

                    // Payout Calculations
                    $remainingBalance = $comm->total_amount - $comm->paid_amount;
                    $payout = min($comm->daily_amount, $remainingBalance);

                    if ($payout <= 0) {
                        ReferralCommission::where('id', $comm->id)->update(['status' => 'completed']);
                        continue;
                    }

                    $newPaidAmount = $comm->paid_amount + $payout;
                    $isCompleted = ($newPaidAmount >= $comm->total_amount);

                    ReferralCommission::where('id', $comm->id)->update([
                        'paid_amount'  => $newPaidAmount,
                        'last_paid_at' => $today,
                        'status'       => $isCompleted ? 'completed' : 'active',
                    ]);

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
                $this->error("A chunk failed: " . $e->getMessage());
            }
        });

        $this->info('Daily Referral Commissions distributed safely!');
    }
}
