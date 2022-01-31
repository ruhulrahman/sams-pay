<?php

namespace App\Mail\University;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\AgentStudentList;
use App\Models\AgentCompany;
use App\Models\University;
use App\Models\UniversityIntake;
use Hashids\Hashids;

class StudentListConfirmation extends Mailable{

    use Queueable, SerializesModels;
    public $as_list, $agent, $intake, $uni, $redirect_url, $future_payment_redirect_url, $tagged_for_future_students;
    

    public function __construct(AgentStudentList $as_list){

        $this->as_list=$as_list;
        $this->agent=$as_list->agent_company;
        $this->intake=$as_list->intake;
        $this->uni=cn($as_list, 'intake.university', NULL);

        

		$io_status_tagged_for_future = get_status('student_io_status_tagged_for_future');	
        $this->tagged_for_future_students = model('AgentStudent')::where([
            'agent_company_id' => $as_list->agent_company_id,
            'io_status' => $io_status_tagged_for_future->id,
        ])->where('list_id', $as_list->id)->get();

        $agent_tagged_status_dispute = get_status('agent_tagged_status_dispute');
        $this->dispute_students = model('AgentStudent')::where([
            'list_id' => $as_list->id,
            'agent_tagged_status' => $agent_tagged_status_dispute->id,
        ])->get();

        $list_hash_id = hash_ids($as_list->id);
		$intake_hash_id = hash_ids($as_list->intake_id);

        $this->confirmed_students_redirect_url="{$this->uni->samspay_url_for_agent}/#/intake-wise-student-list/{$list_hash_id}/{$intake_hash_id}/query?tab=two";
        $this->future_payment_redirect_url="{$this->uni->samspay_url_for_agent}/#/future-payment-student-list";
        $this->disputed_students_redirect_url="{$this->uni->samspay_url_for_agent}/#/intake-wise-student-list/{$list_hash_id}/{$intake_hash_id}/query?tab=three";

        //$this->mail_to="asraful3161@gmail.com";

    }

    public function build(){

        return $this->view('emails.university.student_list_confirmation_v3');

    }
    
}
