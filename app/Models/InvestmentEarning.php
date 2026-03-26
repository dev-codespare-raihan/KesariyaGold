<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestmentEarning extends Model
{
    use HasFactory;
    protected $table = "investment_earnings";
    protected $fillable= [
        'investment_id',
        'user_id',
        'amount',
        'date',
    ];

    /**
     * Get the specific investment this earning came from.
    */
    public function investment()
    {
        return $this->belongsTo(Investment::class);
    }

    /**
     * Get the user who received this earning.
    */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
