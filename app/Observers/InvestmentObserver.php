<?php

namespace App\Observers;

use App\Models\Investment;
use App\Models\UserNetwork;
use App\Services\ReferralCommissionService;
use App\Services\SalaryAchievementService;
use Illuminate\Support\Facades\Log;

class InvestmentObserver
{
    /**
     * 1. CREATING: Fires BEFORE a new investment is inserted.
     * Perfect for setting IDs, rates, and dates.
     */
    public function creating(Investment $investment): void 
    {
        $investment->invest_id = self::generateUniqueInvestId();

        // If an admin manually creates an already 'active' investment
        if ($investment->status === 'active') {
            $plan = self::getPlan($investment->amount);
            $investment->monthly_rate = $plan['monthly'];
            $investment->daily_rate = $plan['daily'];
            $investment->start_date = now();
            $investment->end_date = now()->addMonths(30);
        }
    }

    /**
     * 2. CREATED: Fires AFTER the new investment is saved.
     * The DB now has the record, so services can safely query it!
     */
    public function created(Investment $investment): void 
    {
        if ($investment->status === 'active') {
            $this->triggerCommissionsAndSalaries($investment);
        }
    }

    /**
     * 3. UPDATING: Fires BEFORE an existing investment is updated.
     * Perfect for changing rates and dates when the status changes.
     */
    public function updating(Investment $investment): void 
    {
        if ($investment->isDirty('status') && $investment->status === 'active') {
            $plan = self::getPlan($investment->amount);
            $investment->monthly_rate = $plan['monthly'];
            $investment->daily_rate = $plan['daily'];
            $investment->start_date = now();
            $investment->end_date = now()->addMonths(30);
        }
    }

    /**
     * 4. UPDATED: Fires AFTER the existing investment is updated.
     * The DB officially sees it as 'active', so we fire the services!
     */
    public function updated(Investment $investment): void 
    {
        if ($investment->wasChanged('status') && $investment->status === 'active') {
            $this->triggerCommissionsAndSalaries($investment);
        }
    }

    /**
     * ==========================================
     * HELPER METHODS
     * ==========================================
     */

    /**
     * DRY (Don't Repeat Yourself) method to handle side-effects safely.
     */
    private function triggerCommissionsAndSalaries(Investment $investment): void
    {
        Log::info("Triggering Commissions & Salaries for Investment: {$investment->invest_id}");

        $salaryService = app(SalaryAchievementService::class);
        $referral_commission_service = app(ReferralCommissionService::class);
        
        // 1. Generate Referral Commission
        $referral_commission_service->generateReferral($investment->user, $investment);

        // 2. Process Salary / Rank Upgrades for Uplines
        $uplines = UserNetwork::with('ancestor')
            ->where('descendant_id', $investment->user_id)
            ->get();

        foreach ($uplines as $upline) {
            if ($upline->ancestor && !$upline->ancestor->is_blocked) {
                $salaryService->checkRankUpgrades($upline->ancestor);
            }
        }
    }

    private static function getPlan($amount)
    {
        if ($amount < 100000) {
            return ['monthly' => 3, 'daily' => 3 / 30];
        } elseif ($amount < 500000) {
            return ['monthly' => 4, 'daily' => 4 / 30];
        }
        return ['monthly' => 5, 'daily' => 5 / 30];
    }

    private static function generateUniqueInvestId()
    {
        do {
            $investId = 'INV-' . now()->format('Ymd') . '-' . random_int(10000, 99999); 
        } while (Investment::where('invest_id', $investId)->exists());
        return $investId;
    }
}