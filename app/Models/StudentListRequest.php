<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentListRequest extends Model{

    protected $guarded=['id'];
    protected $appends = ['attachment_url'];

    public function visible_type(){
        return $this->belongsTo(Status::class, 'visible_type_id');
    }

    public function added_by(){
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function agent_student_list(){
        return $this->belongsTo(AgentStudentList::class, 'list_id');
    }

    public function agent_student(){
        return $this->belongsTo(AgentStudent::class, 'student_id');
    }

    public function comments(){

        return $this->hasMany(
            StudentListRequestComment::class, 'list_request_id'
        )->orderBy('id', 'DESC');
        
    }

    public function request_type(){
        return $this->belongsTo(Status::class, 'req_type_id');
    }

    public function attachment(){
        return $this->belongsTo(AwsMedia::class, 'attachment_id');
    }

    public function attachments(){
        return $this->hasMany(AwsMedia::class, 'model_id')->where(
            'model', get_class($this)
        );
    }

    public function getAttachmentUrlAttribute(){

        if($this->attachment_id){
            return tmp_aws_media($this->attachment_id);
        }else return NULL;

    }

}
