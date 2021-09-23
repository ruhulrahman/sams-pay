<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentInvitation extends Model{

    protected $guarded=['id'];

    public function uni(){
        return $this->belongsTo('University', 'university_id');
    }
    
}
