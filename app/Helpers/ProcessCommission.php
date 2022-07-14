<?php

namespace App\Helpers;

use App\Models\University;
use App\Models\UniversityIntake;
use App\Models\AgentCompany;
use App\Models\UniCommissionType;
use App\Models\UniCommissionConfig;
use App\Models\User;
use App\Models\AgentStudent;
use DB;

use Exception;

class ProcessCommission{

  private static $instance=NULL;

  protected
    $id=NULL,
    $uni,
    $intake,
    $agent,
    $uni_comm_config,
    $comm_type,
    $agent_stu=NULL,
    $return_result,
    $cfg_map=[
      'config_types'=>[]
    ];

  public function __construct($intake_id=NULL, $comm_type_id=NULL){

    if($intake_id){
      $this->intake=UniversityIntake::with('university')->find($intake_id);
    }

    if($comm_type_id){
      $this->comm_type=UniCommissionType::find($comm_type_id);
    }

  }

  public function setId($id){
    $this->id=$id;
  }

  public function setConfigTypes(Array $cfg_types){

    if(empty($cfg_types)){
      throw new Exception("University commission config type can't empty.");
    }

    $default_ct_exists=FALSE;

    foreach($cfg_types as $ct){

      if($ct['code']=='default')  $default_ct_exists=TRUE;

      $sub_comm_type_id=empty($ct['sub_comm_type_id'])?NULL:$ct['sub_comm_type_id'];

      if($sub_comm_type_id){

        if($sub_comm_type_id==6){ //Region wise
          
          if(empty($ct['region_ids'])){
            throw new Exception("Please select at least on region for all region wise commission config type.");
          }else{
            $ct['region_ids']=collect($ct['region_ids'])->map(function($v){
              return (Int) $v;
            });
          }

        }elseif($sub_comm_type_id==7){ //Country wise

          if(empty($ct['country_ids'])){
            throw new Exception("Please select at least on county for all region wise commission config type.");
          }else{
            $ct['country_ids']=collect($ct['country_ids'])->map(function($v){
              return (Int) $v;
            });
          }

        }elseif($sub_comm_type_id==8){ //Agent wise

          if(empty($ct['agent_ids'])){
            throw new Exception("Please select at least on agent company for all region wise commission config type.");
          }else{
            $ct['agent_ids']=collect($ct['agent_ids'])->map(function($v){
              return (Int) $v;
            });
          }

        }

        $ct['sub_comm_type_id']=$sub_comm_type_id;

      }else{
        $ct['sub_comm_type_id']=NULL;
      }

      if($this->comm_type->id==1){ //Flat commission

        if(empty($ct['flat_percentage']) || empty($ct['flat_progression_percentage'])){
          throw new Exception("For flat commission configuration please select all flat commission percentage and flat progression percentage.");
        }

        $ct['flat_percentage']=(Int) $ct['flat_percentage'];
        $ct['flat_progression_percentage']=(Int) $ct['flat_progression_percentage'];

      }elseif(in_array($this->comm_type->id, [4, 5])){

        $ct['level_wise_comm']=$ct['level_wise_comm']=='true'?TRUE:FALSE;

        //info($ct['level_wise_comm']);

        if($ct['level_wise_comm']){

          if(empty($ct['level_wise_details'])){
            throw new Exception("For level wise commission please insert at least one level wise percentage.");
          }

          foreach($ct['level_wise_details'] as $lwd_index=>$lwd){

            if($lwd['all_levels']=='true'){

              $ct['level_wise_details'][$lwd_index]['all_levels']=TRUE;
              $ct['level_wise_details'][$lwd_index]['level_ids']=NULL;

            }else{

              $ct['level_wise_details'][$lwd_index]['all_levels']=FALSE;

              if(empty($lwd['level_ids'])){
                throw new Exception("For level wise commission details please select at least one level for all level wise percentage.");
              }else{
                $ct['level_wise_details'][$lwd_index]['level_ids']=collect($lwd['level_ids'])->map(function($v){
                  return (Int) $v;
                });
              }

            } //End of all levels if else check

            if(empty($lwd['percentage_distributions'])){
              throw new Exception("For level wise commission please insert at least one level wise percentage distribution.");
            }

            foreach($lwd['percentage_distributions'] as $pd_index=>$pd){

              $overlapped=FALSE;

              foreach($lwd['percentage_distributions'] as $inner_pd_index=>$inner_pd){

                if($pd_index!=$inner_pd_index){
                  if($pd['stu_range_from'] > $inner_pd['stu_range_from'] && $pd['stu_range_from'] < $inner_pd['stu_range_to']){
                    $overlapped=TRUE;
                  }elseif($pd['stu_range_to'] > $inner_pd['stu_range_from'] && $pd['stu_range_to'] < $inner_pd['stu_range_to']){
                    $overlapped=TRUE;
                  }
                }

              }

              if($overlapped){
                throw new Exception("Level wise percentage distribution slab overlapping each other.");
              }

              if(empty((Int) $pd['stu_range_from']) || empty((Int) $pd['stu_range_to']) || empty((Int) $pd['percentage'])){
                throw new Exception("Please insert all percentage distribution's from and to student value with percentage number.");
              }

              $ct[
                'level_wise_details'
              ][$lwd_index][
                'percentage_distributions'
              ][$inner_pd_index]=[
								'stu_range_from'=>(Int) $pd['stu_range_from'],
								'stu_range_to'=>(Int) $pd['stu_range_to'],
								'percentage'=>(Int) $pd['percentage']
							];

            }

          } //End of foreach of level_wise_comm details
  
        }else{ //none level wise commission details

          $ct['level_wise_details']=[];

          if(empty($ct['details'])){
            throw new Exception("For none level wise commission please select at least one student percentage distribution slab.");
          }

          foreach($ct['details'] as $ctd_index=>$ctd){

            $overlapped=FALSE;

            foreach($ct['details'] as $inner_ctd_index=>$inner_ctd){

              if($ctd_index!=$inner_ctd_index){
                if($ctd['stu_range_from'] > $inner_ctd['stu_range_from'] && $ctd['stu_range_from'] < $inner_ctd['stu_range_to']){
                  $overlapped=TRUE;
                }elseif($ctd['stu_range_to'] > $inner_ctd['stu_range_from'] && $ctd['stu_range_to'] < $inner_ctd['stu_range_to']){
                  $overlapped=TRUE;
                }
              }

            }

            if($overlapped){
              throw new Exception("None level wise percentage distribution slab overlapping each other.");
            }

            if(empty((Int) $ctd['stu_range_from']) || empty((Int) $ctd['stu_range_to']) || empty((Int) $ctd['percentage'])){
              throw new Exception("Please insert all percentage distribution's from and to student value with percentage number.");
            }

            $ct[
              'details'
            ][$ctd_index]=[
              'stu_range_from'=>(Int) $ctd['stu_range_from'],
              'stu_range_to'=>(Int) $ctd['stu_range_to'],
              'percentage'=>(Int) $ctd['percentage']
            ];

          }
  
        }

      }

      array_push($this->cfg_map['config_types'], $ct);

    } //End of $cfg_types foreach

    if(!$default_ct_exists){
      throw new Exception("Need to set at least one default commission config type.");
    }

  }

