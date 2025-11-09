<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;
class penIssue extends Model
{
    protected $fillable = [
        
        'date',
        'description',
        'branch_id',
    ];
    public function branch(){
        return $this->belongsTo(Branch::class);
    }
}
