<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model{

    protected $guarded = ['id'];

    public function log_type(){
        return $this->belongsTo(Status::class, 'log_type_id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'creator_id');
    }

}
