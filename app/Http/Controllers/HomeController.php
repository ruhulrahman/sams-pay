<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mail;

class HomeController extends Controller{

    public function __construct(){

        $this->middleware('auth', ['except'=>['test_emails','index', 'test', 'index_v2', 'post_contact_us']]);

    }

    public function index(){

        return view('home');

    }

    public function index_v2(){

        $response = \Http::get(url('captcha/api/math'));

        $data=[
            'captcha'=>$response->json()
        ];

        //dd($data);

        return view('index_v2', $data);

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


    public function post_contact_us(Request $req){

        $validator=\Validator::make($req->all(), [ 
            'first_name'=>'required', 
            'last_name'=>'required', 
            'email'=>'required', 
            'phone'=>'required', 
            'message'=>'required',
            'captcha' => "required|captcha_api:{$req->key},math"
        ], [
            'captcha.captcha_api'=>'Please insert valid captcha value.'
        ]);

        if($validator->fails()){
            $errors=$validator->errors()->all();
            return response(['msg'=>$errors[0]], 422);
        }

        $data['first_name'] =$req->first_name;
        $data['last_name'] =$req->last_name;
        $data['email'] =$req->email;
        $data['phone'] =$req->phone;
        $data['message_content'] =$req->message;


        Mail::send('emails.home.contact_our_sales_team',$data, function ($message) use($req) {
            $message->from('sales@samspay.co.uk');
            $message->to('sales@samspay.co.uk')->subject("Contact Form Submission by {$req->email}");
        });
 
        return ['msg'=>'Thanks for contacting us! Our team will get in touch with you soon.']; 

    }

}
