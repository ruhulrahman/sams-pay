<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\UniversityIntake;

class UniCommissionSetting extends Model{

    protected $guarded = ['id'];

    public function intake(){
      return $this->belongsTo(UniversityIntake::class, 'intake_id','id');
    }

}
