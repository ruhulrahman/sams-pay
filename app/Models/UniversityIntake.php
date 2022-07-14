<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UniversityIntake extends Model
{
    use SoftDeletes;
    
    protected $table = 'uni_intakes';
    protected $guarded = ['id'];
    protected $with = 'academic_year';
    
    public function university()
    {
        return $this->belongsTo(University::class, 'uni_id');
    }
    
    public function intake_status(){
        return $this->belongsTo(Status::class, 'status');
    }

    public function verification_status(){
        return $this->belongsTo(Status::class, 'bulk_verification_status_id');
    }

    public function bulk_agent_student(){
        return $this->hasMany(BulkAgentStudent::class, 'intake_id');
    }

    public function agent_students(){
        return $this->hasMany(AgentStudentList::class, 'intake_id');
    }

    public function related_agent_list(){
        return $this->hasMany(AgentStudentList::class, 'intake_id');
    }

    public function students(){
        return $this->hasMany(AgentStudent::class, 'intake_id');
    } 
    
    public function academic_year()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

}
