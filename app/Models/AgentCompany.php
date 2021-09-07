<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentCompany extends Model
{
    protected $guarded = ['id'];
 
    public function country()
    {
       return $this->belongsTo(Country::class, 'country_id', 'id');
    }
 
    public function supervisor()
    {
       return $this->belongsTo(RegionalSupervisorSetting::class, 'supervisor_id', 'id')->user();
    }
}