  public function saveUniComm(User $auth_user){

    if(empty($this->intake) || empty($this->comm_type)){
      throw new Exception("Please select valid intake and commission type.");
    }

    $this->uni=$this->intake->university;

    if($this->id){
      $ucc=UniCommissionConfig::find($this->id);
      $ucc->editor_id=$auth_user->id;
    }else{
      $ucc=new UniCommissionConfig;
      $ucc->uni_id=$this->uni->id;
      $ucc->creator_id=$auth_user->id;
    }

    $ucc->intake_id=$this->intake->id;
    $ucc->comm_type_id=$this->comm_type->id;
    $ucc->comm_configs=json_encode($this->cfg_map);

    if($this->id) return $ucc->update();
    else return $ucc->save();

  }

  public static function init(UniversityIntake $intake, AgentCompany $agent){

    if(is_null(self::$instance)){
      self::$instance=new self;
    }

    self::$instance->intake=$intake;
    self::$instance->agent=$agent;
    self::$instance->uni=$intake->university;

    return self::$instance;

  }

  public function getCommission(){

    $this->resetReturnResult();

    $this->uni_comm_config=UniCommissionConfig::where([
      'uni_id'=>$this->uni->id,
      'intake_id'=>$this->intake->id,
      'active'=>1
    ])->with('comm_type')->first();

    if(!empty($this->uni_comm_config)){

      $this->comm_type=$this->uni_comm_config->comm_type;

      if($this->comm_type->id==1){ //Flat commission
        $this->processFlatComm();
      }elseif($this->comm_type->id==4){ //incremental commission
        $this->processIncrementalComm();
      }elseif($this->comm_type->id==5){
        $this->processCumulativeComm();
      }
      
    }

    return $this->getReturnResult();

  }

