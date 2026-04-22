<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestmentRemark extends Model
{
    use HasFactory;
    protected $table = "investment_remarks";
    protected $fillable = ['investment_id', 'remark'];
    public function investment()
    {
        return $this->belongsTo(Investment::class);
    }
}
