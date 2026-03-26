<?php

namespace App\Observers;

use App\Models\Investment;
use App\Models\UserNetwork;
use App\Services\SalaryAchievementService;
use Illuminate\Support\Facades\Log;

class InvestmentObserver
{
   public function saved(Investment $investment)
    {
        // Only run if the investment is actually active
        if ($investment->status !== 'active') {
            return;
        }

        // Only run if it was JUST created, or if the status was JUST changed to active
        // This prevents the engine from running unnecessarily if they just updated a different field
        if ($investment->wasRecentlyCreated || $investment->wasChanged('status')) {
            Log::info("Investment trigger fired for User ID: {$investment->user_id}");
            $uplines = UserNetwork::with('ancestor')
                ->where('descendant_id', $investment->user_id)
                ->get();

            $salaryService = app(SalaryAchievementService::class);

            foreach ($uplines as $upline) {
                if ($upline->ancestor && !$upline->ancestor->is_blocked) {
                    $salaryService->checkRankUpgrades($upline->ancestor);
                }
            }
        }
    }
}