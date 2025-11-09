<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Achievment;
use App\Models\Issue;
use App\Models\Tour;
use App\Models\Visit;
use App\Models\Document;

class Branch extends Model
{
    protected $fillable = ['name', 'boss', 'trName'];

    public function users(){
        return $this->hasMany(User::class);
    }

    public function achievments(){
        return $this->hasMany(Achievment::class);
    }
    
    public function issues(){
        return $this->hasMany(Issue::class);
    }
    
    public function tours(){
        return $this->hasMany(Tour::class);
    }
    
    public function visits(){
        return $this->hasMany(Visit::class);
    }
    
    public function docments(){
        return $this->hasMany(Document::class);
    }
    public function penIssues(){
        return $this->hasMany(penIssue::class);
    }
}


