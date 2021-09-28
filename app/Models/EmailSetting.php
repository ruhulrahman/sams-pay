<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailSetting extends Model
{
    protected $guarded = ['id'];
    protected $appends = ['image_url'];

    public function added_by () {
        return $this->belongsTo(User::class, 'added_by', 'id');
    }

    public function updated_by () {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    public function image(){
        return $this->belongsTo(AwsMedia::class, 'image_media_id');
    }

    public function getImageUrlAttribute(){

        if($this->image_media_id){
            return tmp_aws_media($this->image);
        }else return no_img();
  
    }

}
