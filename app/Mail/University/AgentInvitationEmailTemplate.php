<?php

namespace App\Mail\University;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

use App\Models\University;
use App\Models\EmailSetting;

class AgentInvitationEmailTemplate extends Mailable{

    use Queueable, SerializesModels;
    public $uni, $info, $suite_email, $email_sections, $auth_user, $subject;

    public function __construct(University $uni, $auth_user, Array $info=[]){
        $this->uni=$uni;
        $this->auth_user=$auth_user;
        $this->info=$info;

        $marketingSuiteEmail= model('MarketingSuiteEmail')::with(
            'email_sections',
        )->where([
            'uni_id' => $uni->id,
            'email_code' => 'agent_invitation',
        ])->first();
        
        $this->suite_email = $marketingSuiteEmail;

        if ($marketingSuiteEmail) {
            $this->subject = "$uni->short_name $marketingSuiteEmail->subject Agent Signup Invitation";
            if ($marketingSuiteEmail->email_sections) {
                $this->email_sections = $marketingSuiteEmail->email_sections;
            }
        } else {
            throw new \Exception("Please setup your agent onboarding email template");
        }

        if (empty($this->email_sections)) {
            throw new \Exception('Invitation email template is missing.');
        }
    }

    public function build(){

        return $this->view('emails.university.agent_invitation_email_template');

    }

}
