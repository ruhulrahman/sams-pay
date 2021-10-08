<?php

namespace App\Http\Controllers\Api\V1\Agent;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\Console\Input\Input;

class AuthController extends Controller{

    public function signup(Request $req){

        $validator=\Validator::make($req->all(), [
            'email'=>'required|unique:users',
            // 'password'=>'required|string|min:8|max:30|required_with:confirm_password|same:confirm_password',
            // 'confirm_password'=>'required|string|min:8|max:30',
            'signup_token'=>'required'
        ]);
  
        if($validator->fails()){
            
            $errors=$validator->errors()->all();
            return response(['msg'=>$errors[0]], 422);
  
        }

        $data = $req->all();
        $arr =[];
        $arr['has_validation_error']=FALSE;

        $v_min = Validator::make($data, ['password' => 'min:8']);
        if ($v_min->fails()) {
            $errors=$v_min->errors()->all();
            return response(['msg'=>$errors[0]], 422);
        }

        $vu = Validator::make($data, ['password' => 'regex:/[A-Z]/']);
        if ($vu->fails()) {
            return response(['msg'=> 'Password must be minimum 1 uppercase letter'], 422);
        }

        $vl = Validator::make($data, ['password' => 'regex:/[a-z]/']);
        if ($vl->fails()) {
            return response(['msg'=> 'Password must be minimum 1 lowercase letter'], 422);
        }

        $vn = Validator::make($data, ['password' => 'regex:/[0-9]/']);
        if ($vn->fails()) {
            return response(['msg'=> 'Password must be minimum 1 number'], 422);
        }

        $vs = Validator::make($data, ['password' => 'regex:/[@$!%*#?&]/']);
        if ($vs->fails()) {
            return response(['msg'=> 'Password must be minimum 1 special character (@$!%*#?&)'], 422);
        }

        if($req->password !=$req->confirm_password){
            return response(['msg'=> 'Confirm Password not match'], 422);
        }

        $agent_invitation=model('AgentInvitation')::where([
            'signup_token'=>$req->signup_token
        ])->whereDate(
            'expire_at', '>=', now()->toDateTimeString()
        )->first();

        if(empty($agent_invitation)){
            return res_msg('Sorry!, invalid signup token.', 403);
        }

        $agent_company=$agent_invitation->agent_company;
        $agent_company->signed_up_at = now()->toDateTimeString();
        $agent_company->update();

        $agent = new User;
        $agent->name = $agent_company->name;
        $agent->email = $req->email;
        $agent->password = Hash::make($req->password);
        $agent->user_type = 'agent';
        $agent->institute_id = $agent_company->id;
        $agent->save(); 

        $agent->tokens()->delete();
        $sanctum_token=$agent->createToken('agent_api_login_token');

        $uni_agent_company=model('UniAgentCompany')::where([
            'uni_id'=>$agent_invitation->university_id,
            'agent_company_id'=>$agent_invitation->agent_company_id
        ])->exists();

        if(empty($uni_agent_company)){
            model('UniAgentCompany')::create([
                'uni_id'=>$agent_invitation->university_id,
                'agent_company_id'=>$agent_invitation->agent_company_id
            ]);
        }

        $agent_invitation->status='signed_up';
        $agent_invitation->update();

        return res_msg('Agent signup process completed successfully!.', 200, [
            'api_token'=>$sanctum_token->plainTextToken,
            'user'=>$agent,
            'agent_company'=>$agent_company
        ]);

    }

    public function password_validation_check(Request $request){


        $data = $request->all();
        $arr =[];
        $arr['has_validation_error']=FALSE;

        $v_min = Validator::make($data, ['password' => 'min:8']);
        if ($v_min->fails()) {
            $arr['character']= 0;
        }else{
            $arr['character']= 1;
        }
        $vl = Validator::make($data, ['password' => 'regex:/[a-z]/']);
        if ($vl->fails()) {
            $arr['lowercase']= 0;
        }else{
            $arr['lowercase']= 1;
        }
        $vu = Validator::make($data, ['password' => 'regex:/[A-Z]/']);
        if ($vu->fails()) {
            $arr['uppercase']= 0;
        }else{
            $arr['uppercase']= 1;
        }
        $vn = Validator::make($data, ['password' => 'regex:/[0-9]/']);
        if ($vn->fails()) {
            $arr['number']= 0;
        }else{
            $arr['number']= 1;
        }
        $vs = Validator::make($data, ['password' => 'regex:/[@$!%*#?&]/']);
        if ($vs->fails()) {
            $arr['symbol']= 0;
        }else{
            $arr['symbol']= 1;
        }

        if($request->password==$request->confirm_password){
            $arr['confirm_password']=1;
        }else{
            $arr['confirm_password']=0;
        }

        foreach ($arr as $key=>$value){

            if($value===0){
                $arr['has_validation_error']=TRUE;
                break;
            }

        }

        return $arr;
    }

