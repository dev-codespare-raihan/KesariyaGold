<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $table = 'accounts';
    protected $fillable = [
        'user_id', 
        'bank_name', 
        'account_holder_name', 
        'account_number', 
        'ifsc_code', 
        'crypto_wallet_address'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
