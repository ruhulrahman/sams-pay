<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\AgentCompany;

class University extends Model
{
    protected $guarded = ['id'];

    public function agent_companies()
    {
      return $this->belongsToMany(AgentCompany::class, 'uni_agent_company', 'uni_id', 'ageny_company_id');
    }
}
