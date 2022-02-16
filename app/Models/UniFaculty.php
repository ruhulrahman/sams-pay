<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UniFaculty extends Model
{
    use SoftDeletes;
    
    protected $table = 'uni_faculties';
    protected $guarded = ['id'];
    
    public function university()
    {
        return $this->belongsTo(University::class, 'uni_id');
    }
    
    public function status(){
        return $this->belongsTo(Status::class, 'status');
    }

}
