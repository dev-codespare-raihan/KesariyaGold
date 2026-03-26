<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SingleInvesetmentOverviewController extends Controller
{
    public function SingleInvesetmentOverview(Request $request){
        try {
            $request->validate([
                'id' => 'required'
            ]);
            $investment = auth()->user()->investments()->findOrFail($request->id);

            // 1. Calculate the Timeline (Days)
            $startDate = Carbon::parse($investment->start_date);
            $endDate = Carbon::parse($investment->end_date);
            
            $totalDays = $startDate->diffInDays($endDate);
            $daysPassed = $startDate->diffInDays(now());
            if ($daysPassed > $totalDays) $daysPassed = $totalDays;
            $daysLeft = $totalDays - $daysPassed;
            $progressPercentage = ($totalDays > 0) ? round(($daysPassed / $totalDays) * 100) : 0;

            // 2. Calculate the ROI (Money)
            $dailyAmount = ($investment->amount * $investment->daily_rate) / 100;
            
            $expectedTotalRoi = $dailyAmount * $totalDays;
            $generatedRoi = $investment->earnings()->sum('amount'); // Actual money paid out
            $remainingRoi = $expectedTotalRoi - $generatedRoi;
            
            if ($remainingRoi < 0) $remainingRoi = 0; // Prevent negative remaining

            $payouts = $investment->earnings()->latest()->paginate(5);

            return view('Basic.Dashboard.SingleInvesetmentOverview',
            ['investment' => $investment, 'expectedTotalRoi'=>$expectedTotalRoi, 
            'generatedRoi'=>$generatedRoi, 'remainingRoi'=>$remainingRoi,
            'totalDays'=>$totalDays, 'daysPassed'=>$daysPassed, 'daysLeft'=>$daysLeft, 
            'progressPercentage'=>$progressPercentage, 'payouts'=>$payouts]);
        } catch (\Throwable $th) {
            return redirect()->route('InvestmentOverview')->with('notify', 
            ['type' => 'error', 'message' => 'Server Error - Loading Investment Details !']);
        }
    }
}
