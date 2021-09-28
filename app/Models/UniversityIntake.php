<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniversityIntake extends Model
{
    protected $table = 'uni_intakes';
    protected $guarded = ['id'];
    
    public function university()
    {
        return $this->belongsTo(University::class, 'uni_id', 'id');
    }
    
    public function intake_status(){
        return $this->belongsTo('App\Models\IntakeStatus','status','id');
    }

    public function verification_status(){
        return $this->belongsTo(Status::class, 'bulk_verification_status_id', 'id');
    }

    public function bulk_agent_student(){
        return $this->hasMany(BulkAgentStudent::class, 'intake_id', 'id');
    }
}
