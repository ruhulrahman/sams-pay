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

		if($name=="get_region_list"){

			return res_msg('Region data list', 200, [
				'regionList'=>model('Region')::all()
			]);

		}

        return response(['msg'=>'Name argument not specified.'], 403);

	}

	public function post(Request $req, $name){

		$auth_user = $req->user();
		$carbon = new Carbon;

		if ($name=="add_region") {
			$validator=\Validator::make($req->all(), [
				'title'=>'required|unique:regions',
				'country_ids'=>'required|array',
			],
			[
				'country_ids.required' => 'Please insert minimum one country from countries dropdown.'
			]);
	  
			if($validator->fails()){
				
				$errors=$validator->errors()->all();
				return response(['msg'=>$errors[0]], 422);
	  
			}

			$region = model('Region')::create([
				'title' => $req->title,
				'added_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			foreach ($req->country_ids as $country_id) {
				model('RegionsCountry')::create([
					'region_id' => $region->id,
					'country_id' => $country_id,
					'added_by' => $auth_user->id,
					'created_at' => $carbon->now()
				]);
			}

			return res_msg('Region created successfully!');

		}
		
		return response(['msg'=>'Name argument not specified.'], 403);

	}
}
