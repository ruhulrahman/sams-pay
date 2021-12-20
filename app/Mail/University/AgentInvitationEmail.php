<?php

namespace App\Mail\University;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

use App\Models\University;
use App\Models\EmailSetting;

class AgentInvitationEmail extends Mailable{

    use Queueable, SerializesModels;
    public $uni, $info, $template, $auth_user;

    public function __construct(University $uni, $auth_user, Array $info=[]){
        $this->uni=$uni;
        $this->auth_user=$auth_user;
        $this->info=$info;
        $this->template = EmailSetting::where('uni_id', $uni->id)->first();

        // $marketingSuiteEmail= model('MarketingSuiteEmail')::with(
        //     'email_sectoins',
        // )->where([
        //     'uni_id' => $uni->id,
        //     'email_code' => 'agent_invitation',
        // ])->first();

        // if ($marketingSuiteEmail) {
        //     if ($marketingSuiteEmail->email_sectoins) {
        //         $this->template = $marketingSuiteEmail->email_sectoins[0];
        //     }
        // }

        if (empty($this->template)) {
            throw new \Exception('Invitation email template is missing.');
        }
    }

    public function build(){

        return $this->view('emails.university.agent_invitation_email_v3');

    }

}
