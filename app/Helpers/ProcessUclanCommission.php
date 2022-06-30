<?php

namespace App\Helpers;

use App\Models\University;
use App\Models\UniversityIntake;
use App\Models\AgentCompany;
use App\Models\UniCommissionConfig;
use App\Models\User;
use App\Models\AgentStudent;
use App\Models\UniCourse;

use DB;
use Carbon\Carbon;

use Exception;

class ProcessUclanCommission{

  private static $instance=NULL;

  protected
    $id=NULL,
    $uni,
    $agent,
    $uni_comm_config,
    $agent_stu=NULL,
    $return_result,
    $uni_course,
    $cfg_map=[
      'title'=>NULL,
      'intake_from'=>NULL,
      'intake_to'=>NULL,
      'territories'=>[]
    ];

  public function __construct(University $uni){

    $this->uni=$uni;

  }

  public function setId($id){
    $this->id=$id;
  }

  public function saveUniComm(User $auth_user){

    if($this->id){
      $ucc=UniCommissionConfig::find($this->id);
      $ucc->editor_id=$auth_user->id;
    }else{
      $ucc=new UniCommissionConfig;
      $ucc->uni_id=$this->uni->id;
      $ucc->creator_id=$auth_user->id;
    }

    $ucc->comm_configs=json_encode($this->cfg_map);

    if($this->id) return $ucc->update();
    else return $ucc->save();

  }

  public static function init($uni, AgentCompany $agent){

    if(is_null(self::$instance)){
      self::$instance=new self($uni);
    }

    self::$instance->agent=$agent;
    return self::$instance;

  }

  public function getCommission(){

    $this->resetReturnResult();

    $this->uni_comm_config=UniCommissionConfig::where([
      'uni_id'=>$this->uni->id,
      'active'=>1
    ])->first();

    if(!empty($this->uni_comm_config)){
      $this->processCommission();      
    }

    return $this->getReturnResult();

  }

  public function getPreIoStatusCommission(){

    $this->resetReturnResult();

    $this->uni_comm_config=UniCommissionConfig::where([
      'uni_id'=>$this->uni->id,
      'active'=>1
    ])->first();

    if(!empty($this->uni_comm_config)){
      $this->processCommission(FALSE);      
    }

    return $this->getReturnResult();

  }

  protected function processCommission($check_io_status = TRUE){

    $tagged_visa_only=get_status('agent_tagged_status_visa_only');

    $comm_configs=$this->uni_comm_config->parsed_comm_configs;
    $territory_id=$this->agent->territory_id;

    if(empty($territory_id)) return NULL;

    if(empty($comm_configs->intake_from) || empty($comm_configs->intake_to)){
      return NULL;
    }

    $intake_ids=UniversityIntake::whereBetween('intake_month', [
      Carbon::parse($comm_configs->intake_from)->toDateString(),
      Carbon::parse($comm_configs->intake_to)->toDateString()
    ])->pluck('id');

    if ($check_io_status) {
      $io_status = get_status('student_io_status_completed');
    } else {
      $io_status = NULL;
    }

    $submitted_students=DB::table('agent_students')->where([
      'agent_company_id'=>$this->agent->id,
      'io_status' => empty($io_status) ? NULL : $io_status->id,
      ['agent_tagged_status', '!=', $tagged_visa_only->id]
      // 'submission_status_id'=> 15
    ])->whereNotNull('list_id')->whereIn(
      'intake_id', $intake_ids
    )->count();

    foreach($comm_configs->territories as $territory){

      if(in_array($territory_id, $territory->territory_ids)){

        $pd_length=count($territory->percentage_distributions);

        foreach($territory->percentage_distributions as $pd_key=>$pd){

          if($pd_length==($pd_key+1)){

            if($pd->stu_range_from && $pd->stu_range_to){

              if($submitted_students >= $pd->stu_range_from && $submitted_students <= $pd->stu_range_to){

                $this->setReturnResult(round((Float) $pd->percentage, 2));
                $this->processIndividualStudentCommission();

              }

            }elseif($submitted_students >= $pd->stu_range_from){

              $this->setReturnResult(round((Float) $pd->percentage, 2));
              $this->processIndividualStudentCommission();

            }else{
              $this->processIndividualStudentCommission();
            }

          }elseif($submitted_students >= $pd->stu_range_from && $submitted_students <= $pd->stu_range_to){

            $this->setReturnResult(round((Float) $pd->percentage, 2));
            $this->processIndividualStudentCommission();

          }

        }

      }

    }

    //$this->checkUniCourseCommission();
    

  }

  protected function resetReturnResult(){

    $this->return_result=(Object) [
      'id'=>NULL,
      'percentage'=>0.00,
    ];

  }

  protected function setReturnResult($percentage){

    $uni_comm_config=$this->uni_comm_config;
    $this->return_result->id=$uni_comm_config->id;
    $this->return_result->percentage=$percentage;

  }

  protected function getReturnResult(){

    return $this->return_result;

  }

