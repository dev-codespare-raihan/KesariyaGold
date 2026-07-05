<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\Investment;

class RecalculateInvestmentsCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'mlm:recalculate-investments';

    /**
     * The console command description.
     */
    protected $description = 'Silently audits and recalculates all active investments to match the new config rules.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->warn('⚠️ WARNING: This will overwrite monthly_rate, daily_rate, and end_date for ALL active investments.');

        if (!$this->confirm('Have you updated config/investment.php with the new plans?')) {
            $this->info('Operation aborted.');
            return;
        }

        $this->info('Starting Silent Database Audit...');

        // Fetch the new plans directly from config
        $plans = config('investment.plans');

        if (empty($plans)) {
            $this->error('CRITICAL ERROR: config/investment.php is empty or cached. Run php artisan config:clear');
            return;
        }

        // Sort plans by minimum amount to ensure accurate tier matching
        usort($plans, function ($a, $b) {
            return $a['min'] <=> $b['min'];
        });

        DB::beginTransaction();

        try {
            // Only target investments that are currently 'active'
            $investments = DB::table('investments')->where('status', Investment::STATUS_ACTIVE)->get();
            $bar = $this->output->createProgressBar(count($investments));

            $expiredCount = 0;

            foreach ($investments as $inv) {
                // 1. Resolve the correct new plan
                $plan = $this->resolvePlan((float) $inv->amount, $plans);

                // 2. Recalculate exact dates using the ORIGINAL start_date
                $startDate = Carbon::parse($inv->start_date);
                $newEndDate = $startDate->copy()->addMonths($plan['duration_months']);

                // 3. Failsafe: Has this newly calculated end_date already passed?
                $newStatus = $inv->status;
                if ($newEndDate->isPast()) {
                    $newStatus = Investment::STATUS_COMPLETED;
                    $expiredCount++;
                }

                // 4. SILENT UPDATE: Using DB::table bypasses Observers so no emails are sent!
                DB::table('investments')
                    ->where('id', $inv->id)
                    ->update([
                        'monthly_rate' => $plan['monthly_rate'],
                        'daily_rate'   => round($plan['monthly_rate'] / 30, 8),
                        'end_date'     => $newEndDate->format('Y-m-d H:i:s'),
                        'status'       => $newStatus,
                        'updated_at'   => now(),
                    ]);

                $bar->advance();
            }

            $bar->finish();
            DB::commit();

            $this->newLine(2);
            $this->info('✅ All active investments successfully recalculated!');
            if ($expiredCount > 0) {
                $this->warn("Note: {$expiredCount} investments were automatically marked as 'completed' because their new calculated end_date was in the past.");
            }

            Log::info('Investment database recalculation completed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('❌ Critical Error! Database rolled back. Error: ' . $e->getMessage());
            Log::error('Investment Recalculation Failed: ' . $e->getMessage());
        }
    }

    /**
     * Resolves the correct tier, including a legacy Grandfather fallback.
     */
    private function resolvePlan(float $amount, array $plans): array
    {
        foreach ($plans as $plan) {
            $max = $plan['max'];
            if ($amount >= $plan['min'] && ($max === null || $amount <= $max)) {
                return $plan;
            }
        }

        // GRANDFATHER PROTOCOL: If an old investment is lower than the new minimum (e.g. 1000 < 10000)
        // safely assign it to the lowest tier to prevent system crashes.
        $lowestTier = $plans[0];
        if ($amount > 0 && $amount < $lowestTier['min']) {
            return $lowestTier;
        }

        throw new \RuntimeException("No valid investment plan found for amount ₹{$amount}");
    }
}
