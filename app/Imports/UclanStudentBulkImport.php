<?php

namespace App\Imports;

use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Models\BulkAgentStudent;
use App\Models\UniversityIntake;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Validators\Failure;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class UclanStudentBulkImport
implements
ToModel, WithChunkReading, WithBatchInserts,
SkipsOnError, ShouldQueue, WithHeadingRow,
WithValidation, SkipsOnFailure{

  use SkipsErrors, Importable;

  protected
  $intakes,
  $agents,
  $now,
  $args,
  $verification_status=NULL;

  public function __construct(
    $intakes, $agents, Array $args
  ){

    $this->intakes=$intakes;
    $this->agents=$agents;
    $this->args=(Object) $args;
    $this->now=Carbon::now()->toDateTimeString();
    $this->verification_status=get_status('bulk_verification_student_status_pending');

  }

  public function model(array $row){

    //info($row);

    if(isset($row['banner_code']) && $row['banner_code']){

      $agent=$this->agents->firstWhere(
        'agent_code', $row['banner_code']
      );

    }

    $course_level=$this->args->course_levels->firstWhere(
      'name', $row['course_level']
    );

    if(empty($course_level)){
      $course_level_id=NULL;
    }else{
      $course_level_id=$course_level->id;
    }

    if(empty($agent)){
      $agent_id=NULL;
    }else{
      $agent_id=$agent->id;
    }

    $row_intake=NULL;

    foreach($this->intakes as $intake){

      $intake_month=Carbon::parse($intake->intake_month);

      if(
        $intake_month->year==$row['start_year'] &&
        $intake_month->month==$row['start_month']
      ){
        $row_intake=$intake;
        break;
      }

    }

    if(empty($row_intake)){
      $intake_id=NULL;
      $start_date=NULL;
    }else{
      $intake_id=$row_intake->id;
      $start_date=$row_intake->intake_month;
    }

    /* $intake_month=Carbon::createFromFormat(
      'Y-m-d',
      $row['intake_year'].'-'.$row['intake_month'].'-01'
    )->toDateTimeString(); */

    if(isset($row['is_partner']) && $row['is_partner']){
      $is_partner= Str::lower($row['is_partner']) == 'yes' ? 1 : 0;
    } else {
      $is_partner = 0;
    }

    return new BulkAgentStudent([
      'bulk_intake_id'=>cn($this->args, 'intake.id', NULL),
      'agent_ref_no'=>empty($row['banner_code'])?NULL:$row['banner_code'],
      'first_name'=>empty($row['first_name'])?NULL:$row['first_name'],
      'middle_name'=>empty($row['middle_name'])?NULL:$row['middle_name'],
      'last_name'=>empty($row['last_name'])?NULL:$row['last_name'],
      'start_date'=>$start_date,
      'uni_ref_no'=>$row['student_id'],
      'intake_id'=>$intake_id,
      'uni_id'=>$this->args->user->institute_id,
      'bulk_verification_status_id'=>$this->verification_status->id,
      'agent_company_id'=>$agent_id,
      'added_by'=>$this->args->user->id,
      'created_at'=>$this->now,
      'import_log_id'=>$this->args->bi_log->id,
      'course_level_id'=>$course_level_id,
      'programme_short_name'=>empty($row['programme_short_name'])?NULL:$row['programme_short_name'],
      'subject'=>empty($row['course_name'])?NULL:$row['course_name'],
      'is_partner'=> $is_partner,
    ]);

  }

  public function batchSize():int{
    return 500;
  }

  public function chunkSize():int{
    return 500;
  }

  public function rules(): array{

    return [
      //'banner_code'=>['required'],
      //'first_name'=>['required'],
      //'last_name'=>['required'],
      'start_month'=>['required'],
      'start_year'=>['required'],
      'student_id'=>['required'],
      'course_level'=>['required'],
      //'course_name'=>['required']
    ];

  }

  public function onFailure(Failure ...$failures){
    
  }

}
