<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusRemarks extends Model
{
    protected $guarded = ['id'];
    public $timestamps = false;

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function agent_student_list()
    {
        return $this->belongsTo(AgentStudentList::class, 'agent_student_list_id');
    }

    public function agent_student()
    {
        return $this->belongsTo(AgentStudent::class, 'agent_student_id');
    }

    public function added_by()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}
