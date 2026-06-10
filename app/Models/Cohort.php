<?php

namespace App\Models;

use App\Traits\AutoFill;
use App\Traits\HashId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;

// use Illuminate\Database\Eloquent\Model;

class Cohort extends Model
{
    use HasFactory, AutoFill, HashId;

    public function applications(){
        return $this->hasMany('App\Models\Application');
    }
}
