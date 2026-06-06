<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\Investment;
use App\Models\ReferralCommission;
use App\Models\User;
use App\Services\SalaryAchievementService;

class UpgradeMlmPlansCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'mlm:upgrade-plans';

    /**
     * The console command description.
     */
    protected $description = 'Safely recalculates all active investments and referral commissions to match the new configuration plans.';

    /**
     * Execute the console command.
     */
    public function handle(SalaryAchievementService $salaryService)
    {
        $this->warn('⚠️ WARNING: This will recalculate all active investments and referral commissions based on current config files.');
        
        if (!$this->confirm('Have you updated config/investment.php and config/referral.php, and run the SalaryRankSeeder?')) {
            $this->info('Upgrade aborted.');
            return;
        }

        $this->info('Starting System Upgrade...');

        DB::beginTransaction();

        try {
            $this->upgradeInvestments();
            $this->upgradeReferralCommissions();
            $this->recalculateSalaries($salaryService);

            DB::commit();
            $this->info('✅ System successfully upgraded to the new plans!');
            Log::info('System wide MLM plan upgrade completed successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('❌ Upgrade failed! Changes rolled back. Error: ' . $e->getMessage());
            Log::error('MLM Upgrade Failed: ' . $e->getMessage());
        }
    }

    /**
     * Recalculate Active Investments
     */
    private function upgradeInvestments()
    {
        $this->info('1. Upgrading Active Investments...');
        
        $investments = Investment::where('status', Investment::STATUS_ACTIVE)->get();
        $bar = $this->output->createProgressBar(count($investments));

        foreach ($investments as $inv) {
            $plan = $this->getNewInvestmentPlan((float) $inv->amount);

            $inv->monthly_rate = $plan['monthly_rate'];
            $inv->daily_rate   = round($plan['monthly_rate'] / 30, 8);
            
            // Recalculate end date based on the ORIGINAL start date + NEW duration
            $startDate = Carbon::parse($inv->start_date);
            $inv->end_date = $startDate->copy()->addMonths($plan['duration_months']);

            $inv->save();
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
    }

    /**
     * Recalculate Active Referral Commissions
     */
    private function upgradeReferralCommissions()
    {
        $this->info('2. Upgrading Active Referral Commissions...');
        
        $durationMonths = config('referral.duration_months', 15);
        $commissions = ReferralCommission::with('investment')
            ->where('status', 'active')
            ->get();
            
        $bar = $this->output->createProgressBar(count($commissions));

        foreach ($commissions as $comm) {
            if (!$comm->investment) {
                $bar->advance();
                continue;
            }

            $percentage = (float) config("referral.levels.{$comm->level}", 0);

            // Recalculate Totals based on the underlying investment amount
            $monthlyCommission = ($comm->investment->amount * $percentage) / 100;
            $totalCommission   = $monthlyCommission * $durationMonths;

            // Recalculate exact daily amount over the new duration
            $startDate = Carbon::parse($comm->start_date)->startOfDay();
            $endDate   = $startDate->copy()->addMonths($durationMonths)->endOfDay();
            $totalDays = max(1, $startDate->diffInDays($endDate));
            
            $dailyCommission = $totalCommission / $totalDays;

            $comm->percentage   = $percentage;
            $comm->total_amount = round($totalCommission, 2);
            $comm->daily_amount = round($dailyCommission, 8);
            $comm->end_date     = $endDate;

            // Safety check: If they have already been paid more than the new plan allows, stop the contract
            if ($comm->paid_amount >= $comm->total_amount) {
                $comm->status = 'completed';
            }

            $comm->save();
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
    }

    /**
     * Force re-evaluation of Salary Ranks based on new targets
     */
    private function recalculateSalaries(SalaryAchievementService $salaryService)
    {
        $this->info('3. Auditing Network for Salary Rank Upgrades...');
        
        $users = User::where('is_blocked', false)->get();
        $bar = $this->output->createProgressBar(count($users));

        foreach ($users as $user) {
            // This triggers the service you already built, but against the NEW target volumes in the DB
            $salaryService->checkRankUpgrades($user);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
    }

    /**
     * Helper to resolve the correct config array based on investment amount
     */
    /**
     * Helper to resolve the correct config array based on investment amount.
     * Includes a Legacy Grandfather Protocol for old packages below the new minimum.
     */
    private function getNewInvestmentPlan(float $amount): array
    {
        $plans = config('investment.plans');

        // 1. Sort plans by minimum amount to ensure we identify the lowest tier accurately
        usort($plans, function ($a, $b) {
            return $a['min'] <=> $b['min'];
        });

        // 2. Try to find an exact match within the new plan ranges
        foreach ($plans as $plan) {
            $max = $plan['max'];
            if ($amount >= $plan['min'] && ($max === null || $amount <= $max)) {
                return $plan;
            }
        }

        // 3. THE GRANDFATHER PROTOCOL (Legacy Fallback)
        // If the old investment amount (e.g., 1000) is LESS than the new absolute minimum (e.g., 10000),
        // we safely assign it to the lowest tier so it continues to function on the new math.
        $lowestTier = $plans[0];
        if ($amount < $lowestTier['min']) {
            // Log it for the admin's records, but do NOT crash the script
            Log::warning("Legacy Investment Grandfathered: Amount ₹{$amount} mapped to Lowest Tier (Min: ₹{$lowestTier['min']}).");
            return $lowestTier;
        }

        // 4. If an amount somehow exceeds a hard cap (if max wasn't null on the highest tier), throw error
        throw new \RuntimeException("Critical Data Error: No valid investment plan found for amount ₹{$amount}");
    }
}