<?php

namespace App\models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AsDuplicateEntry extends Model
{
    protected $table = 'as_duplicate_entries';
    protected $guarded = ['id'];
    public $timestamps = false;

    public function agent_company()
    {
      return $this->belongsTo(AgentCompany::class, 'agent_company_id',);
    }

    public function student()
    {
      return $this->belongsTo(AgentStudent::class, 'duplicate_as_id');
    }

    public function university(){
        return $this->belongsTo(University::class, 'uni_id');
    }

    public function resolved_by(){
        return $this->belongsTo(User::class, 'resolved_by_id');
    }
}
