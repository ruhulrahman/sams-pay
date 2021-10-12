<?php

namespace App\Mail\Agent;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\University;
use App\Models\EmailSetting;
use Carbon\Carbon;

class WelcomeEmail extends Mailable{

    use Queueable, SerializesModels;
    public $uni, $info, $template;

    public function __construct(University $uni, Array $info=[]){
        $this->uni=$uni;
        $this->info=$info;
        $this->template = EmailSetting::where('uni_id', $uni->id)->first();
        if (empty($this->template)) {
            throw new \Exception('Invitation email template is missing.');
        }
    }

    public function build(){

        return $this->view('emails.agent.welcome_email');

    }

}
