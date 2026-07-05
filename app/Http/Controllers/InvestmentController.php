<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Investment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Services\ReferralCommissionService;

class InvestmentController extends Controller
{
    public function CreateInvestment(){
        return view('Basic.Dashboard.CreateInvestment');
    }

    public function InvestmentOverview(){
        try {
            $user = Auth::user();
            // Use Investment model queries instead of a missing investments() relation on User
            $totalAllInvestment = Investment::where('user_id', $user->id)->where('status', 'active')->sum('amount');
            $allInvestments = Investment::where('user_id', $user->id)->latest()->paginate(5);
            $totalInvestmentWalletIncome = $user->investment_wallet->locked_balance;
            return view('Basic.Dashboard.InvestmentOverview', ['totalAllInvestment'=>$totalAllInvestment, 
            'allInvestments'=>$allInvestments, 'totalInvestmentWalletIncome'=>$totalInvestmentWalletIncome]);
        } catch (\Throwable $th) {
            $totalAllInvestment = 0;
            $totalInvestmentWalletIncome = 0;
            $allInvestments = collect([]);
            return view('Basic.Dashboard.InvestmentOverview', ['totalAllInvestment'=>$totalAllInvestment, 
            'allInvestments'=>$allInvestments, 'totalInvestmentWalletIncome'=>$totalInvestmentWalletIncome])->with('notify', ['type' => 'error', 'message' => 'Server Error - We had trouble loading your history. Please try again !']);
        }
    }

    public function StoreInvestment(Request $request){
        $request->validate([
            'amount' => 'required|numeric|min:10000',
            'tranx_id' => 'required|string',
            'receipt_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'payment_screenshot' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);


        DB::beginTransaction();

        try {
            $user = Auth::user();

            $activeBooking = Booking::where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

            if ($activeBooking) {
                return redirect()->route('CreateInvestment')
                ->with('notify',['type'=>'error', 'message'=>'You have an active Booking! Please upgrade your booking to a full Investment.']);
            }

            $receiptPath = $request->hasFile('receipt_image') 
            ? $request->file('receipt_image')->store('proofs/receipts', 'public') 
            : null;

            $screenshotPath = $request->hasFile('payment_screenshot') 
                ? $request->file('payment_screenshot')->store('proofs/screenshots', 'public') 
                : null;

            $investment = Investment::create([
                'user_id' => $user->id,
                'amount' => $request->amount,
                'tnx_id' => $request->tranx_id,
                'receipt_image' => $receiptPath,
                'payment_screenshot' => $screenshotPath,
            ]);
            
            // $referral_commission_service = app(ReferralCommissionService::class);
            // $referral_commission_service->generateReferral($user, $investment);
            // $this->generateReferral($user, $investment);
            DB::commit();
            return redirect()->route('CreateInvestment')->with('notify', ['type' => 'success', 'message' => 'New Investment Created !']);
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->route('CreateInvestment')->with('notify', ['type' => 'error', 'message' => 'Server Error - Investment Not Create !']);
        }

    }

    public function updateInvestmentStatus($id){
        $data = Investment::find($id);
        $data->status = "active";
        $data->save();
        echo "Investment Updated";
    }

    /*
    private function generateReferral(User $user, Investment $investment): void{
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
        
        // Calculate exact calendar days (usually 730 or 731) to prevent rounding errors
        $totalDays = intval($startDate->diffInDays($endDate)); 
        
        // 3. Array to hold bulk insert data
        $commissionsToInsert = [];

        foreach ($uplines as $node) {
            // Access the eager-loaded relationship
            $parent = $node->ancestor;

            if (!$parent) {
                continue;
            }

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
            // Monthly amount (e.g., $1000 * 1.5% = $15/month)
            $monthlyCommission = ($investment->amount * $monthlyPercentage) / 100;
            
            // Total amount over 24 months (e.g., $15 * 24 = $360)
            $totalCommission = $monthlyCommission * 24;
            
            // Daily amount spread evenly over exact calendar days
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
                
                // NEW: Default columns required for bulk insert
                'paid_amount'   => 0.00,
                'start_date'    => $startDate->format('Y-m-d'),
                'end_date'      => $endDate->format('Y-m-d'),
                'last_paid_at'  => null,
                'status'        => 'active',
                
                // Note: bulk insert() requires manual timestamps
                'created_at'    => $now, 
                'updated_at'    => $now,
            ];
        }

        // 6. Bulk insert all up to 24 records in ONE single, lightning-fast query
        if (!empty($commissionsToInsert)) {
            ReferralCommission::insert($commissionsToInsert);
        }
    }

    private function getUnlockedLevels($user){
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

    private function getLevelPercentage($level){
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
    */
}
