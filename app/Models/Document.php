<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;

class Document extends Model
{
    protected $fillable = [
        'name',
        'path',
        'branch_id',
    ];
    public function branch(){
        return $this->belongsTo(Branch::class);
    }
}
