<?php

namespace App\Http\Controllers\Api\V1\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
class AuthController extends Controller{

    public function signup(Request $req){

        $validator=\Validator::make($req->all(), [
            'email'=>'required|unique:users',
            'password'=>'required|string|min:8|max:30|required_with:confirm_password|same:confirm_password',
            'confirm_password'=>'required|string|min:8|max:30'
        ]);
  
        if($validator->fails()){
            
            $errors=$validator->errors()->all();
            return response(['msg'=>$errors[0]], 422);
  
        }

        $agent_company = model('AgentCompany')::where('email', $req->email)->first();

        if(empty($agent_company)) return res_msg('Invalid email address!', 422);

        $agent = new User;
        $agent->name = $agent_company->name;
        $agent->email = $req->email;
        $agent->password = Hash::make($req->password);
        $agent->user_type = 'agent';
        $agent->institute_id = $agent_company->id;
        $agent->save(); 

        $agent->tokens()->delete();
        $sanctum_token=$agent->createToken('agent_api_login_token');

        return res_msg('Agent signup process completed successfully!.', 200, [
            'api_token'=>$sanctum_token->plainTextToken,
            'user'=>$agent,
            'agent_company'=>$agent_company
        ]);

    }
    
}
