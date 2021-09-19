<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentStudent extends Model{

    protected $guarded=['id'];

   public function country()
   {
      return $this->belongsTo(Country::class, 'country_id', 'id');
   }
   public function course_level_data()
   {
      return $this->belongsTo(CourseLevel::class, 'course_level_id', 'id');
   }
    
}
