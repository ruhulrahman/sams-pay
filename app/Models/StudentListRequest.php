<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentListRequest extends Model{

    protected $guarded=['id'];

    public function visible_type(){
        return $this->belongsTo(Status::class, 'visible_type_id');
    }

    public function added_by(){
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function agent_student_list(){
        return $this->belongsTo(AgentStudentList::class, 'list_id');
    }

    public function comments(){

        return $this->hasMany(
            StudentListRequestComment::class, 'list_request_id'
        );
        
    }

}
