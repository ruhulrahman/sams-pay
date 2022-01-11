<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecruitmentMarket extends Model
{
    protected $guarded = ['id'];
    
    public function university (){
        return $this->belongsTo(University::class, 'uni_id');
    }
    
    public function country (){
        return $this->belongsTo(Country::class, 'country_id');
    }
    
    public function territory (){
        return $this->belongsTo(Country::class, 'territory_id');
    }
    
    public function agent_company (){
        return $this->belongsTo(AgentCompany::class, 'agent_company_id');
    }

    public function created_by(){
       return $this->belongsTo(User::class, 'created_by');
    } 
}
