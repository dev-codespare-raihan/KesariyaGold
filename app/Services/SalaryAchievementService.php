<?php
namespace App\Services;

use App\Models\User;
use App\Models\Investment;
use App\Models\UserNetwork;
use App\Models\SalaryRank;
use App\Models\UserSalary;
use Illuminate\Support\Facades\Log;

class SalaryAchievementService
{
    public function checkRankUpgrades(User $user)
    {
        $directLegs = UserNetwork::where('ancestor_id', $user->id)
            ->where('level', 1)
            ->pluck('descendant_id')
            ->toArray();

        if (empty($directLegs)) return false;

        // THE GATEKEEPER: Stop immediately if they don't have an active investment or booking
        if (!$user->hasActivePackage()) {
            return false;
        }

        $legVolumes = [];

        foreach ($directLegs as $legUserId) {
            $teamIds = UserNetwork::where('ancestor_id', $legUserId)
                ->pluck('descendant_id')
                ->push($legUserId)
                ->toArray();

            $legVolumes[] = Investment::whereIn('user_id', $teamIds)
                ->where('status', 'active')
                ->sum('amount');
        }

        rsort($legVolumes);
        $powerLegVolume = $legVolumes[0] ?? 0;
        $weakerLegsVolume = array_sum(array_slice($legVolumes, 1));

        // Let's log the actual volumes so you can debug!
        Log::info("Checking Salary for User {$user->id}. Power Leg: {$powerLegVolume}, Weaker Legs: {$weakerLegsVolume}");

        // Fetch Eloquent models
        $allRanks = SalaryRank::orderByDesc('target_volume')->get();

        foreach ($allRanks as $rank) {
            $requiredVolume = $rank->target_volume;
            
            $validPowerLeg = min($powerLegVolume, $requiredVolume * 0.60);
            $validWeakerLegs = min($weakerLegsVolume, $requiredVolume * 0.40);

            if (($validPowerLeg + $validWeakerLegs) >= $requiredVolume) {
                // We matched a rank! Let's try to award it.
                return $this->awardRank($user, $rank);
            }
        }

        return false;
    }

    // THE FIX: Removed strict type-hinting for $newRank to prevent the PHP0406 error
    // private function awardRank(User $user, $newRank)
    // {
    //     $currentHighest = UserSalary::where('user_id', $user->id)
    //         ->whereIn('status', ['active', 'completed'])
    //         ->join('salary_ranks', 'user_salaries.salary_rank_id', '=', 'salary_ranks.id')
    //         ->max('salary_ranks.target_volume');

    //     // Check if they already have this rank or higher
    //     if ($currentHighest >= $newRank->target_volume) {
    //         return false; 
    //     }

    //     Log::info("Upgrading User {$user->id} to Rank: {$newRank->name}");

    //     // Upgrade them!
    //     UserSalary::where('user_id', $user->id)
    //         ->where('status', 'active')
    //         ->update(['status' => 'upgraded']);

    //     UserSalary::create([
    //         'user_id' => $user->id,
    //         'salary_rank_id' => $newRank->id, // Safe to access ID whether it's an object or model
    //         'months_paid' => 0,
    //         'next_payout_date' => today()->addMonth(),
    //         'status' => 'active'
    //     ]);

    //     return true;
    // }

    private function awardRank(User $user, $newRank)
    {
        $currentHighest = UserSalary::where('user_id', $user->id)
            ->whereIn('status', ['active', 'completed'])
            ->join('salary_ranks', 'user_salaries.salary_rank_id', '=', 'salary_ranks.id')
            ->max('salary_ranks.target_volume');

        // Check if they already have this rank or higher
        if ($currentHighest >= $newRank->target_volume) {
            return false; 
        }

        Log::info("Upgrading User {$user->id} to Rank: {$newRank->name}");

        // 1. MUST do this BEFORE the update: Fetch the currently active salary
        $activeSalary = UserSalary::where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        // 2. Determine the carry-over date
        // If they have an active salary, grab its date. Otherwise, default to next month.
        $nextPayoutDate = $activeSalary && $activeSalary->next_payout_date 
            ? $activeSalary->next_payout_date 
            : today()->addMonth();

        // 3. Retire the old salary rank
        if ($activeSalary) {
            $activeSalary->update(['status' => 'upgraded']);
        }

        // 4. Issue the new salary rank with the preserved date
        UserSalary::create([
            'user_id' => $user->id,
            'salary_rank_id' => $newRank->id, 
            'months_paid' => 0,
            'next_payout_date' => $nextPayoutDate,
            'status' => 'active'
        ]);

        return true;
    }
}