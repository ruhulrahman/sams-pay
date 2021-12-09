<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

use App\Models\University;
use App\Models\AgentCompany;

class User extends Authenticatable
{
    use Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

    protected $guarded=['id'];

    /* protected $fillable = [
        'name', 'email', 'password',
    ]; */

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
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

    public function user_permissions()
    {
        return $this->hasMany(UserPermission::class);
    }

}
