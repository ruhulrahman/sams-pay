<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

use Laravel\Sanctum\HasApiTokens;

use App\Models\University;
use App\Models\AgentCompany;


class User extends Authenticatable{

    use Notifiable, HasApiTokens, SoftDeletes;

    protected $guarded=['id'];

    /* protected $fillable = [
        'name', 'email', 'password',
    ]; */

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function university()
    {
        return $this->belongsTo(University::class, 'institute_id');
    }

    public function agent()
    {
        return $this->belongsTo(AgentCompany::class, 'institute_id');
    }

    public function user_role()
    {
        return $this->hasOne(UserRole::class);
    }

    public function user_permissions(){

        return $this->hasMany(UserPermission::class);
        
    }

}
