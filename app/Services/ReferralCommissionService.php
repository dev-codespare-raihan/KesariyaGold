<?php

namespace App\Services;

use App\Models\User;
use App\Models\Investment;
use App\Models\UserNetwork;
use App\Models\ReferralCommission;

class ReferralCommissionService
{
    /**
     * Generate and distribute the 24-level referral commissions.
     */
    public function generateReferral(User $user, Investment $investment): void
    {
        // 1. Eager Load the 'ancestor' (parent) to eliminate the N+1 Query Problem
        $uplines = UserNetwork::with('ancestor')
            ->where('descendant_id', $user->id)
            ->where('level', '<=', 24)
            ->orderBy('level')
            ->get();

        if ($uplines->isEmpty()) {
            return;
        }

        // 2. Prepare standardized dates and constants outside the loop
        $now = now(); 
        $startDate = $now->copy()->startOfDay();
        $endDate = $now->copy()->addMonths(24)->endOfDay();
        
        // Calculate exact calendar days to prevent rounding errors
        $totalDays = intval($startDate->diffInDays($endDate)); 
        
        // 3. Array to hold bulk insert data
        $commissionsToInsert = [];

        foreach ($uplines as $node) {
            $parent = $node->ancestor;

            if (!$parent) {
                continue;
            }

            // THE GATEKEEPER: If the upline doesn't have an active package/booking, skip them entirely!
            // if (!$parent->hasActivePackage()) {
            //     continue; 
            // }

            // Check level unlock eligibility
            $maxLevel = $this->getUnlockedLevels($parent);
            if ($node->level > $maxLevel) {
                continue;
            }

            // Get MONTHLY percentage for this level
            $monthlyPercentage = $this->getLevelPercentage($node->level);
            if ($monthlyPercentage <= 0) {
                continue;
            }

            // 4. Calculate commission math
            $monthlyCommission = ($investment->amount * $monthlyPercentage) / 100;
            $totalCommission = $monthlyCommission * 24;
            $dailyCommission = $totalCommission / $totalDays;

            // 5. Push to the array for bulk insertion
            $commissionsToInsert[] = [
                'user_id'       => $parent->id,
                'from_user_id'  => $user->id,
                'investment_id' => $investment->id,
                'level'         => $node->level,
                'percentage'    => $monthlyPercentage,
                'total_amount'  => $totalCommission,
                'daily_amount'  => $dailyCommission,
                'paid_amount'   => 0.00,
                'start_date'    => $startDate->format('Y-m-d'),
                'end_date'      => $endDate->format('Y-m-d'),
                'last_paid_at'  => null,
                'status'        => 'active',
                'created_at'    => $now, 
                'updated_at'    => $now,
            ];
        }

        // 6. Bulk insert all up to 24 records in ONE single query
        if (!empty($commissionsToInsert)) {
            ReferralCommission::insert($commissionsToInsert);
        }
    }

    /**
     * Determine how many levels a user has unlocked based on their direct referrals.
     */
    private function getUnlockedLevels(User $user): int
    {
        return match(true) {
            $user->total_directs >= 6 => 24,
            $user->total_directs == 5 => 15,
            $user->total_directs == 4 => 12,
            $user->total_directs == 3 => 9,
            $user->total_directs == 2 => 6,
            $user->total_directs == 1 => 3,
            default => 0
        };
    }

    /**
     * Get the specific commission percentage for a given level.
     */
    private function getLevelPercentage(int $level): float
    {
        return match(true) {
            $level == 1 => 1.5,
            $level == 2 => 1.0,
            $level == 3 => 0.75,
            $level == 4 => 0.50,
            $level == 5 => 0.25,
            $level == 6 => 0.25,
            $level >= 7 && $level <= 10 => 0.20,
            $level >= 11 && $level <= 15 => 0.15,
            $level >= 16 && $level <= 20 => 0.10,
            default => 0.05,
        };
    }
}