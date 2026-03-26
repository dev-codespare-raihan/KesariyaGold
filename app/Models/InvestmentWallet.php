<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestmentWallet extends Model
{
    use HasFactory;
    protected $table = "investment_wallets";
    protected $fillable = [
        'user_id',
        'balance',
        'locked_balance'
    ];

    protected static function booted()
    {
        static::updating(function ($wallet) {
            if ($wallet->isDirty('balance')) {
                $newBalance = $wallet->balance;
                $oldBalance = $wallet->getOriginal('balance');
                $difference = $newBalance - $oldBalance;
                if ($difference > 0) {
                    $wallet->locked_balance += $difference;
                }
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