    public function login(Request $req){

        $validator=\Validator::make($req->all(), [
            'email'=>'required|email|exists:users,email',
            'password'=>'required|string|min:8|max:30'
        ]);
  
        if($validator->fails()){
            
            $errors=$validator->errors()->all();
            return response(['msg'=>$errors[0]], 422);
  
        }

        $user=model('User')::where([
            'email'=>$req->email,
            'user_type'=>'agent',
            'active'=>1
        ])->first();

        $err_txt='Given credentials do not match with our records';

        if(empty($user)) return res_msg($err_txt, 422); //unauthorised http status code 422;
        if(empty($user->agent)) return res_msg($err_txt, 422);

        if(\Hash::check($req->password, $user->password)){

            $user->tokens()->delete();
            $sanctum_token=$user->createToken('uni_api_login_token');
            return res_msg('User authenticated successfully!.', 200, [
                'api_token'=>$sanctum_token->plainTextToken,
                'user'=>$user,
                'agent_company'=>$user->agent
            ]);

        }else return res_msg($err_txt, 422);

    }

    public function signup_token_verification(Request $req){

        $AgentInvitation = model('AgentInvitation')::with('agent_company')->where('signup_token', $req->signup_token)->first();

        $user_signed_up=model('User')::where([
            'email'=>cn($AgentInvitation, 'agent_company.email', NULL)
        ])->exists();

        if($AgentInvitation){
            return res_msg('Signup token verified successfully', 201, [
                'agent_invit'=>$AgentInvitation,
                'user_signed_up'=>$user_signed_up
            ]);
        }else{
            return res_msg('Signup token not found', 403);
        }
    }

    public function send_reset_link(Request $req){

        $validator=\Validator::make($req->all(), [
            'email'=>'required|email|exists:users,email'
        ]);
  
        if($validator->fails()){
            
            $errors=$validator->errors()->all();
            return response(['msg'=>$errors[0]], 422);
  
        }

        $user = model('User')::where([
            'email'=>$req->email,
            'user_type'=> 'agent',
        ])->first();


        $batchmail_api_token=env('BATCHMAIL_API_TOKEN', NULL);
        $message_stream=env('BATCH_MESSAGE_STREAM', NULL);

        if(empty($message_stream)){
            return res_msg('Batch email message stream id is missing.', 403);
        }

        if(empty($batchmail_api_token)){
          return res_msg('Batch email api credential is missing.', 403);
        }else{
          $postmark_client=new \App\Helpers\Postmark\PostmarkClient($batchmail_api_token);
        }

        $uni=model('University')::first();
        $mail_view=new \App\Mail\Agent\ResetPasswordLink($uni, $user);

        $mail_from='newsletter@samsglobal.co.uk';
        $subject="Reset Password";
        $date_time=now()->toDateTimeString();

        $html_body=$mail_view->render();

        $mail_array=[];

        array_push($mail_array, [
          'To'=>$req->email,
          'Subject'=>$subject,
          'HtmlBody'=>$html_body,
          'From'=>$mail_from,
          'MessageStream'=>$message_stream
        ]);

        $postmark_client->sendEmailBatch($mail_array);

        return res_msg('A password reset link has been sent to your registered email inbox.', 200);
    }
    
    public function set_new_password(Request $req){
        $validator=\Validator::make($req->all(), [
            'email'=>'required|email|exists:password_resets,email',
            'password'=>'required|string|min:8|max:30|required_with:confirm_password|same:confirm_password',
            'confirm_password'=>'required|string|min:8|max:30',
            'password_reset_token'=>'required'
        ]);
        if($validator->fails()){
            
            $errors=$validator->errors()->all();
            return response(['msg'=>$errors[0]], 422);
  
        }

        $password_reset = \DB::table('password_resets')->where('email', $req->email)->first();

        $user = model('User')::where('email', $req->email)->first();

        if(empty($user))return response(['msg'=>'Invalid user!.'], 403);
        

        if (\Hash::check($req->password_reset_token, $password_reset->token)) {

            $user->password = Hash::make($req->password);
            $user->update();

            \DB::table('password_resets')->where('email', $req->email)->delete();
            
            return response(['msg'=>'New password set successfully!.'], 200);
        }else{
            return response(['msg'=>'Invalid reset password token!.'], 403);
        }  


    }
}
