<?php

namespace App\Console\Commands;

use App\Models\SalaryWallet;
use App\Models\UserSalary;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;


#[Signature('app:processSalary')]
#[Description('Disburses monthly salaries to qualified ranks')]
class ProcessMonthlySalaries extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Processing Monthly Salaries...');

        UserSalary::with('salaryRank')
            ->where('status', 'active')
            ->whereDate('next_payout_date', '<=', today())
            ->whereHas('user', function ($query) {
                $query->where('is_blocked', false)
                    ->where(function ($q) {
                    $q->whereHas('investments', fn($inv) => $inv->where('status', 'active'))
                    ->orWhereHas('bookings', fn($book) => $book->where('status', 'active'));
                });
            })
            ->chunkById(200, function ($salaries) {
                
                DB::beginTransaction();
                try {
                    foreach ($salaries as $salary) {
                        $amount = $salary->salaryRank->monthly_income;

                        // 1. Add to Wallet safely using DB::raw
                        $wallet = SalaryWallet::firstOrCreate(
                            ['user_id' => $salary->user_id],
                            ['balance' => 0, 'total_earned' => 0]
                        );

                        SalaryWallet::where('id', $wallet->id)->update([
                            'balance' => DB::raw("balance + {$amount}"),
                            'total_earned' => DB::raw("total_earned + {$amount}"),
                        ]);

                        // 2. Log Transaction
                        // CommissionEarning::create([
                        //     'user_id' => $salary->user_id,
                        //     'amount' => $amount,
                        //     'type' => 'credit',
                        //     'source' => 'monthly_salary',
                        //     'reference_id' => $salary->id,
                        // ]);

                        // 3. Update 12 Month Clock
                        $newMonthsPaid = $salary->months_paid + 1;
                        $maxMonths = $salary->salaryRank->payout_duration_months;

                        UserSalary::where('id', $salary->id)->update([
                            'months_paid' => $newMonthsPaid,
                            'next_payout_date' => $newMonthsPaid >= $maxMonths ? null : today()->addMonth(),
                            'status' => $newMonthsPaid >= $maxMonths ? 'completed' : 'active',
                        ]);
                    }
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    $this->error("Payout Failed: " . $e->getMessage());
                }
            });

        $this->info('Salaries disbursed successfully!');
    }
}
