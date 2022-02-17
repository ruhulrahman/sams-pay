<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UniCourseTuitionFee extends Model
{
    use SoftDeletes;
    
    protected $table = 'uni_course_tuition_fees';
    protected $guarded = ['id'];
    
    public function course(){
        return $this->belongsTo(UniCourse::class, 'course_id');
    }

}
