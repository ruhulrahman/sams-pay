<?php

namespace App\Mail\University;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\University;
use App\Models\User;

use Carbon\Carbon;

class ResetPasswordLink extends Mailable{

    use Queueable, SerializesModels;
    public $uni, $user, $info, $template;

    public function __construct(University $uni, User $user, Array $info=[]){
        $this->uni=$uni;
        $this->user=$user;
        $this->info=$info;

        $token = \Str::random(60);

        \DB::table('password_resets')->insert([
            'email'=>$user->email,
            'token'=> bcrypt($token),
            'created_at'=> Carbon::now(),
        ]);

        $this->info['token']=$token;
    }

    public function build(){

        return $this->view('emails.university.reset_password_link');

    }

}
