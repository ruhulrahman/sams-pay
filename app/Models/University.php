<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\AgentCompany;

class University extends Model
{
    protected $guarded = ['id'];

    public function agent_companies()
    {
      return $this->belongsToMany(AgentCompany::class, 'uni_agent_company', 'uni_id', 'agent_company_id');
    }

    
    public function added_by () {
      return $this->belongsTo(User::class, 'added_by_id', 'id');
    }

    public function updated_by () {
        return $this->belongsTo(User::class, 'updated_by_id', 'id');
    }
}
