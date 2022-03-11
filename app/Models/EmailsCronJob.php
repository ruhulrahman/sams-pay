<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailsCronJob extends Model{
    
    protected $guarded = ['id'];
        
    public function uni(){
        return $this->belongsTo(University::class, 'uni_id');
    }

}
