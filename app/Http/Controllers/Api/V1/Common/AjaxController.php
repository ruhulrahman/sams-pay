<?php

namespace App\Http\Controllers\Api\V1\Common;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AjaxController extends Controller
{
    public function get(Request $req, $name)
	{
		if ($name == "countries") {
            $countries = model('Country')::orderBy('name')->get();

			return res_msg('Country list', 200, [
				'countries' => $countries,
			]);
		}

		return response(['msg' => 'Name argument not specified.'], 403);
	}
}
