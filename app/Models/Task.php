<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $guarded = ['id'];
    public $timestamps = false;
                
    public function task_remark()
    {
        return $this->hasOne(TaskRemark::class, 'task_id');
    }
                
    public function task_users()
    {
        return $this->hasMany(TaskUser::class, 'task_id');
    }
                
    public function task_user()
    {
        return $this->hasOne(TaskUser::class, 'task_id');
    }
}
