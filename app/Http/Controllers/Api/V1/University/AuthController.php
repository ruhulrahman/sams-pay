<?php

namespace App\Http\Controllers\Api\V1\University;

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

        $user=model('User')::where([
            'email'=>$req->email,
            'user_type'=>'university',
            'active'=>1
        ])->first();

        $err_txt='Given credentials do not match with our records';

        if(empty($user)) return res_msg($err_txt, 422); //unauthorised http status code 422;
        if(empty($user->university)) return res_msg($err_txt, 422);

        if(\Hash::check($req->password, $user->password)){

            $user->tokens()->delete();
            $sanctum_token=$user->createToken('uni_api_login_token');

            return res_msg('User authenticated successfully!.', 200, [
                'api_token'=>$sanctum_token->plainTextToken,
                'user'=>$user,
                'university'=>$user->university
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

        return res_msg('Agent signup process completed successfully!.', 200, [
            'api_token'=>$sanctum_token->plainTextToken,
            'user'=>$agent,
            'agent_company'=>$agent_company
        ]);

    }
}
