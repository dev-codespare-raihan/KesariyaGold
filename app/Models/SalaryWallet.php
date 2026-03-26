<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryWallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'balance',
        'total_earned',
    ];

    /**
     * Get the user who owns this wallet.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
