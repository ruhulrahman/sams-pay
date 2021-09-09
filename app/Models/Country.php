<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $guarded = ['id'];
    
    public function region_countries()
    {
       return $this->hasMany(RegionsCountry::class);
    }
}
