<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketingSuiteEmail extends Model
{
    protected $guarded = ['id'];
    protected $appends = ['parsed_filter_query'];
                
    public function receivers()
    {
        return $this->hasMany(MarketingSuiteEmailReceiver::class, 'ms_email_id');
    }
                
    public function email_sections()
    {
        return $this->hasMany(MarketingSuiteEmailSection::class, 'ms_email_id');
    }

    public function intake()
    {
        return $this->belongsTo(UniversityIntake::class, 'intake_id');
    }

    public function university()
    {
        return $this->belongsTo(University::class, 'uni_id');
    }

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updated_by()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getParsedFilterQueryAttribute()
    {
        if (empty($this->filter_query)) {
            return [];
        } else {
            return json_decode($this->filter_query);
        }
    }
}
