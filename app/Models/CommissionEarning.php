<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommissionEarning extends Model
{
    use HasFactory;
    protected $table = "commission_earnings";

    protected $fillable = [
        'user_id',
        'amount',
        'type',
        'source',
        'reference_id',
    ];

    /**
     * Get the user who received this earning.
     * (1-to-Many Relationship Inverse)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
