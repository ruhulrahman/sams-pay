<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
   protected $guarded = ['id'];

   public function regionCountries()
   {
      return $this->hasMany(RegionsCountry::class);
   }

   public function regionalSuperVisorSettings()
   {
      return $this->hasMany(RegionalSupervisorSetting::class);
   }

   public function addedBy()
   {
      return $this->belongsTo(User::class, 'added_by', 'id');
   }
}
