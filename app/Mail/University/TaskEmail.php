<?php

namespace App\Mail\University;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\AgentStudentList;

class TaskEmail extends Mailable
{
    use Queueable, SerializesModels;
    public $as_list, $intake, $uni, $redirect_url, $status, $status_msg, $auth_user;

    public function __construct(AgentStudentList $as_list, $status, $status_msg = '', $auth_user){

        $this->as_list=$as_list;
        $this->intake=$as_list->intake;
        $this->uni=cn($as_list, 'intake.university', NULL);

        $this->redirect_url="{$this->uni->samspay_url_for_university}/#/gateway/task-list/";
        $this->status = $status;
        $this->status_msg = $status_msg;
        $this->auth_user = $auth_user;

        //$this->mail_to="asraful3161@gmail.com";

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.university.task_email');
    }
}
