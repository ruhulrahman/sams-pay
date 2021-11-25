<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketingSuiteEmail extends Model
{
    protected $guarded = ['id'];
                
    public function receivers()
    {
        return $this->hasMany(MarketingSuiteEmailReceiver::class, 'ms_email_id');
    }
                
    public function email_sectoins()
    {
        return $this->hasMany(MarketingSuiteEmailSection::class, 'ms_email_id');
    }

    public function intake()
    {
        return $this->belongsTo(UniversityIntake::class, 'intake_id');
    }

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
