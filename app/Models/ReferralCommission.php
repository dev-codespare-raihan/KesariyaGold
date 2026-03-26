<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferralCommission extends Model
{
    use HasFactory;
    protected $table = "referral_commissions";
    protected $fillable = [
        'user_id',
        'from_user_id',
        'investment_id',
        'level',
        'percentage',
        'total_amount',
        'daily_amount',
        'start_date',
        'end_date',
        'status'
    ];

    public function investment(){
        return $this->belongsTo(Investment::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    /**
     * Get the downline user who generated this commission.
     */
    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }
}