  protected function checkAgentWiseComm($agent_ids){

    return in_array($this->agent->id, $agent_ids);

  }

  protected function checkCountryWiseComm($country_ids){

    return in_array($this->agent->country_id, $country_ids);

  }

  protected function checkRegionWiseComm($region_ids){

    return \DB::table(
      'regions_countries'
    )->where([
      'uni_id'=>$this->uni->id,
      'country_id'=>$this->agent->country_id
    ])->whereIn(
      'region_id', $region_ids
    )->exists();

  }

  protected function processFlatComm(){

    $config_types=$this->uni_comm_config->parsed_comm_configs->config_types;

    foreach($config_types as $ct){

      if($ct->code=='default'){

        if($ct->sub_comm_type_id){

          if(
            $ct->sub_comm_type_id==8 &&
            $this->checkAgentWiseComm($ct->agent_ids)
          ){
            //agent wise commission
            $this->setReturnResult('default', $ct->flat_percentage);
          }elseif(
            $ct->sub_comm_type_id==7 &&
            $this->checkCountryWiseComm($ct->country_ids)
          ){
            //country wise commission
            $this->setReturnResult('default', $ct->flat_percentage);
          }elseif(
            $ct->sub_comm_type_id==6 &&
            $this->checkRegionWiseComm($ct->region_ids)
          ){
            //region wise commission
            $this->setReturnResult('default', $ct->flat_percentage);
          }

        }else{
          $this->setReturnResult('default', $ct->flat_percentage);
        }

      }elseif($ct->code=='special'){

        if($ct->sub_comm_type_id){

          if(
            $ct->sub_comm_type_id==8 &&
            $this->checkAgentWiseComm($ct->agent_ids)
          ){
            //agent wise commission
            $this->setReturnResult('special', $ct->flat_percentage);
            continue;
          }elseif(
            $ct->sub_comm_type_id==7 &&
            $this->checkCountryWiseComm($ct->country_ids)
          ){
            //country wise commission
            $this->setReturnResult('special', $ct->flat_percentage);
            continue;
          }elseif(
            $ct->sub_comm_type_id==6 &&
            $this->checkRegionWiseComm($ct->region_ids)
          ){
            //region wise commission
            $this->setReturnResult('special', $ct->flat_percentage);
            continue;
          }

        }else{
          $this->setReturnResult('special', $ct->flat_percentage);
        }

      }

    }

  }

