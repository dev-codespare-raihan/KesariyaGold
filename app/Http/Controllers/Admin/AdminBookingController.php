<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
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

        // We keep the record but mark it rejected. 
        // You could also delete the images here to save server space using Storage::disk('public')->delete()
        $booking->update([
            'status' => 'reject'
        ]);

        return redirect()->route('Admin.AdminDisplayPendingBookings')->with('notify', ['type'=>'error', 'message'=>'Booking Has Been Rejected and Removed']);

    }
}
