<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Investment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function BookingManage(){
        try {
            //code...
        } catch (\Throwable $th) {
            //throw $th;
        }
        return view('Basic.Dashboard.BookingManage');
    }

    public function StoreBooking(Request $request){
        $request->validate([
            'amount' => 'required|numeric|in:1000',
            'tranx_id' => 'required|string|max:255|unique:bookings,trnx_id',
            'payment_screenshot' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        try {
            $user = auth()->user();
        
            // Prevent double bookings
            if ($user->booking) {
                return redirect()->route('BookingManage')->with('notify', ['type' => 'error', 'message' => 'You already have an active booking. try to upgrade the existing booking to investment !']);
            }

            // NEW: Prevent booking if they already have an Active Investment!
            $hasActiveInvestment = $user->investments()->where('status', 'active')->exists();
            if ($hasActiveInvestment) {
                return redirect()->route('BookingManage')->with('notify', ['type' => 'error', 'message' => 'You already have an active investment! You do not need a network booking.']);
            }

            $screenshotPath = $request->hasFile('payment_screenshot') 
                ? $request->file('payment_screenshot')->store('proofs/screenshots', 'public') 
                : null;

            Booking::create([
                'user_id' => $user->id,
                'amount' => 1000,
                'status' => 'pending',
                'expires_at' => null,
                'trnx_id' => $request->tranx_id,
                'payment_screenshot' => $screenshotPath,
            ]);
            return redirect()->route('BookingManage')->with('notify', ['type' => 'success', 'message' => 'Booking confirmed! You have 90 days to upgrade.']);
        } catch (\Throwable $th) {
            return redirect()->route('BookingManage')->with('notify', ['type' => 'error', 'message' => 'Server Error !']);
        }
    
    }

    public function UpgradeBookingToInvestment(Request $request){
        $request->validate([
            'payment_amount' => 'required|numeric|min:9000',
            'tranx_id' => 'required|string|max:255|unique:investments,tnx_id',
            'receipt_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'p_screenshot' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = auth()->user();
        $booking = $user->bookings;

        if (!$booking || $booking->status !== 'active') {
            return redirect()->route('BookingManage')->with('notify', ['type' => 'error', 'message' => 'No active booking found.']);
        }

        DB::beginTransaction();

        try {

            $receiptPath = $request->hasFile('receipt_image') 
            ? $request->file('receipt_image')->store('proofs/receipts', 'public') 
            : null;

            $screenshotPath = $request->hasFile('p_screenshot') 
                ? $request->file('p_screenshot')->store('proofs/screenshots', 'public') 
                : null;

            $totalInvestmentAmount = $booking->amount + $request->payment_amount;

            $investment = Investment::create([
                'user_id' => $user->id,
                'amount' => $totalInvestmentAmount,
                'tnx_id' => $request->tranx_id,
                'receipt_image' => $receiptPath,
                'payment_screenshot' => $screenshotPath,
            ]);

            $booking->status = "upgraded";
            $booking->upgraded_investment_id = $investment->invest_id;
            $booking->save();

            DB::commit();
            return redirect()->route('BookingManage')->with('notify', ['type' => 'success', 'message' => 'Account Upgraded! Your ROI and Commissions are now live soon !']);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('BookingManage')->with('notify', ['type' => 'error', 'message' => 'Something went wrong during the upgrade. Please try again.']);
            // return back()->with('error', 'Something went wrong during the upgrade. Please try again.');
        }
    }

    public function UpdateBooking($id){
        $booking = Booking::findOrFail($id);
        $booking->update([
            'status' => 'active'
        ]);
        return "Booking Updated";
    }


}
