<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalarySettlement extends Model
{
    use HasFactory;
    protected $table = "salary_settlements";
    protected $fillable = ['user_id', 'reference_id', 'amount', 'status', 'admin_note'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
