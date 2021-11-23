<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketingSuiteEmailSection extends Model
{
    protected $guarded = ['id'];

    public function suite_email()
    {
        return $this->belongsTo(MarketingSuiteEmail::class, 'ms_email_id');
    }
}
