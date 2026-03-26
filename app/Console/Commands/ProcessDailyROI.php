<?php

namespace App\Console\Commands;

use App\Models\Investment;
use App\Models\InvestmentEarning;
use App\Models\InvestmentWallet;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('app:processDailyRoi')]
#[Description('Calculate and distribute daily ROI for all active investments')]
class ProcessDailyROI extends Command
{
    // The command you will type in the terminal or cron to run this
    public function handle()
    {
        $this->info('Starting Daily ROI Processing...');
        Investment::where('status', 'active')
        ->whereDate('end_date', '<', today())
        ->update(['status' => 'completed']);
        
        Investment::where('status', 'active')
        // 2. NEW: Only fetch commissions if the receiving user is NOT blocked
        ->whereHas('user', function ($query) {
            $query->where('is_blocked', false);
        })
        ->chunkById(500, function ($investments) {
            DB::beginTransaction();
            try {
                foreach ($investments as $inv) {
                    $alreadyPaid = InvestmentEarning::where('investment_id', $inv->id)
                    ->whereDate('date', today())
                    ->exists();

                    if ($alreadyPaid) {
                        continue;
                    }

                    $daily = ($inv->amount * $inv->daily_rate) / 100;

                    InvestmentEarning::create([
                        'investment_id' => $inv->id,
                        'user_id'       => $inv->user_id,
                        'amount'        => $daily,
                        'date'          => today(),
                    ]);

                    InvestmentWallet::where('user_id', $inv->user_id)->incrementEach([
                        'balance' => $daily,
                        'locked_balance' => $daily,
                    ]);
                }

                DB::commit();

            } catch (\Exception $e) {
                DB::rollBack();
                $this->error("Chunk failed. Check logs.");
            }
        });

        $this->info('Daily ROI processing completed safely!');
    }
}
