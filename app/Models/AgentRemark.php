<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentRemark extends Model
{
    protected $guarded = ['id'];
    public $timestamps = false;

    public function agent()
    {
        return $this->belongsTo(AgentCompany::class);
    }

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
