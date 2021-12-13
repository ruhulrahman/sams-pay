<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UniCommissionConfig extends Model{

    use SoftDeletes;

    protected $guarded = ['id'];
    protected $appends=['parsed_comm_configs'];

    public function getParsedCommConfigsAttribute(){
        return json_decode($this->comm_configs);
    }

    public function uni(){
        return $this->belongsTo(University::class, 'uni_id');
    }

    public function intake(){
        return $this->belongsTo(UniversityIntake::class, 'intake_id');
    }

    public function comm_type(){
        return $this->belongsTo(UniCommissionType::class, 'comm_type_id');
    }

    public function sub_comm_type(){
        return $this->belongsTo(UniCommissionType::class, 'sub_comm_type_id');
    }

    public function creator(){
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function editor(){
        return $this->belongsTo(User::class, 'editor_id');
    }

}
