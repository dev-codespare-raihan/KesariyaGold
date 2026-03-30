<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Investment;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    public function AdminDisplayAllBookings(){
        // Eager load the 'user' relationship to prevent N+1 query lag
        $bookings = Booking::with('user')->latest()->paginate(20);
        return view('Admin.AdminDashboard.AdminAllBookings', ['bookings'=>$bookings]);
    }

    public function AdminDisplayPendingBookings()
    {
        $bookings = Booking::with('user')->where('status', 'pending')->latest()->paginate(20);
        return view('Admin.AdminDashboard.AdminPendingBookings', compact('bookings'));
    }

    public function PendingBookingApprove(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return redirect()->route('Admin.AdminDisplayPendingBookings')->with('notify',['type'=>'error', 'message'=>'Only pending bookings can be approved.']);
        }
        DB::beginTransaction();
        try {
            $booking->update([
                'status' => 'active',
            ]);
            DB::commit();
            return redirect()->route('Admin.AdminDisplayAllBookings')->with('notify',['type'=>'success', 'message'=>"Booking for {$booking->user->name} approved successfully!"]);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('Admin.AdminDisplayPendingBookings')->with('notify',['type'=>'error', 'message'=>'Server error during approval.']);
        }
    }

    public function PendingBookingReject(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return redirect()->route('Admin.AdminDisplayPendingBookings')->with('notify', ['type'=>'error', 'message'=>'Only pending bookings can be rejected.']);
        }
        $booking->update([
            'status' => 'reject'
        ]);
        return redirect()->route('Admin.AdminDisplayPendingBookings')->with('notify', ['type'=>'error', 'message'=>'Booking Has Been Rejected and Removed']);
    }

    public function AdminCreateNewBooking(Request $request){
        $eligibleUsers = User::whereDoesntHave('bookings', function ($q) {
            $q->whereIn('status', ['active', 'pending', 'upgraded']);
        })->whereDoesntHave('investments', function ($q) {
            $q->where('status', 'active');
        })->get(['id', 'name', 'referral_code']);

        return view('Admin.AdminDashboard.AdminNewBooking', compact('eligibleUsers'));
    }

    public function AdminNewBookingStore(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|in:1000',
            'tranx_id' => 'nullable|string|max:255', // Optional for admin cash payments
        ]);

        Booking::create([
            'user_id' => $request->user_id,
            'amount' => $request->amount,
            'status' => 'active',
            'trnx_id' => $request->tranx_id ?? 'ADMIN-MANUAL-' . strtoupper(uniqid()),
            // Set image paths to null or a placeholder since it was a manual entry
            'payment_screenshot' => null,
        ]);

        return redirect()->route('Admin.AdminCreateNewBooking')->with('notify',['type'=>'success', 'message'=>'Custom Booking created and activated instantly.']);
    }

    public function AdminBookingUpgrade()
    {
        $eligibleUsers = User::whereHas('bookings', function ($q) {
            $q->where('status', 'active');
        })->get(['id', 'name', 'email', 'referral_code']);

        return view('Admin.AdminDashboard.AdminBookingUpgrade', compact('eligibleUsers'));
    }

    public function AdminBookingUpgradeProcess(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:9000', // Set to your minimum gold package amount
            'tranx_id' => 'nullable|string|max:255',
        ]);

        $user = User::findOrFail($request->user_id);
        
        // Find their active booking so we can kill the 90-day timer
        $booking = Booking::where('user_id', $user->id)->where('status', 'active')->firstOrFail();

        DB::beginTransaction();
        try {
            $investment = Investment::create([
                'user_id' => $user->id,
                'amount' => $request->amount,
                'tnx_id' => $request->tranx_id ?? 'ADMIN-UPG-' . strtoupper(uniqid()),
                'receipt_image' => null, 
                'payment_screenshot' => null,
                'status' => 'active', 
            ]);

            $booking->update([
                'status' => 'upgraded',
                'upgraded_investment_id' => $investment->invest_id,
            ]);

            DB::commit();

            return redirect()->route('Admin.AdminBookingUpgrade')
                             ->with('notify',['type'=>'success', 'message'=>"Success! {$user->name}'s booking was upgraded to a ₹" . number_format($request->amount, 0) . " investment."]);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('notify',['type'=>'error', 'message'=>'Server error during upgrade. Please try again.']);
        }
    }
}