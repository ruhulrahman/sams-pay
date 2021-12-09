<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permit extends Model
{
    protected $guarded = ['id'];

    public function type()
    {
        return $this->belongsTo(Status::class, 'type_id');
    }

    public function user_type()
    {
        return $this->belongsTo(Status::class, 'user_type_id');
    }

    public function parent()
    {
        return $this->belongsTo(Permit::class, 'parent_id');
    }

    public function parents() {
        return $this->belongsToOne(Permit::class, 'parent_id');
    }

    public function childs()
    {
        return $this->hasMany(Permit::class, 'parent_id');
    }
}
