<?php

namespace App\Models;

use App\models\AsDuplicateEntry;
use Illuminate\Database\Eloquent\Model;

class AgentStudent extends Model{

    protected $guarded=['id'];
    protected $casts = [
        'tuition_fee' => 'float',
        'scholarship' => 'float',
        'commissionable_tuition_fee' => 'float',
        'commission' => 'float',
        'commission_percentage' => 'float',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }
    
    public function course_level()
    {
        return $this->belongsTo(CourseLevel::class, 'course_level_id', 'id');
    }
    
    public function course_level_data()
    {
        return $this->belongsTo(CourseLevel::class, 'course_level_id', 'id');
    }
            
    public function added_by()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
            
    public function agent_company()
    {
        return $this->belongsTo(AgentCompany::class, 'agent_company_id');
    }
            
    public function submission_status()
    {
        return $this->belongsTo(Status::class, 'submission_status_id');
    }
            
    public function approval_status()
    {
        return $this->belongsTo(Status::class, 'uni_approval_status_id');
    }
    
    public function related_tagged_status()
    {
        return $this->belongsTo(Status::class, 'agent_tagged_status');
    }

    public function related_agent_tagged_status()
    {
        return $this->belongsTo(Status::class, 'agent_tagged_status');
    }

    public function related_student_enrollment_status()
    {
        return $this->belongsTo(Status::class, 'student_enrollment_status');
    }
    
    public function related_io_status()
    {
        return $this->belongsTo(Status::class, 'io_status');
    }

    public function payment_status_data()
    {
        return $this->belongsTo(Status::class, 'payment_status');
    }

    public function finance_office_status_data()
    {
        return $this->belongsTo(Status::class, 'finance_office_status');
    }
         
    public function intake()
    {
       return $this->belongsTo(UniversityIntake::class, 'intake_id');
    }
         
    public function agent_remarks()
    {
       return $this->hasOne(StatusRemarks::class)->where('remarks_type', 'agent');
    }
         
    public function student_remarks()
    {
       return $this->hasOne(StatusRemarks::class)->where('remarks_type', 'student');
    }
         
    public function dispute_remarks()
    {
       return $this->hasOne(StatusRemarks::class)->where('remarks_type', 'dispute_resolved');
    }
         
    public function io_status_remarks()
    {
       return $this->hasOne(StatusRemarks::class)->where('remarks_type', 'io_status');
    }
         
    public function fo_status_remarks()
    {
       return $this->hasOne(StatusRemarks::class)->where('remarks_type', 'fo_status');
    }
    
    public function payment_remarks()
    {
       return $this->hasOne(StatusRemarks::class)->where('remarks_type', 'payment');
    }

    public function agent_accept_remarks()
    {
       return $this->hasOne(StatusRemarks::class)->where('remarks_type', 'agent_accepted');
    }

    public function list_info()
    {
       return $this->hasOne(AgentStudentList::class, 'id', 'list_id');
    }

    public function requirements(){
        return $this->hasMany(StudentRequirement::class, 'student_id');
    }

    public function list_requests(){
        return $this->hasMany(StudentListRequest::class, 'student_id');
    }

    public function as_duplicate_entry_resolved(){
        return $this->hasMany(AsDuplicateEntry::class, 'resolved_as_id');
    }

    public function programme(){
        return $this->belongsTo(UniCourse::class, 'programme_id');
    }
    
}
