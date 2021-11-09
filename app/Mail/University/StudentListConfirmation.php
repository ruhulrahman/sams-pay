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

class StudentListConfirmation extends Mailable{

    use Queueable, SerializesModels;
    public $as_list, $agent, $intake, $uni, $redirect_url, $mail_to;

    public function __construct(AgentStudentList $as_list){

        $this->as_list=$as_list;
        $this->agent=$as_list->agent_company;
        $this->intake=$as_list->intake;
        $this->uni=cn($as_list, 'intake.university', NULL);

    }

    public function build(){

        return $this->view('emails.university.student_list_confirmation_v2');

    }
    
}
