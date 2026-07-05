<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\Investment;
use App\Models\InvestmentEarning;

class RegenerateJuneRoiCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'mlm:regenerate-june-roi';

    /**
     * The console command description.
     */
    protected $description = 'Surgically rolls back and regenerates ROI earnings from June 1st using the new investment rates.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->warn('⚠️ WARNING: This will DELETE all ROI earnings from June 1st to yesterday and REGENERATE them using the new daily rates.');

        if (!$this->confirm('Have you successfully run the mlm:recalculate-investments command first?')) {
            $this->info('Operation aborted.');
            return;
        }

        $startDate = Carbon::create(2026, 6, 1)->startOfDay();
        $endDate   = Carbon::yesterday()->endOfDay(); // Stop at yesterday so today's cron doesn't conflict

        $this->info('Initiating ROI Ledger Correction...');

        DB::beginTransaction();

        try {
            $this->rollbackPhase($startDate);
            $this->regenerationPhase($startDate, $endDate);

            DB::commit();
            $this->info('✅ June ROI successfully regenerated and wallets perfectly balanced!');
            Log::info('Retroactive June 1st ROI generation completed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('❌ Critical Error! Changes safely rolled back. Message: ' . $e->getMessage());
            Log::error('Retroactive ROI Generation Failed: ' . $e->getMessage());
        }
    }

    /**
     * Phase 1: Deduct old earnings from wallets and destroy old logs.
     */
    private function rollbackPhase(Carbon $startDate)
    {
        $this->info("1. Rolling back ROI credited since {$startDate->format('d M, Y')}...");

        // 1. Group all deductions by User ID using the Database Engine (Lightning Fast)
        $deductions = InvestmentEarning::whereDate('date', '>=', $startDate->format('Y-m-d'))
            ->select('user_id', DB::raw('SUM(amount) as total_amount'))
            ->groupBy('user_id')
            ->get();

        $bar = $this->output->createProgressBar(count($deductions));

        // 2. Deduct from Wallets (Updating BOTH balance and locked_balance to mimic your Observer safely)
        foreach ($deductions as $deduction) {
            $amount = (float) $deduction->total_amount;

            DB::table('investment_wallets')->where('user_id', $deduction->user_id)
                ->update([
                    'balance'        => DB::raw("balance - {$amount}"),
                    'locked_balance' => DB::raw("locked_balance - {$amount}")
                ]);

            $bar->advance();
        }
        $bar->finish();
        $this->newLine();

        // 3. Purge the old logs
        InvestmentEarning::whereDate('date', '>=', $startDate->format('Y-m-d'))->delete();
        $this->line("   - Old ROI logs purged.");
    }

    /**
     * Phase 2: Simulate daily generation with the new rates.
     */
    private function regenerationPhase(Carbon $startDate, Carbon $endDate)
    {
        $this->info("2. Regenerating NEW ROI day-by-day...");

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $this->line("   -> Processing date: " . $date->format('d M, Y'));

            // Fetch investments that were strictly active on THIS specific historical day
            $investments = DB::table('investments')
                ->where('status', Investment::STATUS_ACTIVE)
                ->whereDate('start_date', '<=', $date->format('Y-m-d'))
                ->whereDate('end_date', '>=', $date->format('Y-m-d'))
                ->get();

            $earningsToInsert = [];
            $walletIncrements = [];

            foreach ($investments as $inv) {
                // Calculate the exact exact new ROI amount
                $roiAmount = round(($inv->amount * $inv->daily_rate) / 100, 2);

                if ($roiAmount > 0) {
                    // Queue for Bulk Insert
                    $earningsToInsert[] = [
                        'investment_id' => $inv->id,
                        'user_id'       => $inv->user_id,
                        'amount'        => $roiAmount,
                        'date'          => $date->format('Y-m-d'),
                        // Forge historical timestamps to keep analytical data pure
                        'created_at'    => $date->copy()->setHour(0)->setMinute(1)->format('Y-m-d H:i:s'),
                        'updated_at'    => $date->copy()->setHour(0)->setMinute(1)->format('Y-m-d H:i:s'),
                    ];

                    // Group wallet increments by user
                    if (!isset($walletIncrements[$inv->user_id])) {
                        $walletIncrements[$inv->user_id] = 0;
                    }
                    $walletIncrements[$inv->user_id] += $roiAmount;
                }
            }

            // Execute Bulk Database Interactions (Bypasses N+1 Memory Limits)
            foreach (array_chunk($earningsToInsert, 1000) as $chunk) {
                InvestmentEarning::insert($chunk);
            }

            foreach ($walletIncrements as $userId => $totalRoi) {
                DB::table('investment_wallets')->where('user_id', $userId)
                    ->update([
                        'balance'        => DB::raw("balance + {$totalRoi}"),
                        'locked_balance' => DB::raw("locked_balance + {$totalRoi}")
                    ]);
            }
        }
        $this->newLine();
    }
}
