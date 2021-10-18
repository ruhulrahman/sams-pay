<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\AgentCompany;

class AgentStudentList extends Model{

    protected $table = 'agent_student_lists';
    protected $guarded=['id'];

    public function agent_company()
    {
      return $this->belongsTo(AgentCompany::class, 'agent_company_id','id');
    }
      
    public function added_by()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
    
    // public function agent_companies()
    // {
    //   return $this->hasMany(AgentCompany::class);
    // }
}
