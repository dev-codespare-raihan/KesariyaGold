<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserNetwork extends Model
{
    use HasFactory;
    protected $table = "user_networks";
    protected $fillable = [
        'ancestor_id',
        'descendant_id',
        'level'
    ];

    public function ancestor()
    {
        // A network node belongs to the User who is the 'ancestor' (the upline)
        return $this->belongsTo(User::class, 'ancestor_id', 'id');
    }

    public function descendant()
    {
        return $this->belongsTo(User::class, 'descendant_id');
    }
}
