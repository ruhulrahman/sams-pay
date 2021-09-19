<?php

namespace App\Http\Controllers\Api\V1\University;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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
    
}
