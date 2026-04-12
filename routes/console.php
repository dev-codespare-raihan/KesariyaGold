<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Artisan::command('inspire', function () {
//     $this->comment(Inspiring::quote());
// })->purpose('Display an inspiring quote');

Schedule::command('app:processDailyRoi')->dailyAt('01:00');
Schedule::command('app:syncMissingReferral')->dailyAt('01:30');
Schedule::command('app:processReferralCommissions')->dailyAt('02:00');
Schedule::command('app:SalarySettlements')->dailyAt('03:00');