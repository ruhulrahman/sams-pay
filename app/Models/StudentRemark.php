<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentRemark extends Model
{
    protected $guarded = ['id'];
    public $timestamps = false;

    public function university()
    {
        return $this->belongsTo(University::class, 'uni_id');
    }

    public function agent_student_list()
    {
        return $this->belongsTo(AgentStudentList::class, 'as_list_id');
    }

    public function agent_student()
    {
        return $this->belongsTo(AgentStudent::class, 'as_id');
    }

    public function added_by()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}
