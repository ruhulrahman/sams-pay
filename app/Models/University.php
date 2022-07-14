<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\AgentCompany;
use App\Models\AwsMedia;

class University extends Model
{
    protected $guarded = ['id'];
    protected $appends = ['logo_url', 'cover_url'];

    public function agent_companies()
    {
      return $this->belongsToMany(AgentCompany::class, 'uni_agent_company', 'uni_id', 'agent_company_id');
    }

    
    public function added_by () {
      return $this->belongsTo(User::class, 'added_by_id', 'id');
    }

    public function updated_by () {
        return $this->belongsTo(User::class, 'updated_by_id', 'id');
    }

    public function logo(){
      return $this->belongsTo(AwsMedia::class, 'logo_media_id');
    }

    public function getLogoUrlAttribute(){

      if($this->logo_media_id){
        return tmp_aws_media($this->logo_media_id);
      }else return no_img();

    }

    public function cover(){
      return $this->belongsTo(AwsMedia::class, 'cover_media_id');
    }

    public function getCoverUrlAttribute(){

      if($this->cover_media_id){
        return tmp_aws_media($this->cover);
      }else return no_img();

    }

    public function email_driver_config(){
      return $this->hasOne(EmailDriverConfig::class, 'uni_id');
    }

    public function commission_configs(){
      return $this->hasMany(UniCommissionConfig::class, 'uni_id');
    }

    public function course_levels(){

      return $this->belongsToMany(
        CourseLevel::class, 'uni_course_levels', 'university_id', 'course_level_id'
      );

    }

}
