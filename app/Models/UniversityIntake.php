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
        return $this->belongsTo('App\Models\InvoiceStatus','status','id');
    }
}
