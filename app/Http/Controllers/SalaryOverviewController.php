<?php

namespace App\Http\Controllers;

use App\Models\Investment;
use App\Models\SalaryRank;
use App\Models\UserNetwork;
use App\Models\UserSalary;
use Illuminate\Http\Request;

class SalaryOverviewController extends Controller
{
    public function SalaryOverview(){
        $user = auth()->user();

        // 1. Get Current Rank Data
        $currentSalary = UserSalary::with('salaryRank')
            ->where('user_id', $user->id)
            ->whereIn('status', ['active', 'upgraded'])
            ->orderByDesc('id')
            ->first();
            
        $currentRank = $currentSalary ? $currentSalary->salaryRank : null;
        $currentTarget = $currentRank ? $currentRank->target_volume : 0;

        // 2. Find the NEXT Rank to achieve
        $nextRank = SalaryRank::where('target_volume', '>', $currentTarget)
            ->orderBy('target_volume', 'asc')
            ->first();

        // 3. Calculate Real Leg Volumes
        $directLegs = UserNetwork::where('ancestor_id', $user->id)
            ->where('level', 1)
            ->pluck('descendant_id')
            ->toArray();

        $legVolumes = [];
        foreach ($directLegs as $legUserId) {
            $teamIds = UserNetwork::where('ancestor_id', $legUserId)
                ->pluck('descendant_id')
                ->push($legUserId)
                ->toArray();

            $volume = Investment::whereIn('user_id', $teamIds)
                ->where('status', 'active')
                ->sum('amount');

            if ($volume > 0) {
                $legVolumes[] = $volume;
            }
        }

        // Sort Highest to Lowest
        rsort($legVolumes);
        $powerLegVolume = $legVolumes[0] ?? 0;
        $weakerLegsVolume = array_sum(array_slice($legVolumes, 1));

        // 4. Calculate VALID Volumes based on the Next Rank's 60:40 rule
        $targetVolume = $nextRank ? $nextRank->target_volume : 0;
        $maxPowerAllowed = $targetVolume * 0.60;
        $maxWeakerRequired = $targetVolume * 0.40;

        $validPowerLeg = min($powerLegVolume, $maxPowerAllowed);
        $validWeakerLegs = min($weakerLegsVolume, $maxWeakerRequired);
        
        $totalValidVolume = $validPowerLeg + $validWeakerLegs;
        
        $progressPercentage = $targetVolume > 0 
            ? min(100, ($totalValidVolume / $targetVolume) * 100) 
            : 100;

        return view('Basic.Dashboard.SalaryOverview', compact(
            'currentRank', 'nextRank',
            'powerLegVolume', 'weakerLegsVolume', 
            'maxPowerAllowed', 'maxWeakerRequired',
            'validPowerLeg', 'validWeakerLegs',
            'totalValidVolume', 'targetVolume', 'progressPercentage'
        ));
    }

    /**
     * Display the user's salary history and transaction ledger.
     */
    public function SalaryContracts()
    {
        // Eager load the rank details and the transaction history
        $salaries = UserSalary::with(['salaryRank', 'salaryTransactions'])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc') // Show the newest (active) at the top
            ->get();

        return view('Basic.Dashboard.SalaryContracts', compact('salaries'));
    }
}
