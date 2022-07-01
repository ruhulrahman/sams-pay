<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UniCourse extends Model{
    
    use SoftDeletes;
    
    protected $table = 'uni_courses';
    protected $guarded = ['id'];
    
    public function faculty(){
        return $this->belongsTo(UniFaculty::class, 'faculty_id');
    }

    public function course_type(){
        return $this->belongsTo(Status::class, 'course_type_id');
    }

    public function course_tuition_fees(){
        return $this->hasMany(UniCourseTuitionFee::class, 'course_id')->orderBy('id', 'desc');
    }

}