  protected function processIncrementalComm(){

    $config_types=$this->uni_comm_config->parsed_comm_configs->config_types;

    $submitted_students=DB::table('agent_students')->where([
      'agent_company_id'=>$this->agent->id,
      'intake_id'=>$this->intake->id,
      'submission_status_id'=>15
    ])->get();

    foreach($config_types as $ct){

      if($ct->code=='default'){

        if($ct->sub_comm_type_id){

          if(
            $ct->sub_comm_type_id==8 &&
            $this->checkAgentWiseComm($ct->agent_ids)
          ){

            //agent wise commission
            if($ct->level_wise_comm && $this->agent_stu){
              $default_percentage=$this->processStudentLevelWiseComm($ct->level_wise_details);
              $this->setReturnResult('default', $default_percentage);
            }elseif($ct->level_wise_comm){
              $lw_percentage=$this->processLevelWiseComm($ct->level_wise_details, $submitted_students);
              $this->setReturnResult('default', 0.00, $lw_percentage);
            }else{
              $default_percentage=$this->processNoneLevelWiseComm($ct->details, $submitted_students);
              $this->setReturnResult('default', $default_percentage);
            }

          }elseif(
            $ct->sub_comm_type_id==7 &&
            $this->checkCountryWiseComm($ct->country_ids)
          ){

            //country wise commission
            if($ct->level_wise_comm && $this->agent_stu){
              $default_percentage=$this->processStudentLevelWiseComm($ct->level_wise_details);
              $this->setReturnResult('default', $default_percentage);
            }elseif($ct->level_wise_comm){
              $lw_percentage=$this->processLevelWiseComm($ct->level_wise_details, $submitted_students);
              $this->setReturnResult('default', 0.00, $lw_percentage);
            }else{
              $default_percentage=$this->processNoneLevelWiseComm($ct->details, $submitted_students);
              $this->setReturnResult('default', $default_percentage);
            }

          }elseif(
            $ct->sub_comm_type_id==6 &&
            $this->checkRegionWiseComm($ct->region_ids)
          ){

            //region wise commission
            if($ct->level_wise_comm && $this->agent_stu){
              $default_percentage=$this->processStudentLevelWiseComm($ct->level_wise_details);
              $this->setReturnResult('default', $default_percentage);
            }elseif($ct->level_wise_comm){
              $lw_percentage=$this->processLevelWiseComm($ct->level_wise_details, $submitted_students);
              $this->setReturnResult('default', 0.00, $lw_percentage);
            }else{
              $default_percentage=$this->processNoneLevelWiseComm($ct->details, $submitted_students);
              $this->setReturnResult('default', $default_percentage);
            }

          }

        }else{

          if($ct->level_wise_comm && $this->agent_stu){
            $default_percentage=$this->processStudentLevelWiseComm($ct->level_wise_details);
            $this->setReturnResult('default', $default_percentage);
          }elseif($ct->level_wise_comm){
            $lw_percentage=$this->processLevelWiseComm($ct->level_wise_details, $submitted_students);
            $this->setReturnResult('default', 0.00, $lw_percentage);
          }else{
            $default_percentage=$this->processNoneLevelWiseComm($ct->details, $submitted_students);
            $this->setReturnResult('default', $default_percentage);
          }

        }

      }elseif($ct->code=='special'){

        if($ct->sub_comm_type_id){

          if(
            $ct->sub_comm_type_id==8 &&
            $this->checkAgentWiseComm($ct->agent_ids)
          ){

            //agent wise commission
            if($ct->level_wise_comm && $this->agent_stu){
              $special_percentage=$this->processStudentLevelWiseComm($ct->level_wise_details);
              $this->setReturnResult('special', $special_percentage);
            }elseif($ct->level_wise_comm){
              $lw_percentage=$this->processLevelWiseComm($ct->level_wise_details, $submitted_students);
              $this->setReturnResult('special', 0.00, $lw_percentage);
            }else{
              $special_percentage=$this->processNoneLevelWiseComm($ct->details, $submitted_students);
              $this->setReturnResult('special', $special_percentage);
            }

          }elseif(
            $ct->sub_comm_type_id==7 &&
            $this->checkCountryWiseComm($ct->country_ids)
          ){

            //country wise commission
            if($ct->level_wise_comm && $this->agent_stu){
              $special_percentage=$this->processStudentLevelWiseComm($ct->level_wise_details);
              $this->setReturnResult('special', $special_percentage);
            }if($ct->level_wise_comm){
              $lw_percentage=$this->processLevelWiseComm($ct->level_wise_details, $submitted_students);
              $this->setReturnResult('special', 0.00, $lw_percentage);
            }else{
              $special_percentage=$this->processNoneLevelWiseComm($ct->details, $submitted_students);
              $this->setReturnResult('special', $special_percentage);
            }

          }elseif(
            $ct->sub_comm_type_id==6 &&
            $this->checkRegionWiseComm($ct->region_ids)
          ){

            //region wise commission
            if($ct->level_wise_comm && $this->agent_stu){
              $special_percentage=$this->processStudentLevelWiseComm($ct->level_wise_details);
              $this->setReturnResult('special', $special_percentage);
            }if($ct->level_wise_comm){
              $lw_percentage=$this->processLevelWiseComm($ct->level_wise_details, $submitted_students);
              $this->setReturnResult('special', 0.00, $lw_percentage);
            }else{
              $special_percentage=$this->processNoneLevelWiseComm($ct->details, $submitted_students);
              $this->setReturnResult('special', $special_percentage);
            }

          }

        }else{

          if($ct->level_wise_comm && $this->agent_stu){
            $special_percentage=$this->processStudentLevelWiseComm($ct->level_wise_details);
            $this->setReturnResult('special', $special_percentage);
          }if($ct->level_wise_comm){
            $lw_percentage=$this->processLevelWiseComm($ct->level_wise_details, $submitted_students);
            $this->setReturnResult('special', 0.00, $lw_percentage);
          }else{
            $special_percentage=$this->processNoneLevelWiseComm($ct->details, $submitted_students);
            $this->setReturnResult('special', $special_percentage);
          }

        }

      }

    }

    return $this->getReturnResult();

  }