  public function setCommConfigs($req){

    if(is_string($req->title)){
      $this->cfg_map['title']=$req->title;
    }else{
      throw new Exception("Please select commission configuration title.");
    }

    if(empty($req->intake_from) || empty($req->intake_to)){
      throw new Exception("Please insert intake duration from and to date.");
    }else{

      $this->check_intake_duration_overlapping(
        $req->intake_from, $req->intake_to
      );

      $this->cfg_map['intake_from']=$req->intake_from;
      $this->cfg_map['intake_to']=$req->intake_to;

    }

    if(empty($req->territories)){
      throw new Exception("Please select at least one territory.");
    }

    foreach($req->territories as $key=>$territory){

      $temp=[
        'territory_ids'=>[],
        'percentage_distributions'=>[]
      ];

      if(empty($territory['territory_ids'])){
        throw new Exception(
          "Please select at least one territory for all configuration."
        );
      }else{

        foreach($territory['territory_ids'] as $territory_id){
          array_push($temp['territory_ids'], (Int) $territory_id);
        }

      }

      if(empty($territory['percentage_distributions'])){
        throw new Exception(
          "Please select at least one percentage distribution for students."
        );
      }else{

        $pd_length=count($territory['percentage_distributions']);

        foreach($territory['percentage_distributions'] as $pd_key=>$pd){

          $overlapped=FALSE;

          foreach($territory['percentage_distributions'] as $pd_inner_key=>$inner_pd){

            if($pd_key!=$pd_inner_key){
              if($pd['stu_range_from'] > $inner_pd['stu_range_from'] && $pd['stu_range_from'] < $inner_pd['stu_range_to']){
                $overlapped=TRUE;
              }elseif($pd['stu_range_to'] > $inner_pd['stu_range_from'] && $pd['stu_range_to'] < $inner_pd['stu_range_to']){
                $overlapped=TRUE;
              }
            }

          }

          if($overlapped){
            throw new Exception("Percentage distribution slab overlapping each other.");
          }

          if($pd_length==($pd_key+1)){

            if(empty((Int) $pd['stu_range_from']) || empty((Float) $pd['percentage'])){
              throw new Exception("Please insert all percentage distribution's from student value with percentage number.");
            }
            
          }else{

            if(empty((Int) $pd['stu_range_from']) || empty((Int) $pd['stu_range_to']) || empty((Float) $pd['percentage'])){
              throw new Exception("Please insert all percentage distribution's from and to student value with percentage number.");
            }

          }

          $pd['stu_range_from']=(Int) $pd['stu_range_from'];
          $pd['stu_range_to']=empty((Int) $pd['stu_range_to'])?NULL:(Int) $pd['stu_range_to'];
          $pd['percentage']=round((Float) $pd['percentage'], 2);

          array_push($temp['percentage_distributions'], $pd);

        } //percentage distributions

      }

      array_push($this->cfg_map['territories'], $temp);

    }

  }

  protected function check_intake_duration_overlapping($intake_from, $intake_to){

    $prev_comm_configs=$this->uni->commission_configs()->get();

    $intake_from=Carbon::parse($intake_from);
    $intake_to=Carbon::parse($intake_to);

    foreach($prev_comm_configs as $prev_comm_config){

      $prev_parsed_config=$prev_comm_config->parsed_comm_configs;

      $prev_intake_from=Carbon::parse($prev_parsed_config->intake_from);
      $prev_intake_to=Carbon::parse($prev_parsed_config->intake_to);

      if($this->id && $this->id==$prev_comm_config->id){
        continue;
      }else{

        if($intake_from->gte($prev_intake_from) && $intake_from->lte($prev_intake_to)){
          throw new Exception("Intake duration overlapping with '{$prev_parsed_config->title}' commission configuration.");
        }

        if($intake_to->gte($prev_intake_from) && $intake_to->lte($prev_intake_to)){
          throw new Exception("Intake duration overlapping with '{$prev_parsed_config->title}' commission configuration.");
        }

        if($intake_from->lte($prev_intake_from) && $intake_to->gte($prev_intake_to)){
          throw new Exception("Intake duration overlapping with '{$prev_parsed_config->title}' commission configuration.");
        }

      }

    }

  }

  public function setUniCourse($uni_course){

    if(is_int($uni_course) || is_string($uni_course)){
      $this->uni_course=UniCourse::find($uni_course);
    }elseif(is_object($uni_course) && $uni_course instanceof UniCourse){
      $this->uni_course=$uni_course;
    }

    if(empty($this->uni_course)){
      throw new Exception("Given university course is not found.");
    }

  }

  protected function checkUniCourseCommission(){

    if($this->uni_course){

     /*  $course_type_regular=get_status('uni_course_type_regular');
      if($this->uni_course->course_type_id != $course_type_regular->id){
        $this->setReturnResult(0.00);
      } */

    }

  }

  public function setAgentStudent(AgentStudent $agent_stu){

    /* if($agent_stu->intake_id!=$this->intake->id){
      throw new Exception("Selected student doesn't belongs to this intake.");
    }else */if($agent_stu->agent_company_id!=$this->agent->id){
      throw new Exception("Selected student doesn't belongs to this agent.");
    }else $this->agent_stu=$agent_stu;

  }

  protected function processIndividualStudentCommission(){

    if($this->agent_stu){

      $tagged_visa_only=get_status('agent_tagged_status_visa_only');

      if($this->agent_stu->agent_tagged_status==$tagged_visa_only->id){
        $this->setReturnResult(5.00);
      }

    }

  }

}