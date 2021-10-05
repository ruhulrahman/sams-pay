<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
   protected $guarded = ['id'];

   public function region_countries()
   {
      return $this->hasMany(RegionsCountry::class);
   }

   public function supervisor_settings()
   {
      return $this->hasMany(RegionalSupervisorSetting::class);
   }

   public function supervisor()
   {
      return $this->hasOne(RegionalSupervisorSetting::class);
   }

   public function added_by()
   {
      return $this->belongsTo(User::class, 'added_by', 'id');
   }
}
