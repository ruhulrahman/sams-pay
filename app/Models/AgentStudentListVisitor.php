<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentStudentListVisitor extends Model
{
    protected $guarded=['id'];
    public $timestamps = false;
            
    public function visitor()
    {
        return $this->belongsTo(User::class, 'visitor_id');
    }
}
