<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryRank extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'target_volume',
        'monthly_income',
        'payout_duration_months',
    ];

    /**
     * A salary rank can belong to many users who have achieved it.
     */
    public function userSalaries()
    {
        return $this->hasMany(UserSalary::class);
    }
}
