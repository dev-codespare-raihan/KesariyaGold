<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    use HasFactory;
    protected $table = "withdrawals";
    protected $fillable = [
        'user_id',
        'investment_amount',
        'commission_amount',
        'salary_amount',
        'gross_amount',
        'admin_fee',
        'net_payable',
        'status',
    ];

    // Ensure money columns are cast to floats/decimals so you can do math on them
    protected $casts = [
        'gross_amount' => 'decimal:2',
        'admin_fee'    => 'decimal:2',
        'net_payable'  => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
