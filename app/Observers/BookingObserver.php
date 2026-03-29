<?php

namespace App\Observers;

use App\Models\Booking;

class BookingObserver
{
    public function creating(Booking $booking): void {
        
    }

    public function created(Booking $booking): void
    {
        if ($booking->wasRecentlyCreated && $booking->status === 'active'){
            $booking->expires_at = today()->addDays(90);
        }
    }

    public function updating(Booking $booking): void
    {
        if ($booking->isDirty('status') && $booking->status === 'active') {
            $booking->expires_at = today()->addDays(90);
        }
        if ($booking->isDirty('status') && $booking->status === 'reject') {
            $booking->delete();
        }
    }
    public function updated(Booking $booking): void
    {
        //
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
