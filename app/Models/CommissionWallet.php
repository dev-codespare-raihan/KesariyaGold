<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommissionWallet extends Model
{
    use HasFactory;
    protected $table = "commission_wallets";

    protected $fillable = [
        'user_id',
        'balance',
        'locked_balance',
    ];

    /**
     * Get the user that owns this commission wallet.
     * (1-to-1 Relationship)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
