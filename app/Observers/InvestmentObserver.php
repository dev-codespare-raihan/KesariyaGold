<?php

namespace App\Observers;

use App\Models\Investment;
use App\Models\UserNetwork;
use App\Services\ReferralCommissionService;
use App\Services\SalaryAchievementService;
use Illuminate\Support\Facades\Log;
use App\Mail\InvestmentNotificationMail;
use Illuminate\Support\Facades\Mail;

class InvestmentObserver
{
    /**
     * Fired BEFORE the investment is saved to the database.
     */
    public function creating(Investment $investment): void
    {
        $investment->invest_id = self::generateUniqueInvestId();

        // If an admin manually creates an already 'active' investment
        if ($investment->status === 'active') {
            $this->activateInvestment($investment);
        }
    }

    /**
     * Fired AFTER the investment is saved to the database.
     */
    public function created(Investment $investment): void
    {
        if ($investment->status === 'active') {
            $this->triggerCommissionsAndSalaries($investment);
        }

        // PRODUCTION FIX: Moved email dispatch from 'creating' to 'created'
        // Models cannot be serialized for email queues until they have a valid database ID.
        if (in_array($investment->status, ['pending', 'active']) && $investment->user?->email) {
            Mail::to($investment->user->email)->queue(
                new InvestmentNotificationMail($investment->user, $investment, $investment->status)
            );
        }
    }

    /**
     * Fired BEFORE an existing investment is updated.
     */
    public function updating(Investment $investment): void
    {
        if ($investment->isDirty('status') && $investment->status === 'active') {
            $this->activateInvestment($investment);
        }
    }

    /**
     * Fired AFTER an existing investment is updated.
     */
    public function updated(Investment $investment): void
    {
        if ($investment->wasChanged('status') && $investment->status === 'active') {
            $this->triggerCommissionsAndSalaries($investment);
        }

        if ($investment->wasChanged('status') && in_array($investment->status, ['active', 'completed', 'reject', 'stop'])) {
            if ($investment->user?->email) {
                Mail::to($investment->user->email)->queue(
                    new InvestmentNotificationMail($investment->user, $investment, $investment->status)
                );
            }
        }
    }

    /**
     * ==========================================
     * HELPER METHODS
     * ==========================================
     */

    /**
     * Centralized logic to map config values to the investment model.
     * Prevents code duplication between creating() and updating().
     */
    private function activateInvestment(Investment $investment): void
    {
        $plan = self::getPlan((float) $investment->amount);

        $investment->monthly_rate = $plan['monthly_rate'];
        $investment->daily_rate   = $plan['daily_rate'];
        $investment->start_date   = now();
        $investment->end_date     = now()->addMonths($plan['duration_months']); // Now dynamically pulls from config
    }

    private function triggerCommissionsAndSalaries(Investment $investment): void
    {
        Log::info("Triggering Commissions & Salaries for Investment: {$investment->invest_id}");

        $salaryService = app(SalaryAchievementService::class);
        $referral_commission_service = app(ReferralCommissionService::class);

        $referral_commission_service->generateReferral($investment->user, $investment);

        // Fetch uplines to check for Salary Rank Upgrades
        $uplines = UserNetwork::with('ancestor')
            ->where('descendant_id', $investment->user_id)
            ->get();

        foreach ($uplines as $upline) {
            if ($upline->ancestor && !$upline->ancestor->is_blocked) {
                $salaryService->checkRankUpgrades($upline->ancestor);
            }
        }
    }

    /**
     * Safely reads the dynamic config file.
     */
    public static function getPlan(float $amount): array
    {
        // 1. Fetch plans from config/investment.php
        $plans = config('investment.plans');

        if (empty($plans)) {
            throw new \RuntimeException("CRITICAL ERROR: Investment config is missing or cached. Run 'php artisan config:clear'");
        }

        // 2. Sort to ensure we always evaluate the lowest tiers first
        usort($plans, function ($a, $b) {
            return $a['min'] <=> $b['min'];
        });

        // 3. Find matching tier
        foreach ($plans as $plan) {
            $max = $plan['max'];
            if ($amount >= $plan['min'] && ($max === null || $amount <= $max)) {
                return [
                    'monthly_rate'    => $plan['monthly_rate'],
                    'daily_rate'      => round($plan['monthly_rate'] / 30, 8),
                    'duration_months' => $plan['duration_months'],
                ];
            }
        }

        throw new \RuntimeException("No valid investment plan found for amount ₹{$amount}");
    }

    private static function generateUniqueInvestId(): string
    {
        do {
            $investId = 'INV-' . now()->format('Ymd') . '-' . random_int(10000, 99999);
        } while (Investment::where('invest_id', $investId)->exists());

        return $investId;
    }
}
