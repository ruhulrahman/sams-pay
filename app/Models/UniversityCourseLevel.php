<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniversityCourseLevel extends Model
{
    protected $table = 'uni_course_levels';
    protected $guarded = ['id'];

    public function university()
    {
        return $this->belongsTo(University::class);
    }

    public function course_level()
    {
        return $this->belongsTo(CourseLevel::class, 'course_level_id', 'id');
    }

}
