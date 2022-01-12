<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BulkAgentStudent extends Model{

    protected $table = 'bulk_agent_students';
    protected $guarded=['id'];
     
    public function intake(){
       return $this->belongsTo(UniversityIntake::class, 'intake_id');
    }

    public function university(){
       return $this->belongsTo(University::class, 'uni_id');
    }
     
    public function added_by(){
       return $this->belongsTo(User::class, 'added_by');
    }

    public function course_level(){
      return $this->belongsTo(CourseLevel::class, 'course_level_id');
   }

   public function bulk_verification_status(){

      return $this->belongsTo(
         Status::class, 'bulk_verification_status_id'
      );

   }

}
