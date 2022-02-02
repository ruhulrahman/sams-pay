<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Territory extends Model{

   use SoftDeletes;

    protected $table = 'territories';
    protected $guarded=['id'];
    public $timestamps = false;

    public function university (){
        return $this->belongsTo(University::class, 'uni_id');
    }

    public function created_by(){
       return $this->belongsTo(User::class, 'created_by');
    }

    public function manager(){
       return $this->belongsTo(User::class, 'territory_manager_id');
    }

    public function maps(){
       return $this->hasMany(TerritoryMap::class, 'territory_id');
    }

    public function countries(){
        return $this->hasMany(TerritoryMap::class, 'territory_id');
     }

}
