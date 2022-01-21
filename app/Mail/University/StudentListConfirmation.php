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

        $hash_ids=new Hashids('hashids_for_passing_url_id', 32);
        $list_hash_id=$hash_ids->encode($as_list->id);
        $intake_hash_id=$hash_ids->encode($as_list->intake->id);

        $this->redirect_url="{$this->uni->samspay_url_for_agent}/#/intake-wise-student-list/{$list_hash_id}/{$intake_hash_id}";
        $this->future_payment_redirect_url="{$this->uni->samspay_url_for_agent}/#/future-payment-student-list";

        //$this->mail_to="asraful3161@gmail.com";

    }

    public function build(){

        return $this->view('emails.university.student_list_confirmation_v3');

    }
    
}
