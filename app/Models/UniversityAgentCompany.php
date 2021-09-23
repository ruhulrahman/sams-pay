<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniversityAgentCompany extends Model
{
    protected $table = 'uni_agent_company';
    protected $guarded = ['id'];
    public $timestamps = false;
        
    public function university()
    {
        return $this->belongsTo(University::class, 'uni_id');
    }
}
