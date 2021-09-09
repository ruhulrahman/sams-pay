<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegionalSupervisorSetting extends Model
{
   protected $guarded = ['id'];

   public function region()
   {
      return $this->belongsTo(Region::class);
   }

   public function user()
   {
      return $this->belongsTo(User::class, 'uni_user_id', 'id');
   }

   public function added_by()
   {
      return $this->belongsTo(User::class, 'added_by', 'id');
   }

   public function edited_by()
   {
      return $this->belongsTo(User::class, 'edited_by', 'id');
   }
}
