<?php

namespace App\models;

use App\Models\AgentCompany;
use App\Models\University;
use Illuminate\Database\Eloquent\Model;

class AgentAgreementHistory extends Model
{
    
    protected $guarded=['id'];

    public function user(){
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function agent(){
        return $this->belongsTo(AgentCompany::class, 'agent_id');
    }

    public function university(){
        return $this->belongsTo(University::class, 'uni_id');
    }
}
