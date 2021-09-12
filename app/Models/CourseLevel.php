<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseLevel extends Model
{
    protected $table = 'course_levels';
    protected $guarded = ['id'];

    
   public function uni_course()
   {
      return $this->hasOne(UniversityCourseLevel::class, 'course_level_id', 'id');
   }
}
