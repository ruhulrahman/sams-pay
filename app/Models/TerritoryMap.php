<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TerritoryMap extends Model
{
    protected $table = 'territory_maps';
    protected $guarded=['id'];
    public $timestamps = false;

    public function university ()
    {
        return $this->belongsTo(University::class, 'uni_id');
    }

    public function territory ()
    {
        return $this->belongsTo(AgentTerritory::class);
    }

    public function region()
    {
       return $this->belongsTo(Region::class, 'region_id');
    }

    public function country()
    {
       return $this->belongsTo(Country::class, 'country_id');
    }
}
