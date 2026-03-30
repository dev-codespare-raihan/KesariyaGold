<?php

namespace App\Observers;

use App\Models\Booking;
use App\Mail\BookingNotificationMail;
use Illuminate\Support\Facades\Mail;

class BookingObserver
{
    public function creating(Booking $booking): void {
        // If an admin manually creates an 'active' booking from the start
        if ($booking->status === 'active') {
            $booking->expires_at = today()->addDays(90);
        }
    }

    public function created(Booking $booking): void
    {
        if ($booking->status === 'pending') {
            Mail::to($booking->user->email)->send(new BookingNotificationMail($booking->user, $booking, 'pending'));
        }
        
        if ($booking->status === 'active') {
            Mail::to($booking->user->email)->send(new BookingNotificationMail($booking->user, $booking, 'active'));
        }
    }

    public function updating(Booking $booking): void
    {
        if ($booking->isDirty('status') && $booking->status === 'active') {
            $booking->expires_at = today()->addDays(90);
        }
        if ($booking->isDirty('status') && $booking->status === 'reject') {
            Mail::to($booking->user->email)->send(new BookingNotificationMail($booking->user, $booking, 'reject'));
            $booking->delete();
        }
    }
    public function updated(Booking $booking): void
    {
        if ($booking->wasChanged('status')) {
            
            $status = $booking->status;

            // Trigger the correct email based on the new status
            if (in_array($status, ['active', 'upgraded', 'expired'])) {
                Mail::to($booking->user->email)->send(new BookingNotificationMail($booking->user, $booking, $status));
            }
        }
    }

    public function deleted(Booking $booking): void
    {
        //
    }

    public function restored(Booking $booking): void
    {
        //
    }

    public function forceDeleted(Booking $booking): void
    {
        //
    }
}
