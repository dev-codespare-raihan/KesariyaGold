<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSalary extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'salary_rank_id',
        'months_paid',
        'next_payout_date',
        'status', // 'active', 'completed', 'upgraded'
    ];

    // Cast the dates so Carbon works perfectly in our Cron checks
    protected $casts = [
        'next_payout_date' => 'date',
    ];

    /**
     * Get the user who owns this salary record.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the specific rank details tied to this record.
     */
    public function salaryRank()
    {
        return $this->belongsTo(SalaryRank::class);
    }

    /**
     * Get the transactions associated with this specific salary contract.
     */
    public function salaryTransactions()
    {
        return $this->hasMany(SalaryTransaction::class)->orderBy('created_at', 'desc');
    }
}