  protected function processCumulativeComm(){

    $config_types=$this->uni_comm_config->parsed_comm_configs->config_types;

    $submitted_students=DB::table('agent_students')->where([
      'agent_company_id'=>$this->agent->id,
      'intake_id'=>$this->intake->id,
      'submission_status_id'=>15
    ])->get();

    foreach($config_types as $ct){

      if($ct->code=='default'){

        if($ct->sub_comm_type_id){

          if(
            $ct->sub_comm_type_id==8 &&
            $this->checkAgentWiseComm($ct->agent_ids)
          ){

            //agent wise commission
            if($ct->level_wise_comm && $this->agent_stu){
              $default_percentage=$this->processStudentLevelWiseComm($ct->level_wise_details);
              $this->setReturnResult('default', $default_percentage);
            }elseif($ct->level_wise_comm){
              $lw_percentage=$this->processLevelWiseComm($ct->level_wise_details, $submitted_students);
              $this->setReturnResult('default', 0.00, $lw_percentage);
            }else{
              $default_percentage=$this->processNoneLevelWiseComm($ct->details, $submitted_students);
              $this->setReturnResult('default', $default_percentage);
            }

          }elseif(
            $ct->sub_comm_type_id==7 &&
            $this->checkCountryWiseComm($ct->country_ids)
          ){

            //country wise commission
            if($ct->level_wise_comm && $this->agent_stu){
              $default_percentage=$this->processStudentLevelWiseComm($ct->level_wise_details);
              $this->setReturnResult('default', $default_percentage);
            }elseif($ct->level_wise_comm){
              $lw_percentage=$this->processLevelWiseComm($ct->level_wise_details, $submitted_students);
              $this->setReturnResult('default', 0.00, $lw_percentage);
            }else{
              $default_percentage=$this->processNoneLevelWiseComm($ct->details, $submitted_students);
              $this->setReturnResult('default', $default_percentage);
            }

          }elseif(
            $ct->sub_comm_type_id==6 &&
            $this->checkRegionWiseComm($ct->region_ids)
          ){

            //region wise commission
            if($ct->level_wise_comm && $this->agent_stu){
              $default_percentage=$this->processStudentLevelWiseComm($ct->level_wise_details);
              $this->setReturnResult('default', $default_percentage);
            }elseif($ct->level_wise_comm){
              $lw_percentage=$this->processLevelWiseComm($ct->level_wise_details, $submitted_students);
              $this->setReturnResult('default', 0.00, $lw_percentage);
            }else{
              $default_percentage=$this->processNoneLevelWiseComm($ct->details, $submitted_students);
              $this->setReturnResult('default', $default_percentage);
            }

          }

        }else{

          if($ct->level_wise_comm && $this->agent_stu){
            $default_percentage=$this->processStudentLevelWiseComm($ct->level_wise_details);
            $this->setReturnResult('default', $default_percentage);
          }elseif($ct->level_wise_comm){
            $lw_percentage=$this->processLevelWiseComm($ct->level_wise_details, $submitted_students);
            $this->setReturnResult('default', 0.00, $lw_percentage);
          }else{
            $default_percentage=$this->processNoneLevelWiseComm($ct->details, $submitted_students);
            $this->setReturnResult('default', $default_percentage);
          }

        }

      }elseif($ct->code=='special'){

        if($ct->sub_comm_type_id){

          if(
            $ct->sub_comm_type_id==8 &&
            $this->checkAgentWiseComm($ct->agent_ids)
          ){

            //agent wise commission
            if($ct->level_wise_comm && $this->agent_stu){
              $special_percentage=$this->processStudentLevelWiseComm($ct->level_wise_details);
              $this->setReturnResult('special', $special_percentage);
            }elseif($ct->level_wise_comm){
              $lw_percentage=$this->processLevelWiseComm($ct->level_wise_details, $submitted_students);
              $this->setReturnResult('special', 0.00, $lw_percentage);
            }else{
              $special_percentage=$this->processNoneLevelWiseComm($ct->details, $submitted_students);
              $this->setReturnResult('special', $special_percentage);
            }

          }elseif(
            $ct->sub_comm_type_id==7 &&
            $this->checkCountryWiseComm($ct->country_ids)
          ){

            //country wise commission
            if($ct->level_wise_comm && $this->agent_stu){
              $special_percentage=$this->processStudentLevelWiseComm($ct->level_wise_details);
              $this->setReturnResult('special', $special_percentage);
            }if($ct->level_wise_comm){
              $lw_percentage=$this->processLevelWiseComm($ct->level_wise_details, $submitted_students);
              $this->setReturnResult('special', 0.00, $lw_percentage);
            }else{
              $special_percentage=$this->processNoneLevelWiseComm($ct->details, $submitted_students);
              $this->setReturnResult('special', $special_percentage);
            }

          }elseif(
            $ct->sub_comm_type_id==6 &&
            $this->checkRegionWiseComm($ct->region_ids)
          ){

            //region wise commission
            if($ct->level_wise_comm && $this->agent_stu){
              $special_percentage=$this->processStudentLevelWiseComm($ct->level_wise_details);
              $this->setReturnResult('special', $special_percentage);
            }if($ct->level_wise_comm){
              $lw_percentage=$this->processLevelWiseComm($ct->level_wise_details, $submitted_students);
              $this->setReturnResult('special', 0.00, $lw_percentage);
            }else{
              $special_percentage=$this->processNoneLevelWiseComm($ct->details, $submitted_students);
              $this->setReturnResult('special', $special_percentage);
            }

          }

        }else{

          if($ct->level_wise_comm && $this->agent_stu){
            $special_percentage=$this->processStudentLevelWiseComm($ct->level_wise_details);
            $this->setReturnResult('special', $special_percentage);
          }if($ct->level_wise_comm){
            $lw_percentage=$this->processLevelWiseComm($ct->level_wise_details, $submitted_students);
            $this->setReturnResult('special', 0.00, $lw_percentage);
          }else{
            $special_percentage=$this->processNoneLevelWiseComm($ct->details, $submitted_students);
            $this->setReturnResult('special', $special_percentage);
          }

        }

      }

    }

    return $this->getReturnResult();

  }

