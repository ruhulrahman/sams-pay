<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketingSuiteEmailReceiver extends Model
{
    protected $guarded = ['id'];
                
    public function suite_email()
    {
        return $this->belongsTo(MarketingSuiteEmail::class, 'ms_email_id');
    }

    public function agent_company()
    {
        return $this->belongsTo(AgentCompany::class, 'model_id');
    }

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
