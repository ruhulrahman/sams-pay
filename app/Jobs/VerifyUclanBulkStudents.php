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
use App\Models\User;
use App\Models\AgentCompany;
use App\Models\AgentStudent;
use App\Models\AgentStudentList;
use App\Models\BulkAgentStudent;
use App\Models\UniCourseTuitionFee;
use App\Models\UniCourse;

use App\Helpers\ProcessUclanCommission;
use App\Helpers\SendMailViaDbConfig;

use App\Mail\Uclan\BulkVerificationResultEmail;
use App\Mail\Uclan\BulkVerificationFirstNotification;
use App\Mail\Uclan\BulkVerificationSecondNotification;
use App\Mail\Uclan\BulkVerificationThirdNotification;

class VerifyUclanBulkStudents implements ShouldQueue{

  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

  protected
    $user,
    $intake, 
    $verified,
    $intake_not_matched,
    $agent_not_matched,
    $student_not_matched,
    $agent_tagged,
    $enroll_status,
    $not_enrolled_status,
    $io_status_on_hold;

    public function __construct(UniversityIntake $intake, User $user){

      $this->user=$user;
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
      $this->enroll_status=get_status('student_enroll_status_enrolled');
      $this->not_enrolled_status=get_status('student_enroll_status_not_enrolled');
      $this->io_status_on_hold=get_status('student_io_status_on_hold');
      $this->io_status_no_commission=get_status('student_io_status_no_commission');


    }

