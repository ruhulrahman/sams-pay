<?php

namespace App\Mail\University;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use App\Models\MarketingSuiteEmail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class SubmitStudentListReminderMail extends Mailable
{
    use Queueable, SerializesModels;
    public $suite_email, $email_sections, $intake, $receiver, $agent_company, $uni, $redirect_url;

    public function __construct(MarketingSuiteEmail $suite_email, $email_sections, $university){

        $this->suite_email = $suite_email;
        $this->email_sections = $email_sections;
        $this->uni = $university;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.university.submit_student_list_reminder');
    }
}
