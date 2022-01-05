<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniDashboardDefaultIntake extends Model
{
    protected $guarded = ['id'];

    
    public function university()
    {
        return $this->belongsTo(University::class, 'uni_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function intake(){
        return $this->belongsTo(UniversityIntake::class, 'intake_id');
    }
}
