<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class StudentRequirement extends Model{

    protected $guarded=['id'];
    protected $appends = ['media_url', 'created_at_diff'];

    public function uni(){
        return $this->belongsTo(University::class, 'uni_id');
    }

    public function as_list(){
        return $this->belongsTo(AgentStudentList::class, 'list_id');
    }

    public function agent_student(){
        return $this->belongsTo(AgentStudent::class, 'student_id');
    }

    public function media(){
        return $this->belongsTo(AwsMedia::class, 'aws_media_id');
    }

    /* public function attachments(){
        return $this->hasMany(AwsMedia::class, 'model_id')->where(
            'model', get_class($this)
        );
    } */

    public function getMediaUrlAttribute(){

        if($this->aws_media_id){
            return tmp_aws_media($this->aws_media_id);
        }else return NULL;

    }

    public function getCreatedAtDiffAttribute(){

        return Carbon::parse($this->created_at)->diffForHumans();

    }

    public function added_by(){
        return $this->belongsTo(User::class, 'creator_id');
    }

}
