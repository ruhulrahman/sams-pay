<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegionsCountry extends Model
{
   protected $with = 'country';
   protected $guarded = ['id'];

   public function region()
   {
      return $this->belongsTo(Region::class);
   }

   public function country()
   {
      return $this->belongsTo(Country::class)->select('id', 'name');
   }

   public function added_by()
   {
      return $this->belongsTo(User::class, 'added_by', 'id');
   }
}
