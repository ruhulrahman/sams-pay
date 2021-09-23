<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\University;

class AgentInvitation extends Model{

    protected $guarded=['id'];

    public function uni(){
        return $this->belongsTo(University::class, 'university_id');
    }

    public function agent_company(){
        return $this->belongsTo(AgentCompany::class, 'agent_company_id');
    }
    
}
