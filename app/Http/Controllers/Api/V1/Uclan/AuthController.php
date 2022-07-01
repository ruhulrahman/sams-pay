<?php

namespace App\Http\Controllers\Api\V1\Uclan;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller{

    public function login(Request $req){

        $validator=\Validator::make($req->all(), [
            'email'=>'required|email|exists:users,email',
            'password'=>'required|string|min:8|max:30'
        ]);
  
        if($validator->fails()){
            
            $errors=$validator->errors()->all();
            return response(['msg'=>$errors[0]], 422);
  
        }

        $user=model('User')::with('user_permissions.permission')->where([
            'email'=>$req->email,
            'user_type'=>'university',
            'active'=>1
        ])->first();

        $err_txt='Given credentials do not match with our records';

        if(empty($user)) return res_msg($err_txt, 422); //unauthorised http status code 422;
        if(empty($user->university)) return res_msg($err_txt, 422);

        if(\Hash::check($req->password, $user->password)){

            //$user->tokens()->delete();
            $sanctum_token=$user->createToken('uni_api_login_token');

            /* Code Check User is super admin or system admin  */
			$user_is_super_or_system_admin=\DB::table('user_roles')->join(
				'roles', 'user_roles.role_id', '=', 'roles.id'
			)->where([
				'user_roles.user_id'=>$user->id
			])->whereIn(
				'roles.role_code', ['super_admin', 'system_admin']
			)->exists();
			/* End of code to Check User is super admin or system admin  */

			if($user_is_super_or_system_admin){

				$permissions = \DB::table('permits')->where([
					'active'=>1,
					['permits.permit_code', '!=', 'only_territory']
				])->pluck('permit_code');

			}else{

				$permissions = \DB::table('user_roles')->join(
					'role_permits', 'user_roles.role_id', '=', 'role_permits.role_id'
				)->join(
					'permits', 'role_permits.permit_id', '=', 'permits.id'
				)->where([
					'user_roles.id'=>$user->id,
					'permits.active' => 1,
				])->select('permits.permit_code as permit_code')->pluck('permit_code');

			}

            return res_msg('User authenticated successfully!.', 200, [
                'api_token'=>$sanctum_token->plainTextToken,
                'user'=>$user,
                'permission_disable' => config('permission.disable_role_permission'),
                'university'=>$user->university,
                'permissions'=>$permissions,
            ]);

        }else return res_msg($err_txt, 422);

    }

    public function auth_check(){

        $auth_user=auth('sanctum')->check();

        if($auth_user) return res_msg('API Authenticated user.');
        else{
            return res_msg('Sorry! you are logged out from the system.', 401);
        }

    }

    public function get_country_list(){

        $country = model('Country')::all();

        return res_msg('Country list', 200, [
            'country' => $country
        ]);

    }
    
    public function signup(Request $req){

        $validator = Validator::make($req->all(), [
            'email'=>'required|unique:users',
            'password'=>'required|string|min:8|max:30|required_with:confirm_password|same:confirm_password',
            'confirm_password'=>'required|string|min:8|max:30',
            'signup_token'=>'required'
        ]);
  
        if($validator->fails()){
            
            $errors=$validator->errors()->all();
            return response(['msg'=>$errors[0]], 422);
  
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

        $agent = new User;
        $agent->name = $agent_company->name;
        $agent->email = $req->email;
        $agent->password = Hash::make($req->password);
        $agent->user_type = 'agent';
        $agent->institute_id = $agent_company->id;
        $agent->save(); 

        //$agent->tokens()->delete();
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

        return res_msg('Agent signup process completed successfully!.', 200, [
            'api_token'=>$sanctum_token->plainTextToken,
            'user'=>$agent,
            'agent_company'=>$agent_company
        ]);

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
            'user_type'=> 'university',
        ])->whereNotNull('institute_id')->first();

        if(empty($user)) return res_msg("Given email address do not match with our records.", 422);

        $uni=model('University')::find($user->institute_id);

        if(empty($uni)){
            return response(['msg' => 'Found no associated university.'], 403);
        }

        $mail_view=new \App\Mail\University\ResetPasswordLink($uni, $user);

        $mail_from='newsletter@samsglobal.co.uk';
        $subject="Reset Password for SAMS Pay University Portal";

        $html_body=$mail_view->render();

        postmark_tsn_email($mail_from, $req->email, $subject, $html_body);
        
        act_log([
            'code'=>'password_reset_link_requested',
            'model'=> $user,
            'action'=>'Create',
            'subject'=> $user->name." requested password reset link.",
            'user'=> $user
        ]);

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
            
            $uni=model('University')::find($user->institute_id);

            if(empty($uni)){
                return response(['msg' => 'Found no associated university.'], 403);
            }
            
            $mail_view=new \App\Mail\University\AfterPasswordUpdateEmail($uni, $user);
    
            $mail_from='newsletter@samsglobal.co.uk';
            $subject="Your password has been changed";

            $html_body=$mail_view->with([
                'time'=>now()->toDateTimeString()
            ])->render();

            postmark_tsn_email($mail_from, $req->email, $subject, $html_body);

            act_log([
                'code'=>'uni_user_password_reset',
                'model'=>$user,
                'action'=>'Update',
                'subject'=> $user->name." reset new password.",
                'user'=>$user
            ]);

            return response(['msg'=>'New password set successfully!.'], 200);
        }else{
            return response(['msg'=>'Invalid reset password token!.'], 403);
        }  


    }

    public function logout(Request $req){

        $auth_user=auth('sanctum')->user();

        if($auth_user){
            $auth_user->currentAccessToken()->delete();
        }

        return res_msg('User logged out successfully!.');

    }

    public function signup_token_verification(Request $req){

        $password_reset=\DB::table('password_resets')->where([
            'token'=>$req->signup_token
        ])->first();

        if(empty($password_reset)){
            return res_msg('Invalid signup token', 422);
        }

        $user=model('User')::where([
            'email'=>$password_reset->email
        ])->first();

        if($user){
            return res_msg('Signup token verified successfully', 201, [
                'email'=>$user->email
            ]);
        }else{
            return res_msg('Signup token not found', 403);
        }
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

    public function user_signup(Request $req){

        $validator=\Validator::make($req->all(), [
            'email'=>'required|exists:users',
            'password'=>'required|string|min:8|max:30',
            'signup_token'=>'required'
        ]);
  
        if($validator->fails()){
            
            $errors=$validator->errors()->all();
            return response(['msg'=>$errors[0]], 422);
  
        }

        $vu = Validator::make($req->all(), ['password' => 'regex:/[A-Z]/']);

        if($vu->fails()){
            return response(['msg'=> 'Password must be minimum 1 uppercase letter'], 422);
        }

        $password_reset=\DB::table('password_resets')->where([
            'token'=>$req->signup_token
        ])->first();

        if(empty($password_reset)){
            return res_msg('Invalid signup token', 422);
        }

        $user=model('User')::where([
            'email'=>$password_reset->email
        ])->first();

        if(empty($user)){
            return res_msg('Signup token not found', 403);
        }

        $user->active=1;
        $user->password=bcrypt($req->password);
        $user->update();

        \DB::table('password_resets')->where([
            'email'=>$user->email
        ])->delete();

        return res_msg('User signup process completed successfully!.');

    }

}
