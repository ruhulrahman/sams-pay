<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{

    protected $guarded = ['id'];

    public function group()
    {
        return $this->belongsTo('App\Models\StatusGroup', 'status_group_id');
    }

    public function roles()
    {
        return $this->hasMany(Role::class, 'user_type_id');
    }
}
