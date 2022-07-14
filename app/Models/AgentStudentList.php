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

    public function io_supervisor()
    {
      return $this->belongsTo(User::class, 'io_supervisor_id','id');
    }

    public function fo_supervisor()
    {
      return $this->belongsTo(User::class, 'fo_supervisor_id','id');
    }
      
    public function added_by()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
    
    // public function agent_companies()
    // {
    //   return $this->hasMany(AgentCompany::class);
    // }

    public function agent_students()
    {
      return $this->hasMany(AgentStudent::class, 'list_id');
    }

    public function without_commission_overwrite_students()
    {
      return $this->hasMany(AgentStudent::class, 'list_id')->where('commission_overwrite', 0);
    }

    public function tasks()
    {
      return $this->hasMany(Task::class, 'as_list_id', 'id');
    }

    public function task_count()
    {
      return $this->hasMany(Task::class, 'as_list_id', 'id');
    }

    public function agent_confirmed_students()
    {
      $fo_status_completed = get_status('student_fo_status_completed');
      return $this->hasMany(AgentStudent::class, 'list_id')->where('finance_office_status', $fo_status_completed);
    }

    public function intake(){
      return $this->belongsTo(UniversityIntake::class, 'intake_id');
    }

}
