<?php

namespace App\Http\Controllers\Api\V1\University;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\AgentCompaniesImport;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class AjaxController extends Controller
{
	public function get(Request $req, $name)
	{

		$auth_user = $req->user();
		$carbon = new Carbon;

		if ($name == "auth_user_info") {

			return res_msg('Authenticated user information', 200, [
				'auth_user' => $auth_user,
				'countries' => model('Country')::select('id', 'name')->get()
			]);
		} else if ($name == "get_region_countries_list") {

			return res_msg('Region Country data list', 200, [
				'regionCountryList' => model('RegionsCountry')::all()
			]);
		} else if ($name == "get_region_list") {

			return res_msg('Region data list', 200, [
				'regionList' => model('Region')::with('region_countries')->get()
			]);
		} else if ($name == "get_regional_supervisor_list") {

			return res_msg('Region data list', 200, [
				'regionSupervisorList' => model('RegionalSuperVisorSetting')::with(['region', 'user'])->get()
			]);
		} else if ($name == "get_region_dropdown_list") {

			return res_msg('Region data list', 200, [
				'regionList' => model('Region')::select('id', 'title')->get()
			]);
		} else if ($name == "get_uni_users_list") {

			return res_msg('University users data list', 200, [
				'usersList' => model('User')::where('user_type', 'university')->select('id', 'name')->get()
			]);
		} else if ($name == "get_agency_list") {
			$agencyList = model('AgentCompany')::with('country', 'supervisor.user')->get();

			return res_msg('University users data list', 200, [
				'agencyList' => $agencyList
			]);
		}

		return response(['msg' => 'Name argument not specified.'], 403);
	}

