<?php

namespace App\Models;

use App\Traits\AutoFill;
use App\Traits\HashId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;

class Role extends Model
{
    use HasFactory, HashId, AutoFill;

    protected $fillable = ['name', 'type'];
    protected $hidden = ['_id'];
    protected $appends = ['hid'];

    public function users(){
        return $this->hasMany('App\Models\User');
    }

    public function permissions(){
        return $this->belongsToMany('App\Models\Permission');
    }
}
