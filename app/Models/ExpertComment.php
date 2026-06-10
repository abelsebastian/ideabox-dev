<?php

namespace App\Models;

use App\Traits\AutoFill;
use App\Traits\HashId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;

// use Illuminate\Database\Eloquent\Model;

class ExpertComment extends Model
{
    use HasFactory, HashId, AutoFill;

    protected $fillable = ['application_id', 'expert_id'];

    public function application(){
        return $this->belongsTo('App\Models\Application');
    }

    public function expert(){
        return $this->belongsTo('App\Models\User');
    }
}
