<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskUser extends Model
{
    protected $guarded = ['id'];
    public $timestamps = false;
        
    public function task()
    {
        return $this->belongsTo(Task::class, 'task_id');
    }
        
    public function responsible()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
        
    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
