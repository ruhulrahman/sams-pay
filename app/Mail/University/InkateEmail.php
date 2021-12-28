<?php

namespace App\Mail\University;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

use App\Models\University;
use App\Models\EmailSetting;
use App\Models\UniversityIntake;

class InkateEmail extends Mailable{

    use Queueable, SerializesModels;
    public $uni, $intake, $info, $auth_user, $template, $email_suite, $email_sections;

    public function __construct(University $uni, UniversityIntake $intake, $auth_user, Array $info=[]){
        $this->uni=$uni;
        $this->intake=$intake;
        $this->info=$info;
        $this->auth_user=$auth_user;
        
        $marketingSuiteEmail= model('MarketingSuiteEmail')::with(
            'email_sections',
        )->where([
            'uni_id' => $uni->id,
            'email_code' => 'intake_invitation',
        ])->first();

        $this->email_suite = $marketingSuiteEmail;

        if ($marketingSuiteEmail) {
            $this->subject = "$uni->short_name $marketingSuiteEmail->subject";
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

        return $this->view('emails.university.intake_email');

    }

}
