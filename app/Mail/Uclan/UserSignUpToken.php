<?php

namespace App\Mail\Uclan;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

use App\Models\User;

class UserSignUpToken extends Mailable{

    use Queueable, SerializesModels;

    public $uni, $user, $redirect_url;

    public function __construct(User $user, $signup_token){

        $this->user=$user;
        $this->uni=$user->university;

        if(empty($this->uni->samspay_url_for_university)){
            throw new \Exception("University's redirect url is missing.");
        }

        $this->redirect_url=$this->uni->samspay_url_for_university."/#/user-signup/".$signup_token;
        
    }

    public function build(){

        return $this->view('emails.uclan.user_signup_token');

    }

}
