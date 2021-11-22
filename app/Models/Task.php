<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $guarded = ['id'];
    public $timestamps = false;
                
    public function task_remarks()
    {
        return $this->hasMany(TaskRemark::class, 'task_id');
    }
                
    public function task_remark()
    {
        return $this->hasOne(TaskRemark::class, 'task_id');
    }
                
    public function task_users()
    {
        return $this->hasMany(TaskUser::class, 'task_id');
    }
                
    public function task_responsible()
    {
        return $this->hasOne(TaskUser::class, 'task_id')->where('type', 'responsible');
    }
                
    public function task_tagged()
    {
        return $this->hasMany(TaskUser::class, 'task_id')->where('type', 'tagged');
    }
                
    public function priority()
    {
        return $this->belongsTo(Status::class, 'status_priority_id');
    }
                
    public function agent_student_list()
    {
        return $this->belongsTo(AgentStudentList::class, 'as_list_id');
    }

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
