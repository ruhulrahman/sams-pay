<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentListRequestComment extends Model{

    protected $guarded=['id'];
    protected $appends = ['attachment_url'];

    public function added_by(){
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function student_list_request(){
        return $this->belongsTo(StudentListRequest::class, 'list_request_id');
    }

    public function attachment(){
        return $this->belongsTo(AwsMedia::class, 'attachment_id');
    }

    public function getAttachmentUrlAttribute(){

        if($this->attachment_id){
            return tmp_aws_media($this->attachment_id);
        }else return NULL;

    }

    public function attachments(){
        return $this->hasMany(AwsMedia::class, 'model_id')->where(
            'model', get_class($this)
        );
    }

}
