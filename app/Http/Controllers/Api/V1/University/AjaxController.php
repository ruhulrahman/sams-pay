<?php

namespace App\Http\Controllers\Api\V1\University;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AjaxController extends Controller{
	public function get(Request $req, $name){

		$auth_user=$req->user();
        $carbon=new Carbon;

		if($name=="auth_user_info"){

			return res_msg('Authenticated user information', 200, [
				'auth_user'=>$auth_user,
				'countries'=>model('Country')::select('id', 'name')->get()
			]);

		}

        return response(['msg'=>'Name argument not specified.'], 403);

	}

	public function post(Request $req, $name){

		$auth_user=$req->user();
		$carbon=new Carbon;

		return response(['msg'=>'Name argument not specified.'], 403);

	}
}
