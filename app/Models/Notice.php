<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    use HasFactory;
    protected $table = "notices";
    protected $fillable = ['title', 'content', 'status', 'expires_at'];
    protected $casts = [
        'expires_at' => 'datetime',
    ];
}
