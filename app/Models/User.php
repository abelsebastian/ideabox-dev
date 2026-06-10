<?php

namespace App\Models;

use App\Helpers\HashHelper;
use App\Helpers\OtpHelper;
use App\Traits\AutoFill;
use App\Traits\HashId;
use Carbon\Carbon;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HashId, AutoFill;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        '_id',
        'password',
        'remember_token',
        'role_id',
        'created_at',
        'updated_at'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        
    ];

    protected $appends = ['hid', 'role_hid'];

    public function role(){
        return $this->belongsTo('App\Models\Role');
    }

    public function getPermissionsAttribute(){
        $perms = $this->role->permissions->pluck('name');
        return $perms;
    }

    public function getRoleHidAttribute(){
        return HashHelper::HashId('role', $this->role_id);
    }

    public function setRoleHidAttribute($value){
        $this->attributes['role_id'] = HashHelper::DecodeId('role', $value);
    }

    public function sendLoginToken(){
        OtpHelper::createToken($this->email);
    }

    public function loginTokens()
    {
        return $this->hasMany(loginTokens::class, 'email', 'email');
    }

    public function saveUidDetails($details, $uid){
        $this->uid = $uid;
        $this->uid_status = "startup";
        $this->phone = $details['phone'] ?? "";
        $this->startup_name = $details['name'];
        $this->website = $details['website'];
        $this->linkedin = $details['linkedin'];
        $this->year_of_registration = Carbon::parse($details['incorp_date']);
        $this->save();
    }

    public function getYearOfRegistrationAttribute($value){
        return Carbon::parse($value)->toDateString();
    }
}
