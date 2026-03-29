<?php

namespace App\Observers;

use App\Models\Investment;
use App\Models\UserNetwork;
use App\Services\ReferralCommissionService;
use App\Services\SalaryAchievementService;
use Illuminate\Support\Facades\Log;

class InvestmentObserver
{
    public function creating(Investment $investment): void {
        $investment->invest_id = self::generateUniqueInvestId();
    }
    public function created(Investment $investment): void {
        if ($investment->wasRecentlyCreated && $investment->status === 'active'){
            $plan = self::getPlan($investment->amount);
            $investment->monthly_rate = $plan['monthly'];
            $investment->daily_rate = $plan['daily'];
            $investment->start_date = now();
            $investment->end_date = now()->addMonths(30);

            // Code for Salary achivements and Position Upgrades
            $uplines = UserNetwork::with('ancestor')
                ->where('descendant_id', $investment->user_id)
                ->get();

            $salaryService = app(SalaryAchievementService::class);
            $referral_commission_service = app(ReferralCommissionService::class);
            // Referral Commison Generation
            $referral_commission_service->generateReferral($investment->user, $investment);

            foreach ($uplines as $upline) {
                if ($upline->ancestor && !$upline->ancestor->is_blocked) {
                    $salaryService->checkRankUpgrades($upline->ancestor);
                }
            }
        }
    }
   public function updating(Investment $investment): void 
   {
       if ($investment->isDirty('status') && $investment->status === 'active') {
            $plan = self::getPlan($investment->amount);
            $investment->monthly_rate = $plan['monthly'];
            $investment->daily_rate = $plan['daily'];
            $investment->start_date = now();
            $investment->end_date = now()->addMonths(30);

            // Code for Salary achivements and Position Upgrades
            $uplines = UserNetwork::with('ancestor')
                ->where('descendant_id', $investment->user_id)
                ->get();

            $salaryService = app(SalaryAchievementService::class);
            $referral_commission_service = app(ReferralCommissionService::class);
            // Referral Commison Generation
            $referral_commission_service->generateReferral($investment->user, $investment);

            foreach ($uplines as $upline) {
                if ($upline->ancestor && !$upline->ancestor->is_blocked) {
                    $salaryService->checkRankUpgrades($upline->ancestor);
                }
            }
        }
    }

     private static function getPlan($amount){
        if ($amount < 100000) {
            return ['monthly' => 3, 'daily' => 3 / 30];
        } elseif ($amount < 500000) {
            return ['monthly' => 4, 'daily' => 4 / 30];
        }
        return ['monthly' => 5, 'daily' => 5 / 30];
    }

    private static function generateUniqueInvestId(){
        do {
            $investId = 'INV-' . now()->format('Ymd') . '-' . random_int(10000, 99999); 
        } while (Investment::where('invest_id', $investId)->exists());
        return $investId;
    }
}