  protected function processLevelWiseComm($lw_details, $submitted_students){

    $lw_percentage=[];

    //$percentage=0.00;

    foreach($lw_details as $lw_detail){

      if($lw_detail->all_levels){

        $total_students=$submitted_students->count();

        foreach($lw_detail->percentage_distributions as $lw_pd){

          if($total_students >= $lw_pd->stu_range_from && $total_students <= $lw_pd->stu_range_to){
            //$percentage=(Int) $lw_pd->percentage;
            array_push($lw_percentage, [
              'level_ids'=>NULL,
              'percentage'=>(Int) $lw_pd->percentage
            ]);
          }

        }

      }else{

        $total_students=$submitted_students->whereIn(
          'course_level_id', $lw_detail->level_ids
        )->count();

        foreach($lw_detail->percentage_distributions as $lw_pd){

          if($total_students >= $lw_pd->stu_range_from && $total_students <= $lw_pd->stu_range_to){
            //$percentage=(Int) $lw_pd->percentage;
            array_push($lw_percentage, [
              'level_ids'=>$lw_detail->level_ids,
              'percentage'=>(Int) $lw_pd->percentage
            ]);
          }
          
        }

      }
      
    }

    //return $percentage;
    return $lw_percentage;

  }

  protected function processNoneLevelWiseComm($details, $submitted_students){

    $percentage=0.00;
    $total_students=$submitted_students->count();

    foreach($details as $detail){

      if(
        $total_students >= $detail->stu_range_from &&
        $total_students <= $detail->stu_range_to
      ){
        $percentage=(Int) $detail->percentage;
      }
      
    }

    return $percentage;

  }

