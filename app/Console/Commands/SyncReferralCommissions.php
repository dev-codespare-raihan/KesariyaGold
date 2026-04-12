<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Investment;
use App\Models\UserNetwork;
use App\Models\ReferralCommission;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;


#[Signature('app:syncMissingReferral')]
#[Description('Nightly sweep to generate missing level commissions for users who upgraded their direct referrals.')]

class SyncReferralCommissions extends Command
{

    public function handle()
    {
        $this->info('Initializing Missing Commission Sync...');
        
        $processedCount = 0;
        $totalCommissionsCreated = 0;

        // Process active users in memory-safe chunks
        User::where('is_blocked', false)->chunkById(100, function ($users) use (&$processedCount, &$totalCommissionsCreated) {
            foreach ($users as $user) {
                // 1. Get their current Max Level based on Directs
                $maxLevel = $this->getUnlockedLevels($user);
                
                if ($maxLevel === 0) {
                    continue; 
                }

                // 2. Fetch their entire downline up to their current unlocked level
                $downlines = UserNetwork::where('ancestor_id', $user->id)
                    ->where('level', '<=', $maxLevel)
                    ->get();

                if ($downlines->isEmpty()) {
                    continue;
                }

                $downlineIds = $downlines->pluck('descendant_id')->toArray();

                // 3. Find all ACTIVE investments made by those downline users
                $activeInvestments = Investment::whereIn('user_id', $downlineIds)
                    ->where('status', 'active')
                    ->get();

                if ($activeInvestments->isEmpty()) {
                    continue;
                }

                // 4. Get the IDs of investments this user is ALREADY getting paid for
                $existingInvestmentIds = ReferralCommission::where('user_id', $user->id)
                    ->pluck('investment_id')
                    ->toArray();

                $commissionsToInsert = [];
                $now = now();

                // 5. Sweep through and find the missing ones!
                foreach ($activeInvestments as $investment) {
                    if (in_array($investment->id, $existingInvestmentIds)) {
                        continue; // Already receiving this commission
                    }

                    // Get the exact level of this specific downline user
                    $networkNode = $downlines->where('descendant_id', $investment->user_id)->first();
                    $level = $networkNode->level;
                    
                    $percentage = $this->getLevelPercentage($level);
                    if ($percentage <= 0) continue;

                    // 6. CRITICAL MATH: Sync the expiration date to the INVESTMENT, not "now"
                    $investmentStart = Carbon::parse($investment->created_at)->startOfDay();
                    $investmentEnd = $investmentStart->copy()->addMonths(24)->endOfDay();
                    
                    // If the investment is already older than 24 months, skip it
                    if ($now->isAfter($investmentEnd)) continue; 

                    $totalDays = intval($investmentStart->diffInDays($investmentEnd));
                    
                    $monthlyCommission = ($investment->amount * $percentage) / 100;
                    $totalCommission = $monthlyCommission * 24;
                    $dailyCommission = $totalCommission / $totalDays;

                    $commissionsToInsert[] = [
                        'user_id'       => $user->id,
                        'from_user_id'  => $investment->user_id,
                        'investment_id' => $investment->id,
                        'level'         => $level,
                        'percentage'    => $percentage,
                        'total_amount'  => $totalCommission,
                        'daily_amount'  => $dailyCommission,
                        'paid_amount'   => 0.00,
                        'start_date'    => $now->format('Y-m-d'), // Payout starts TODAY
                        'end_date'      => $investmentEnd->format('Y-m-d'), // Ends exactly when the 24m investment ends
                        'last_paid_at'  => null,
                        'status'        => 'active',
                        'created_at'    => $now, 
                        'updated_at'    => $now,
                    ];
                }

                // 7. Bulk Insert newly discovered commissions
                if (!empty($commissionsToInsert)) {
                    ReferralCommission::insert($commissionsToInsert);
                    $totalCommissionsCreated += count($commissionsToInsert);
                    Log::info("User {$user->id} unlocked " . count($commissionsToInsert) . " new commissions after reaching {$user->total_directs} directs.");
                }
                
                $processedCount++;
            }
        });

        $this->info("Sync Complete. Checked {$processedCount} users and created {$totalCommissionsCreated} missing commission contracts.");
    }

    private function getUnlockedLevels($user): int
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