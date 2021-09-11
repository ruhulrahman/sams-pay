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

        $data = new User;
        $data->name = 'name';
        $data->email = $req->email;
        $data->password = Hash::make($req->password);
        $data->user_type = 'agent';
        $data->save(); 

        return res_msg('User created successfully!.', 200);
        
    }
    
}
