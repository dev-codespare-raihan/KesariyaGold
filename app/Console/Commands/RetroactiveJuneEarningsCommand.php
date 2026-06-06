<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\Investment;
use App\Models\InvestmentEarning;
use App\Models\InvestmentWallet;
use App\Models\ReferralCommission;
use App\Models\CommissionEarning;
use App\Models\CommissionWallet;

class RetroactiveJuneEarningsCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'mlm:retroactive-june-fix';

    /**
     * The console command description.
     */
    protected $description = 'Rolls back earnings from June 1st and regenerates them using the newly upgraded plans.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->warn('⚠️ WARNING: This will DELETE all ROI and Commissions generated from June 1st to today, and REGENERATE them using the new plans.');
        
        if (!$this->confirm('Have you already run mlm:upgrade-plans successfully? (This script relies on the new rates being in the DB)')) {
            $this->info('Operation aborted.');
            return;
        }

        $this->info('Initiating Retroactive Ledger Correction...');

        // Start Date is Strictly June 1st, 2026
        $targetDate = Carbon::create(2026, 6, 1)->startOfDay();
        
        // We stop regenerating at Yesterday, as Today's payout hasn't happened yet
        $yesterday = Carbon::yesterday()->endOfDay(); 

        DB::beginTransaction();

        try {
            // PHASE 1: THE LEDGER ROLLBACK
            $this->rollbackROI($targetDate);
            $this->rollbackCommissions($targetDate);

            // PHASE 2: THE REGENERATION SIMULATION
            $this->regenerateEarnings($targetDate, $yesterday);

            DB::commit();
            $this->info('✅ Retroactive June correction completed successfully!');
            Log::info('Retroactive June 1st ROI and Commission Fix completed successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('❌ Critical Error! Changes safely rolled back. Message: ' . $e->getMessage());
            Log::error('Retroactive Fix Failed: ' . $e->getMessage());
        }
    }

    /**
     * Deduct ROI from Wallets and Delete Logs
     */
    private function rollbackROI(Carbon $targetDate)
    {
        $this->info("1. Rolling back ROI credited since {$targetDate->format('d M, Y')}...");

        // We use chunking to prevent RAM exhaustion if there are thousands of logs
        InvestmentEarning::whereDate('date', '>=', $targetDate->format('Y-m-d'))->chunk(500, function ($earnings) {
            foreach ($earnings as $log) {
                // Deduct the exact old amount from the user's ROI wallet
                InvestmentWallet::where('user_id', $log->user_id)->decrement('balance', $log->amount);
                
                // Destroy the old log
                $log->delete();
            }
        });
        
        $this->line("   - ROI Rollback Complete.");
    }

    /**
     * Deduct Commissions from Wallets, Fix Paid Amounts, and Delete Logs
     */
    private function rollbackCommissions(Carbon $targetDate)
    {
        $this->info("2. Rolling back Commissions credited since {$targetDate->format('d M, Y')}...");

        CommissionEarning::where('created_at', '>=', $targetDate)->chunk(500, function ($earnings) {
            foreach ($earnings as $log) {
                // Deduct the exact old amount from the user's Commission wallet
                CommissionWallet::where('user_id', $log->user_id)->decrement('balance', $log->amount);
                
                // Deduct the paid amount from the specific Referral Contract (to restore its balance)
                if ($log->reference_id) {
                    ReferralCommission::where('id', $log->reference_id)->decrement('paid_amount', $log->amount);
                }

                // Destroy the old log
                $log->delete();
            }
        });

        $this->line("   - Commission Rollback Complete.");
    }

    /**
     * Simulate the daily Midnight Cron Job for every missing day
     */
    /**
     * Simulate the daily Midnight Cron Job for every missing day
     */
    private function regenerateEarnings(Carbon $startDate, Carbon $endDate)
    {
        $this->info("3. Regenerating NEW Earnings day-by-day (From {$startDate->format('d M')} to {$endDate->format('d M')})...");

        // Loop through each day explicitly (e.g., June 1, June 2, June 3...)
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            
            $this->line("   -> Generating payouts for: " . $date->format('d M, Y'));

            // A. REGENERATE ROI
            // Find investments that were active ON OR BEFORE this specific date
            $activeInvestments = Investment::where('status', 'active')
                ->whereDate('start_date', '<=', $date)
                ->get();

            foreach ($activeInvestments as $inv) {
                // Apply the new rate (which is already in the DB thanks to the previous command)
                $roiAmount = round(($inv->amount * $inv->daily_rate) / 100, 2);

                if ($roiAmount > 0) {
                    // FIX: Use insert() and format() to force Laravel to accept historical timestamps
                    InvestmentEarning::insert([
                        'investment_id' => $inv->id,
                        'user_id'       => $inv->user_id,
                        'amount'        => $roiAmount,
                        'date'          => $date->format('Y-m-d'),
                        'created_at'    => $date->copy()->setHour(0)->setMinute(1)->format('Y-m-d H:i:s'),
                        'updated_at'    => $date->copy()->setHour(0)->setMinute(1)->format('Y-m-d H:i:s')
                    ]);

                    InvestmentWallet::where('user_id', $inv->user_id)->increment('balance', $roiAmount);
                }
            }

            // B. REGENERATE COMMISSIONS
            // Find active commissions that were dripping ON this specific date
            $activeCommissions = ReferralCommission::where('status', 'active')
                ->whereDate('start_date', '<=', $date)
                ->where(function($q) use ($date) {
                    $q->whereNull('end_date')->orWhereDate('end_date', '>=', $date);
                })
                ->get();

            foreach ($activeCommissions as $comm) {
                // Ensure we don't overpay the maximum allowed total amount
                if ($comm->paid_amount < $comm->total_amount) {
                    $payoutAmount = $comm->daily_amount;

                    // FIX: Use insert() and format() to force Laravel to accept historical timestamps
                    CommissionEarning::insert([
                        'user_id'      => $comm->user_id,
                        'amount'       => $payoutAmount,
                        'type'         => 'credit', 
                        'source'       => 'Level ' . $comm->level . ' Drip', 
                        'reference_id' => $comm->id,
                        'created_at'   => $date->copy()->setHour(0)->setMinute(1)->format('Y-m-d H:i:s'),
                        'updated_at'   => $date->copy()->setHour(0)->setMinute(1)->format('Y-m-d H:i:s')
                    ]);

                    CommissionWallet::where('user_id', $comm->user_id)->increment('balance', $payoutAmount);
                    $comm->increment('paid_amount', $payoutAmount);
                    
                    // Mark as completed if they reached their total
                    if ($comm->fresh()->paid_amount >= $comm->total_amount) {
                        $comm->update(['status' => 'completed']);
                    }
                }
            }
        }
        $this->newLine();
    }
}