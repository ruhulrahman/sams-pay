<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $guarded = ['id'];
    protected $appends = ['flag_url'];
    
    public function region_countries()
    {
       return $this->hasMany(RegionsCountry::class);
    }

    public function getFlagUrlAttribute(){
        return flag_url($this->iso_3166_2);
    }

}
