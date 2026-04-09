<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryTransaction extends Model
{
    use HasFactory;
    protected $table = "salary_transactions";
    protected $fillable = [
        'user_id',
        'user_salary_id',
        'tnx_id',
        'amount',
        'description',
        'status',
    ];

    /**
     * Get the user that owns the transaction.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the specific salary contract this transaction belongs to.
     */
    public function userSalary()
    {
        return $this->belongsTo(UserSalary::class);
    }
}
