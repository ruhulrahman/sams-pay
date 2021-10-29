<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentListRequestComment extends Model{

    protected $guarded=['id'];

    public function added_by(){
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function student_list_request(){
        return $this->belongsTo(StudentListRequest::class, 'list_request_id');
    }

}
