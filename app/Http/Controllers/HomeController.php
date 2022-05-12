<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller{

    public function __construct(){

        $this->middleware('auth', ['except'=>['test_emails','index', 'test', 'index_v2']]);

    }

    public function index(){

        return view('home');

    }

    public function index_v2(){

        return view('index_v2');

    }

    public function test(){
        
        $intake=model('UniversityIntake')::find(10);
        $agent=model('AgentCompany')::find(58);

        return res_msg('Agent commission percentage', 200, [
            'percentage'=>get_commission($intake, $agent)
        ]);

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

        }elseif($name=="student_list_confirmation"){

            $as_list=model('AgentStudentList')::find(10);
            $email=new \App\Mail\University\StudentListConfirmation($as_list);

        }elseif($name=="disputed_notification_email"){

            $intake=model('UniversityIntake')::find(1);
            $as=model('AgentStudent')::find(22);
            
            $email=new \App\Mail\Uclan\DisputeNotificationEmail(
                $intake, $as
            );

        }elseif($name=="as_list_request_communication_email"){

            $comm=model('StudentListRequest')::first();
            $uni=model('University')::first();
            $agent_company=model('AgentCompany')::first();
            
            $email=new \App\Mail\Uclan\AsListCommunicationEmail(
                $comm, $uni, $agent_company, '#'
            );

        }elseif($name=="as_list_request_communication_reply_email"){

            $comm=model('StudentListRequestComment')::first();
            $uni=model('University')::first();
            $agent_company=model('AgentCompany')::first();
            
            $email=new \App\Mail\Uclan\AsListCommunicationReplyEmail(
                $comm, $uni, $agent_company, '#'
            );

        }elseif($name=="bulk_verification_result_email"){

            $intake=model('UniversityIntake')::find(2);
            $am=model('User')::find(63);
            
            $email=new \App\Mail\Uclan\BulkVerificationResultEmail(
                $intake, $am
            );

        }

        if(empty($email)){
            die('Email test name not specified');
        }else return $email;

    }

}
