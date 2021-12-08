<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentTerritory extends Model
{
    protected $table = 'agent_territories';
    protected $guarded=['id'];
    public $timestamps = false;

    public function university ()
    {
        return $this->belongsTo(University::class, 'uni_id');
    }

    public function territory ()
    {
        return $this->belongsTo(Territory::class);
    }

    public function agent_company ()
    {
        return $this->belongsTo(AgentCompany::class);
    }

    public function created_by()
    {
       return $this->belongsTo(User::class, 'created_by');
    }
}