    public function handle(){

      $carbon=new Carbon;
      $as_not_tagged_status=get_status('agent_tagged_status_not_tagged');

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

          /* $matched_students=AgentStudent::where([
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
           */

          $as=AgentStudent::where(
            'intake_id', $bas->intake_id
          )->where(
            'uni_ref_no', $bas->uni_ref_no
          )->whereNotNull(
            'list_id'
          )->first();

          if($as){

            $bas->update([
              'bulk_verification_status_id'=>$this->verified->id,
              'duplicate_student_id'=>$as->id,
              'verified_at'=>$carbon->now()
            ]);

            if(
              /* !$as->agent_tagged_status && */
              ((!$as->dispute_status && !$as->duplicate_exists) ||
              ($as->dispute_status && !$as->duplicate_exists))
            ){

              $as->verified_at=$carbon->now();

              /* $as->update([
                'verified_at'=>$carbon->now(),
                'agent_tagged_status'=>$this->agent_tagged->id,
                'student_enrollment_status'=>$this->enroll_status->id
              ]); */

              if(
                $bas->agent_company_id && $as->agent_company_id==$bas->agent_company_id
              ){
                $as->agent_tagged_status=$this->agent_tagged->id;
                $as->student_enrollment_status=$this->enroll_status->id;
              }else{
                $as->agent_tagged_status=$as_not_tagged_status->id;
                $as->student_enrollment_status=$this->not_enrolled_status->id;
              }

              $as->is_partner = $bas->is_partner;
              
              if ($as->is_partner == $bas->is_partner) {
                $as->io_status = $this->io_status_no_commission->id;
              }

              $as->update();

            }else{

              $as->verified_at=$carbon->now();

              if(!$as->student_enrollment_status){
                $as->student_enrollment_status=$this->enroll_status->id;
              }

              if(!$as->io_status){
                $as->io_status=$this->io_status_on_hold->id;
              }

              $as->update();

            }

            $this->set_programme_and_commission($bas, $as);

            continue;

          }

          /* 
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
          */

          $bas->update([
            'bulk_verification_status_id'=>$this->student_not_matched->id
          ]);

        }

      } //end of the bas list foreach loop

      $this->set_unverified_as_not_tagged();

      $intake_verified=get_status('bulk_student_verified');

			$this->intake->update([
				'bulk_verification_status_id' => $intake_verified->id,
				'updated_by' => $this->user->id,
				'updated_at' => $carbon->now()
			]);

			act_log([
				'code'=>'act_log_bulk_as_verified',
				'model'=>$this->intake,
				'action'=>'Update',
				'subject'=>"Intake bulk student verified",
				'user'=>$this->user
			]);

      $this->send_verification_result_email_v2();
        
    }

    protected function set_programme_and_commission(
      BulkAgentStudent $bas, AgentStudent $as
    ){

      $uni=$this->intake->university;
      $agent=$as->agent_company;

      if(empty($bas->programme_id) && $bas->programme_short_name){

        $uni_course=UniCourse::where([
          'short_name'=>$bas->programme_short_name
        ])->first();

        if($uni_course){
          $bas->programme_id=$uni_course->id;
          $bas->update();
        }

      }elseif($bas->programme_id && empty($bas->programme_short_name)){

        $uni_course=UniCourse::find($bas->programme_id);

        if($uni_course){
          $bas->programme_short_name=$uni_course->short_name;
          $bas->update();
        }

      }

      $as->course_level_id=$bas->course_level_id;

      if($bas->programme_id){

        $as->programme_id=$bas->programme_id;
        

        $uni_course_tuition_fee=UniCourseTuitionFee::where([
          'course_id'=>$bas->programme_id
        ])->whereDate(
          'session_start_date', '<=', $bas->start_date
        )->whereDate(
          'session_end_date', '>=', $bas->start_date
        )->first();

        if($uni_course_tuition_fee/*  && empty($as->tuition_fee) */){

          $as->tuition_fee=$uni_course_tuition_fee->tuition_fees;

          $uclan_comm=ProcessUclanCommission::init($uni, $agent);

          $uclan_comm->setAgentStudent($as);
          
          $uclan_comm->setUniCourse($bas->programme_id);  
          $ulcan_commission=$uclan_comm->getPreIoStatusCommission();

          if($ulcan_commission->percentage > 0){
            $commission=($as->tuition_fee * ($ulcan_commission->percentage / 100));
          }else{
            $commission = 0;
          }

          $as->commissionable_tuition_fee=$as->tuition_fee;
          $as->commission_percentage=$ulcan_commission->percentage;
          $as->commission=$commission;

        }

        
      }
      
      $as->update();
      
    }

    protected function set_unverified_as_not_tagged(){

      $as_not_tagged_status=get_status('agent_tagged_status_not_tagged');
      $as_not_enrolled_status=get_status('student_enroll_status_not_enrolled');

      AgentStudent::where([
        'intake_id'=>$this->intake->id
      ])->whereNotNull(
        'list_id'
      )->whereNull(
        'agent_tagged_status'
      )->update([
        'agent_tagged_status'=>$as_not_tagged_status->id,
        'student_enrollment_status'=>$as_not_enrolled_status->id
      ]);

    }

    protected function send_verification_result_email(){

      $agent_ids=AgentStudentList::where([
        'intake_id'=>$this->intake->id
      ])->pluck('agent_company_id');

      $acc_mgrs=User::whereIn(
        'id', AgentCompany::whereIn(
          'id', $agent_ids
        )->pluck('account_manager_id')
      )->get();

      foreach($acc_mgrs as $am){

        $mail_view=new BulkVerificationResultEmail($this->intake, $am);

        $html_body=$mail_view->render();
  
        try{
  
          $mail=new SendMailViaDbConfig(
            $this->intake->university,
            "Bulk Verification Notification"
          );
  
          $mail->setBody(
            $html_body
          )->setRecipient(
            $am->email
          )->send();
  
        }catch(\Exception $ex){					
          info($ex->getMessage());			
        }

      } //End of foreach

    }

    protected function send_verification_result_email_v2(){

      $agent_ids=AgentStudentList::where([
        'intake_id'=>$this->intake->id
      ])->pluck('agent_company_id');

      $acc_mgrs=User::whereIn(
        'id', AgentCompany::whereIn(
          'id', $agent_ids
        )->pluck('account_manager_id')
      )->get();

      $deadline=now()->addDays(14);

      foreach($acc_mgrs as $am){
        
        $mail_view=new BulkVerificationFirstNotification($this->intake, $am, $deadline);

        $html_body=$mail_view->render();
  
        try{
  
          $mail=new SendMailViaDbConfig(
            $this->intake->university,
            "Check your agent commission status"
          );
  
          $mail->setBody(
            $html_body
          )->setRecipient(
            $am->email
          )->send();
  
        }catch(\Exception $ex){					
          info($ex->getMessage());			
        }

      } //End of foreach

      $this->setup_reminder_cronjob($acc_mgrs, $deadline);

    }

    protected function setup_reminder_cronjob($acc_mgrs, $deadline){

      /* Code to set seconf and third reminder cronjob */

      $second_email_args=[];
      $third_email_args=[];

      foreach($acc_mgrs as $am){

        $second_mail=new BulkVerificationSecondNotification($this->intake, $am, $deadline);
        $third_mail=new BulkVerificationThirdNotification($this->intake, $am, $deadline);

        $second_email_arg=[
          'email_data'=>serialize($second_mail),
          'recipient'=>$am->email,
          'subject'=>"Reminder - Check your agent commission status"
        ];

        $third_email_arg=[
          'email_data'=>serialize($third_mail),
          'recipient'=>$am->email,
          'subject'=>"Final Reminder - Check your agent commission status"
        ];

        array_push($second_email_args, $second_email_arg);
        array_push($third_email_args, $third_email_arg);

      } //End of foreach

      model('EmailsCronJob')::create([
        'uni_id' => $this->intake->uni_id,
        'email_class' =>'App\Mail\BulkVerificationSecondNotification',
        'email_arguments' =>json_encode($second_email_args),
        'due_date'=>now()->addDays(5),
        'created_at'=>now(),
      ]);

      model('EmailsCronJob')::create([
        'uni_id' => $this->intake->uni_id,
        'email_class' =>'App\Mail\BulkVerificationThirdNotification',
        'email_arguments' =>json_encode($third_email_args),
        'due_date'=>now()->addDays(10),
        'created_at'=>now(),
      ]);

      /* End of Code to set seconf and third reminder cronjob */

    }

}
