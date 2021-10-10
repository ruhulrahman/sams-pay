<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentAccountManager extends Model{
    
    protected $guarded=['id'];

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function region(){
        return $this->belongsTo(Region::class, 'region_id');
    }

    public function countries(){

        return $this->belongsToMany(
            Country::class,
            'agent_account_manager_countries',
            'account_manager_id',
            'country_id'
        );

    }

}
