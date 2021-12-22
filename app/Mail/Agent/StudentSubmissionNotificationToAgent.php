<?php

namespace App\Mail\Agent;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

use App\Models\AgentStudentList;
use App\Models\AgentStudent;

class StudentSubmissionNotificationToAgent extends Mailable{

    use Queueable, SerializesModels;

    public $intake, $as_list, $uni, $agent, $submitted_students=0, $subject;

    public function __construct(AgentStudentList $as_list){

        $this->as_list=$as_list;
        $this->intake=$as_list->intake;
        $this->uni=$this->intake->university;
        $this->agent=$as_list->agent_company;

        $this->submitted_students=AgentStudent::where([
            'list_id'=>$as_list->id
        ])->count();

        $this->subject="Student list submission confirmation";
        
    }

    public function build(){

        return $this->view(
            'emails.agent.student_submission_notification_to_agent'
        );

    }

}
