<?php

namespace App\Models;

use App\Traits\AutoFill;
use App\Traits\HashId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;

class Milestone extends Model
{
    use HasFactory, HashId, AutoFill;

    public function application(){
        return $this->belongsTo('App\Models\Application');
    }
    
}
