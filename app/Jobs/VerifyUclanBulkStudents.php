<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use DB;
use Carbon\Carbon;

use App\Models\UniversityIntake;
use App\Models\AgentStudent;
use App\Models\BulkAgentStudent;

class VerifyUclanBulkStudents implements ShouldQueue{

  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

  protected
    $intake, 
    $verified,
    $intake_not_matched,
    $agent_not_matched,
    $student_not_matched,
    $agent_tagged;

    public function __construct(UniversityIntake $intake){

      $this->intake=$intake;

      $this->verified=get_status('bulk_verification_student_status_verified');

      $this->intake_not_matched=get_status(
        'bulk_verification_student_status_intake_not_matched'
      );

      $this->agent_not_matched=get_status(
        'bulk_verification_student_status_agent_not_matched'
      );

      $this->student_not_matched=get_status(
        'bulk_verification_student_status_student_not_matched'
      );

      $this->agent_tagged=get_status('agent_tagged_status_confirmed');

    }

    public function handle(){

      $carbon=new Carbon;

      $i=$this->intake;

      $bas_qb=BulkAgentStudent::where([
          'bulk_intake_id'=>$i->id,
      ]);

      foreach($bas_qb->cursor() as $bas){

        if($bas->bulk_intake_id!=$bas->intake_id){

          $bas->update([
            'bulk_verification_status_id'=>$this->intake_not_matched->id
          ]);

        }else{

          $matched_students=AgentStudent::where([
            'intake_id'=>$bas->intake_id
          ])->orWhere([
            'uni_ref_no'=>$bas->uni_ref_no
          ])->orWhere([
            'agent_company_id'=>$bas->agent_company_id
          ])->get();

          if($matched_students->isEmpty()){
            $bas->update([
              'bulk_verification_status_id'=>$this->student_not_matched->id
            ]);
            continue;
          }

          $as=$matched_students->where(
            'intake_id', $bas->intake_id
          )->where(
            'uni_ref_no', $bas->uni_ref_no
          )->where(
            'agent_company_id', $bas->agent_company_id
          )->first();

          if($as){

            $bas->update([
              'bulk_verification_status_id'=>$this->verified->id,
              'duplicate_student_id'=>$as->id,
              'verified_at'=>$carbon->now()
            ]);

            if(
              !$as->agent_tagged_status &&
              ((!$as->dispute_status && !$as->duplicate_exists) ||
              ($as->dispute_status && !$as->duplicate_exists))
            ){

              $as->update([
                'verified_at' => $carbon->now(),
                'agent_tagged_status'=>$this->agent_tagged->id
              ]);

            }else{

              $as->update([
                'verified_at' => $carbon->now()
              ]);

            }

            continue;

          }

          $as=$matched_students->where(
            'intake_id', '!=', $bas->intake_id
          )->where(
            'uni_ref_no', $bas->uni_ref_no
          )->where(
            'agent_company_id', $bas->agent_company_id
          )->first();

          if($as){

            $bas->update([
              'bulk_verification_status_id'=>$this->intake_not_matched->id
            ]);

            continue;

          }

          $as=$matched_students->where(
            'intake_id',$bas->intake_id
          )->where(
            'agent_company_id', '!=', $bas->agent_company_id
            )->where(
            'uni_ref_no', $bas->uni_ref_no
          )->first();

          if($as){

            $bas->update([
              'bulk_verification_status_id'=>$this->agent_not_matched->id
            ]);

            continue;

          }

          $bas->update([
            'bulk_verification_status_id'=>$this->student_not_matched->id
          ]);

        }

      }
        
    }

}