  protected function resetReturnResult(){

    $this->return_result=(Object) [
      'id'=>NULL,
      'config_type'=>NULL,
      'commission_type'=>NULL,
      'percentage'=>0.00,
      'level_wise_percentage'=>[]
    ];

  }

  protected function setReturnResult(
    String $comm_type, $percentage, Array $lw_percentage=NULL
  ){

    $uni_comm_config=$this->uni_comm_config;
    $config_type=NULL;

    if($uni_comm_config->comm_type_id==1){
      $config_type='flat_commission';
    }elseif($uni_comm_config->comm_type_id==4){
      $config_type='incremental_commission';
    }elseif($uni_comm_config->comm_type_id==5){
      $config_type='cumulative_commission';
    }

    $this->return_result->id=$uni_comm_config->id;
    $this->return_result->config_type=$config_type;
    $this->return_result->commission_type=$comm_type;
    $this->return_result->percentage=$percentage;
    $this->return_result->level_wise_percentage=empty($lw_percentage)?NULL:$lw_percentage;

  }

  protected function getReturnResult(){

    return $this->return_result;

  }

  public function setAgentStudent(AgentStudent $agent_stu){

    if($agent_stu->intake_id!=$this->intake->id){
      throw new Exception("Selected student doesn't belongs to this intake.");
    }elseif($agent_stu->agent_company_id!=$this->agent->id){
      throw new Exception("Selected student doesn't belongs to this agent.");
    }else $this->agent_stu=$agent_stu;

  }

  protected function processStudentLevelWiseComm($lw_details){

    $percentage=0.00;
    $agent_stu=$this->agent_stu;
    $comm_serial=$agent_stu->commission_serial;

    foreach($lw_details as $lw_detail){

      if($lw_detail->all_levels){

        foreach($lw_detail->percentage_distributions as $lw_pd){

          if($comm_serial >= $lw_pd->stu_range_from && $comm_serial <= $lw_pd->stu_range_to){
            $percentage=(Int) $lw_pd->percentage;
          }

        }

      }elseif(in_array($agent_stu->course_level_id, $lw_detail->level_ids)){

        foreach($lw_detail->percentage_distributions as $lw_pd){

          if($comm_serial >= $lw_pd->stu_range_from && $comm_serial <= $lw_pd->stu_range_to){
            $percentage=(Int) $lw_pd->percentage;
          }
          
        }

      }
      
    }

    return $percentage;

  }

}