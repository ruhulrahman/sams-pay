<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolePermit extends Model
{
    protected $guarded = ['id'];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
    
    public function permit()
    {
        return $this->belongsTo(Permit::class);
    }
}
