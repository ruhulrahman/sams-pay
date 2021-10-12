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
    public $uni, $intake, $info, $template;

    public function __construct(University $uni, UniversityIntake $intake, Array $info=[]){
        $this->uni=$uni;
        $this->intake=$intake;
        $this->info=$info;
        $this->template = EmailSetting::where('uni_id', $uni->id)->first();
        if (empty($this->template)) {
            throw new \Exception('Invitation email template is missing.');
        }
    }

    public function build(){

        return $this->view('emails.university.intake_email');

    }

}
