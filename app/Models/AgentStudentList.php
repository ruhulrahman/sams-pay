<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\AgentCompany;

class AgentStudentList extends Model{

    protected $table = 'agent_student_lists';
    protected $guarded=['id'];

    public function agent_company()
    {
      return $this->belongsToMany(AgentCompany::class, 'id', 'agent_company_id');
    }
}
