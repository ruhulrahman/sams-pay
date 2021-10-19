<?php

namespace App\Mail\University;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\University;
use App\Models\User;
use App\Models\EmailSetting;
use Carbon\Carbon;

class AfterPasswordUpdateEmail extends Mailable{

    use Queueable, SerializesModels;
    public $uni, $user, $info, $template;

    public function __construct(University $uni, User $user, Array $info=[]){
        $this->uni=$uni;
        $this->user=$user;
        $this->info=$info;
        // $this->template = EmailSetting::where('uni_id', $uni->id)->first();
        // if (empty($this->template)) {
        //     throw new \Exception('Invitation email template is missing.');
        // }
    }

    public function build(){

        return $this->view('emails.university.after_password_update_email');

    }

}
