<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller{

    public function __construct(){

        $this->middleware('auth', ['except'=>['test_emails','index']]);

    }

    public function index(){

        return view('home');

    }

    public function test_emails(Request $req, $name){

        $email=NULL;

        if($name=="university_send_invitation_email"){

            $uni=model('University')::first();
            $email=new \App\Mail\University\AgentInvitationEmail($uni);
            $email->with([
                  'to_name'=>'Libon',
                  'signup_token'=>'9537e69c-d109-4a67-8a1c-bad25718f72f'
                ]);
        }

        if(empty($email)){
            die('Email test name not specified');
        }else return $email;

    }

}
