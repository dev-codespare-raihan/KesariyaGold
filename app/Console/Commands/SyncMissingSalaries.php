<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\SalaryAchievementService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:syncMissingSalaries')]
#[Description('Scans the network and retroactively awards missing salary contracts to eligible users.')]
class SyncMissingSalaries extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(SalaryAchievementService $salaryService)
    {
        $this->info('Starting Retroactive Salary Synchronization...');

        // 1. Fetch unblocked users (ignoring blocked users saves processing time)
        // We use chunkById to prevent memory exhaustion if you have thousands of users
        $totalUsers = User::where('is_blocked', false)->count();
        $this->info("Found {$totalUsers} active users to evaluate.");

        $bar = $this->output->createProgressBar($totalUsers);
        $bar->start();

        $upgradedCount = 0;

        // 2. Safely process users in batches of 200
        User::where('is_blocked', false)->chunkById(200, function ($users) use ($salaryService, $bar, &$upgradedCount) {
            foreach ($users as $user) {
                // Ensure we have a proper User model instance
                if (!$user instanceof User) {
                    $user = User::find($user->id);
                }
                // The service returns true ONLY if a new rank was successfully awarded
                $wasUpgraded = $salaryService->checkRankUpgrades($user);

                if ($wasUpgraded) {
                    $upgradedCount++;
                }

                $bar->advance();
            }
        });

        $bar->finish();
        $this->newLine(2);

        // 3. Final Report
        if ($upgradedCount > 0) {
            $this->info("Success! Retroactively activated/upgraded salary contracts for {$upgradedCount} users.");
        } else {
            $this->info("Scan complete. All eligible users already have their correct salary contracts.");
        }

        return self::SUCCESS;
    }
}
