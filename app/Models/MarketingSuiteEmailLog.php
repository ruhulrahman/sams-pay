<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketingSuiteEmailLog extends Model
{
    protected $guarded = ['id'];

    public function suite_email()
    {
        return $this->belongsTo(MarketingSuiteEmail::class, 'ms_email_id');
    }

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