	public function post(Request $req, $name)
	{

		$auth_user = $req->user();
		$carbon = new Carbon;

		if ($name == "add_region") {
			$validator = \Validator::make(
				$req->all(),
				[
					'title' => 'required|unique:regions',
					'country_ids' => 'required|array',
				],
				[
					'country_ids.required' => 'Please insert minimum one country from countries dropdown.'
				]
			);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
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
		} else if ($name == "update_region") {
			$validator = \Validator::make(
				$req->all(),
				[
					'title' => 'required',
					// 'title'=>'required|unique:regions',
					'country_ids' => 'required|array',
				],
				[
					'country_ids.required' => 'Please insert minimum one country from countries dropdown.'
				]
			);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$region = model('Region')::find($req->id);
			$region->update([
				'title' => $req->title,
				'added_by' => $auth_user->id,
				'updated_at' => $carbon->now()
			]);

			model('RegionsCountry')::where('region_id', $req->id)->delete();

			foreach ($req->country_ids as $country_id) {
				model('RegionsCountry')::create([
					'region_id' => $region->id,
					'country_id' => $country_id,
					'added_by' => $auth_user->id,
					'created_at' => $carbon->now()
				]);
			}

			return res_msg('Region updated successfully!');
		} else if ($name == "add_regional_supervisor") {
			$validator = \Validator::make($req->all(), [
				'region_id' => 'required',
				'uni_user_id' => 'required',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			model('RegionalSupervisorSetting')::create([
				'region_id' => $req->region_id,
				'uni_user_id' => $req->uni_user_id,
				'added_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			return res_msg('Regional Supervisor created successfully!');
		} else if ($name == "update_regional_supervisor") {
			$validator = \Validator::make($req->all(), [
				'region_id' => 'required',
				'uni_user_id' => 'required',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$RegionalSupervisorSetting = model('RegionalSupervisorSetting')::find($req->id);

			$RegionalSupervisorSetting->update([
				'region_id' => $req->region_id,
				'uni_user_id' => $req->uni_user_id,
				'edited_by' => $auth_user->id,
				'updated_at' => $carbon->now()
			]);

			return res_msg('Regional Supervisor updated successfully!');
		} else if ($name == "add_agency") {

			$validator = Validator::make($req->all(), [
				'agents' => 'required|array',
				'agents.*.country_id' => 'required',
				'agents.*.name' => 'required',
				'agents.*.email' => 'required|email',
				'agents.*.agent_mobile' => 'required|numeric',
				'agents.*.contact_person' => 'required',
				'agents.*.contact_number' => 'required|numeric',
			], [
				'agents.*.country_id.required' => 'Please select all countries from dropdowns.',
				'agents.*.name.required' => 'Please fill the name field.',
				'agents.*.email.required' => 'Please fill the email field.',
				'agents.*.agent_mobile.required' => 'Please fill the agent mobile field.',
				'agents.*.contact_person.required' => 'Please fill the contact person field.',
				'agents.*.contact_number.required' => 'Please fill the contact number field.',
				'agents.*.agent_mobile.numeric' => 'Please enter valid phone number.',
				'agents.*.contact_number.numeric' => 'Please enter valid phone number.',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			foreach ($req->agents as $agent) {
				$country = model('Country')::find($agent['country_id']);
				$regionalCountry = model('RegionsCountry')::where('country_id', $country->id)->first();
				$supervisor = model('RegionalSupervisorSetting')::where('region_id', $regionalCountry->region_id)->first();

				model('AgentCompany')::create([
					'country_id' => $agent['country_id'],
					'supervisor_id' => $supervisor->id,
					'name' => $agent['name'],
					'email' => $agent['email'],
					// 'agent_mobile_country_id' => $country->calling_code,
					'agent_mobile_country_id' => $country->id,
					'agent_mobile' => $agent['agent_mobile'],
					'contact_person' => $agent['contact_person'],
					'contact_number_country_id' => $country->id,
					'contact_number' => $agent['contact_number'],
					'created_at' => $carbon->now()
				]);
			}

			return res_msg('Regional Supervisor created successfully!');
		} else if ($name == "mulitiple_agent_file_upload") {
			info($req->all());

			$validator = Validator::make($req->all(), [
				'file' => 'required|mimes:xlsx',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$file = $req->file('file');

			// Excel::import(new AgentCompaniesImport, $file);
			$agentCompanies = new AgentCompaniesImport;

			$agentCompanies->import($file);

			// info($agentCompanies->getImportedRows());

			return res_msg('Excel file imported successfully!', 201, [
				'imported_list' => $agentCompanies->getImportedRows(),
			]);

		} else if ($name == "agent_file_upload_data") {

			$validator = Validator::make($req->all(), [
				'file' => 'required|mimes:xlsx',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$file = $req->file('file');

			$path = $file->getPathname();
			$data = Excel::load($file)->get();
			$email_exists_data = array();
			$insert_data = array();

			if ($data->count() > 0) {
				foreach ($data->unique('email')->toArray() as $key => $row) {
						$email = $row['email'];
						if (empty($row['email'])) {
							$email = $row['agent_mobile'] . '@gmail.com';
						}

						$country = model('Country')::where('name', $row[0])->first();
						$regionalCountry = model('RegionsCountry')::where('country_id', $country->id)->first();
						$supervisor = model('RegionalSupervisorSetting')::where('region_id', $regionalCountry->region_id)->first();

						$email_exists = model('AgentCompany')::where(
							'email',
							$email
						)->whereNull(
							'deleted_at'
						)->exists();

						if ($email_exists) {
							$email_exists_data[] = array(
								'email'  => $email,
								'agent_mobile'   => $row['agent_mobile']
							);
						} else {
							$insert_data[] = array(
								'country_id' => $country->id,
								'supervisor_id' => $supervisor->id,
								'agent_mobile_country_id' => $country->id,
								'contact_number_country_id' => $country->id,
								'name' => $row['name'],
								'email' => $row['email'],
								'agent_mobile' => $row['agent_mobile'],
								'contact_person' => $row['contact_person'],
								'contact_number' => $row['contact_number'],
								'created_at' => Carbon::now()
							);
						}
				}
			}

			if (!empty($insert_data)) {
				if (count($insert_data) > 102) {
					return res_msg('Maximum data insert 100 rows');
				}
			}

			$insert_data = array();

			return res_msg('Excel importated successfully!', 201, [
				'insert_data' => $insert_data,
				'email_exists_data' => $email_exists_data,
			]);
		} else if ($name == "add_agency_imported_data") {

			$validator = Validator::make($req->all(), [
				'file' => 'required|mimes:xlsx',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$file = $req->file('file');

			$path = $file->getPathname();
			$data = Excel::load($file)->get();
			$email_exists_data = array();
			$insert_data = array();

			if ($data->count() > 0) {
				foreach ($data->unique('email')->toArray() as $key => $row) {
						$email = $row['email'];
						if (empty($row['email'])) {
							$email = $row['agent_mobile'] . '@gmail.com';
						}

						$country = model('Country')::where('name', $row[0])->first();
						$regionalCountry = model('RegionsCountry')::where('country_id', $country->id)->first();
						$supervisor = model('RegionalSupervisorSetting')::where('region_id', $regionalCountry->region_id)->first();

						$email_exists = model('AgentCompany')::where(
							'email',
							$email
						)->whereNull(
							'deleted_at'
						)->exists();

						if ($email_exists) {
							$email_exists_data[] = array(
								'email'  => $email,
								'agent_mobile'   => $row['agent_mobile']
							);
						} else {
							$insert_data[] = array(
								'country_id' => $country->id,
								'supervisor_id' => $supervisor->id,
								'agent_mobile_country_id' => $country->id,
								'contact_number_country_id' => $country->id,
								'name' => $row['name'],
								'email' => $row['email'],
								'agent_mobile' => $row['agent_mobile'],
								'contact_person' => $row['contact_person'],
								'contact_number' => $row['contact_number'],
								'created_at' => Carbon::now()
							);
						}
				}
			}

			if (!empty($insert_data)) {
				if (count($insert_data) > 102) {
					return res_msg('Maximum data insert 100 rows');
				}
			}

			$insert_data = array();

			return res_msg('Excel importated successfully!', 201, [
				'insert_data' => $insert_data,
				'email_exists_data' => $email_exists_data,
			]);
		}

		return response(['msg' => 'Name argument not specified.'], 403);
	}
}
