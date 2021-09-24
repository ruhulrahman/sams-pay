<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentCompanyProfile extends Model
{
    protected $guarded = ['id'];

    public function agent_company ()
    {
        return $this->belongsTo(AgentCompany::class);
    }
}
