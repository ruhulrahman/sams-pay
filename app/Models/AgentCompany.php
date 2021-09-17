<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\University;

class AgentCompany extends Model
{
    protected $guarded = ['id'];
 
    public function country()
    {
       return $this->belongsTo(Country::class, 'country_id', 'id');
    }
 
    public function supervisor()
    {
       return $this->belongsTo(RegionalSupervisorSetting::class, 'supervisor_id', 'id');
    }
    public function agent_universities()
    {
      return $this->belongsToMany(University::class, 'uni_agent_company', 'agent_company_id', 'uni_id');
    }
    public function agent_code(){

    }
}
