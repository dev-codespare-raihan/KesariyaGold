<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $table = "bookings";
    protected $fillable = ['user_id', 'amount', 'trnx_id', 'status', 'expires_at', 'upgraded_investment_id', 'payment_screenshot'];

    protected static function booted(): void
    {

        static::updating(function (Booking $booking) {
            if ($booking->isDirty('status') && $booking->status === 'active') {
                $booking->expires_at = today()->addDays(90);
            }
        });
    }

    public function user() { return $this->belongsTo(User::class); }
}
