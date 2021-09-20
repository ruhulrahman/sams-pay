<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\UniversityIntake;

class UniversityCommissionSetting extends Model
{
    protected $table = 'uni_commission_settings';
    protected $guarded = ['id'];

    public function intake()
    {
      return $this->belongsTo(UniversityIntake::class, 'intake_id','id');
    }
}
