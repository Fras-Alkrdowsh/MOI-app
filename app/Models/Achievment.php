<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;
class Achievment extends Model
{
    protected $fillable = [
       
        'date',
        'branch_id',
        'description',
    ];
    public function branch(){
        return $this->belongsTo(Branch::class);
    }
}
