<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankAccountInformation extends Model
{
    protected $table = 'bank_account_informations';
    protected $guarded=['id'];
    public $timestamps = false;

    public function agent_company ()
    {
        return $this->belongsTo(AgentCompany::class);
    }

    public function country()
    {
       return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function created_by()
    {
       return $this->belongsTo(User::class, 'created_by');
    }

    public function verified_by()
    {
       return $this->belongsTo(User::class, 'verified_by');
    }
}
