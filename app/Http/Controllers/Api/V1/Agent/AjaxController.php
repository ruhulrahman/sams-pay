<?php

namespace App\Http\Controllers\Api\V1\Agent;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\AgentCompaniesImport;
use App\Imports\AgentStudentImport;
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
				'countries' => model('Country')::select('id', 'name')->get(),
				'course_level' => model('CourseLevel')::where('status', 1)->get()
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
		} else if ($name == "get_student_list") {

			// $per_page=3;
	  //       $current_page=1;

	  //       if(request()->query('page')) $current_page=(int) request()->query('page');

	  //       if($current_page > 1) $skip=$per_page*($current_page-1);
	  //       else $skip=0;

	  //       $qb=model('AgentStudent')::with('country','course_level_data');

			// if($req->country_id){
			// 	$qb->where('country_id', $req->country_id);
			// }

			// if($req->name){
			// 	$qb->where('first_name', 'like', '%'.$req->name.'%');
			// }

	  //       $total_row=(clone $qb)->count();
	  //       $qbd=$qb->skip($skip)->take($per_page)->get();

	  //       $result=[];

	  //       return laravel_paginate_array(
	  //           $total_row,
	  //           $per_page,
	  //           $current_page,
	  //           $qbd->toArray()
	  //       );

			$studentList=model('AgentStudent')::with('country','course_level_data')->get();
			return res_msg('Agent student data list', 200, [
				'studentList' => $studentList
			]);
		} else if ($name == "get_agency_list") {
			$agencyList = model('AgentCompany')::with('country', 'supervisor.user')->get();

			return res_msg('University users data list', 200, [
				'agencyList' => $agencyList
			]);
		} else if ($name == "get_university_list") {
			$list = model('University')::all();

			return res_msg('University data list', 200, [
				'list' => $list
			]);
		} else if ($name == "get_course_level_list") {
			$list = model('CourseLevel')::where('status', 1)->get();

			return res_msg('Course level data list', 200, [
				'list' => $list
			]);
		} else if ($name == "get_university_course_level_list") {
			$list = model('UniversityCourseLevel')::with('university', 'course_level')->get();

			return res_msg('University course level data list', 200, [
				'list' => $list
			]);
		} else if ($name == "get_university_intake_list") {
			$list = model('UniversityIntake')::with('university')->get();

			return res_msg('University intake data list', 200, [
				'list' => $list
			]);
		}else if ($name == "get_company_university_intake_list") {
			if ($req->agent_company_id) {
				$uni_ids = model('AgentInvitation')::where('agent_company_id',$req->agent_company_id)->pluck('university_id')->toArray();
			}else{
				$uni_ids = model('AgentInvitation')::where('agent_company_id',$auth_user->institute_id)->pluck('university_id')->toArray();
			}
			$list = model('UniversityIntake')::whereIN('uni_id',$uni_ids)->get();
			return res_msg('University intake data list', 200, [
				'list' => $list
			]);
		} else if ($name == "delete_intake_data") {
			$list = model('UniversityIntake')::find($req->id)->delete();

			return res_msg('University intake data deleted successfully', 200, [
				'list' => $list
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
		} else if ($name == "add_student") {

			$validator = Validator::make($req->all(), [
				'students' => 'required|array',
				'students.*.uni_ref_no' => 'required',
				'students.*.first_name' => 'required',
				'students.*.last_name' => 'required',
				'students.*.email' => 'required|email',
				'students.*.dob' => 'required',
				'students.*.mobile' => 'required|numeric',
				'students.*.gender' => 'required',
				'students.*.passport_no' => 'required',
				'students.*.nationality_id' => 'required',
				'students.*.intake_id' => 'required',
				'students.*.course_level_id' => 'required',
				'students.*.subject_name' => 'required',
				'students.*.tuition_fee' => 'required',
				'students.*.progression' => 'required',
				'students.*.commission_type' => 'required',
			]
			, [
				'students.*.uni_ref_no.required' => 'Please fill the uni ref no field.',
				'students.*.first_name.required' => 'Please fill the first name field.',
				'students.*.last_name.required' => 'Please fill the last name field.',
				'students.*.email.required' => 'Please fill the email field.',
				'students.*.email.email' => 'Enter valid email address.',
				'students.*.dob.required' => 'Please fill the dob field.',
				'students.*.mobile.required' => 'Please fill the mobile field.',
				'students.*.mobile.numeric' => 'Please enter valid mobile.',
				'students.*.gender.required' => 'The gender field is required.',
				'students.*.passport_no.required' => 'Please fill the passport no field.',
				'students.*.nationality_id' => 'Please select nationality.',
				'students.*.intake_id' => 'Please select intake.',
				'students.*.course_level_id' => 'Please select course level.',
				'students.*.subject_name' => 'Please fill the subject name field.',
				'students.*.tuition_fee' => 'Please fill the tuition fee field.',
				'students.*.progression' => 'The progression field is required.',
				'students.*.commission_type' => 'Please fill the commission type field.',
			]
			);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}
			foreach ($req->students as $student) {
				$student_data = model('AgentStudent')::create([
					'uni_ref_no' => $student['uni_ref_no'],
					'agent_company_id' => $auth_user->institute_id,
					'country_id' => $student['nationality_id'],
					'first_name' => $student['first_name'],
					'last_name' => $student['last_name'],
					'email' => $student['email'],
					'dob' => now()->parse($student['dob']),
					'mobile_country_id' => $student['nationality_id'],
					'mobile' => $student['mobile'],
					'gender' => $student['gender'],
					'passport_no' => $student['passport_no'],
					'intake_id' => $student['intake_id'],
					'course_level_id' => $student['course_level_id'],
					'subject' => $student['subject_name'],
					'tuition_fee' => $student['tuition_fee'],
					'progression' => $student['progression'],
					'commission_type' => $student['commission_type'],
					'added_by' => $auth_user->id,
					'created_at' => $carbon->now()
				]);
				$list_data = model('AgentStudentList')::where('intake_id',$student['intake_id'])->where('agent_company_id',$auth_user->institute_id)->first();
				if (empty($list_data)) {
					$agent_list = model('AgentStudentList')::create([
						'intake_id'=>$student['intake_id'],
						'agent_company_id'=>$auth_user->institute_id,
						'added_by'=>$auth_user->id,
						'created_at' => $carbon->now()
					]);
					$agent_list->list_code='L'.now()->format('Y').'A'.$agent_list->id;
					$agent_list->update();
					$student_data->list_id = $agent_list->id;
				}else{
					$student_data->list_id = $list_data->id;
				}
				$student_data->student_no='S'.str_pad($student_data->id, 4, '0', STR_PAD_LEFT);
				$student_data->update();
			}

			return res_msg('Student created successfully!');
		} else if ($name == "mulitiple_agent_student_excel_file_import") {

			$validator = Validator::make($req->all(), [
				'file' => 'required|mimes:xlsx',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$file = $req->file('file');

			$agent_student_import = new AgentStudentImport;

			$agent_student_import->import($file);

			$imported_data = $agent_student_import->getImportedRows();

	        $validator = Validator::make($imported_data, [
	            'data_array'=> 'required|array',
	            'data_array.*.uni_ref_no' => 'required',
	            'data_array.*.first_name' => 'required',
	            'data_array.*.last_name' => 'required',
	            // 'data_array.*.start_date' => 'required|date|date_format:d-M-Y',
	            'data_array.*.dob' => 'required|date',
	            'data_array.*.country_id' => 'required',
	            'data_array.*.subject' => 'required',
	        ]);

	        if ($validator->fails()) {

	            $errors = $validator->errors()->all();
	            return response(['msg' => $errors[0]], 422);
	        }
			

			foreach ($imported_data['data_array'] as $agent_student) {
				$agent_student_data = model('AgentStudent')::create([
					'uni_ref_no' => $agent_student['uni_ref_no'],
					'first_name' => $agent_student['first_name'],
					'last_name' => $agent_student['last_name'],
					'dob' => $agent_student['dob'],
					'country_id' => $agent_student['country_id'],
					'subject' => $agent_student['subject'],
					'added_by' => $auth_user->id,
					'created_at' => $carbon->now()
				]);
			}

			act_log([
				'code'=>'agent_student_addition',
				'model'=>$agent_student_data,
				'action'=>'Add',
				'subject'=> count($imported_data['data_array']).' Agent student added successfully!.',
				'user'=>$auth_user,
			]);

			return res_msg('Agent student Excel file imported successfully!', 201, [
				'success' => true,
			]);

		} else if ($name == "update_agency_general_data") {
			$validator = \Validator::make($req->all(), [
				'company_name' => 'required',
				'admin_email' => 'required',
				'primary_phone' => 'required',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$agent_company = model('AgentCompany')::find($req->id);

			$agent_company->update([
				'name' => $req->company_name,
				'email' => $req->admin_email,
				'agent_mobile' => $req->primary_phone,
				'signup_setup_completed' => 1,
				'updated_at' => $carbon->now()
			]);

			return res_msg('Updated successfully!');
		} else if ($name == "add_university_course_level") {

			$validator = Validator::make($req->all(), [
				'university_id' => 'required',
				'course_level_id' => 'required',
			], [
				'university_id.required' => 'Please select university from dropdowns.',
				'course_level_id.required' => 'Please select course from dropdowns.',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			model('UniversityCourseLevel')::create([
				'university_id' => $req->university_id,
				'course_level_id' => $req->course_level_id,
				'created_at' => $carbon->now()
			]);

			return res_msg('University course level created successfully!');
		} else if ($name == "add_university_course_level") {

			$validator = Validator::make($req->all(), [
				'university_id' => 'required',
				'course_level_id' => 'required',
			], [
				'university_id.required' => 'Please select university from dropdowns.',
				'course_level_id.required' => 'Please select course from dropdowns.',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$UniversityCourseLevel = model('UniversityCourseLevel')::find($req->id);

			$UniversityCourseLevel->update([
				'university_id' => $req->university_id,
				'course_level_id' => $req->course_level_id,
				'created_at' => $carbon->now()
			]);

			return res_msg('University course level updated successfully!');
		} else if ($name == "add_university_intake") {

			$validator = Validator::make($req->all(), [
				'uni_id' => 'required',
				'name' => 'required',
				'start_date' => 'required',
				'end_date' => 'required',
			], [
				'uni_id.required' => 'Please select university from dropdown.',
				'name.required' => 'Please fill the name field.',
				'start_date.required' => 'Please select end date from date picker',
				'end_date.required' => 'Please select end date from date picker',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			model('UniversityIntake')::create([
				'uni_id' => $req->uni_id,
				'name' => $req->name,
				'intake_month' => $req->start_date,
				'start_date' => $req->start_date,
				'end_date' => $req->end_date,
				'created_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			return res_msg('University intake created successfully!');
		} else if ($name == "update_university_intake") {

			$validator = Validator::make($req->all(), [
				'uni_id' => 'required',
				'name' => 'required',
				'start_date' => 'required',
				'end_date' => 'required',
			], [
				'uni_id.required' => 'Please select university from dropdown.',
				'name.required' => 'Please fill the name field.',
				'start_date.required' => 'Please select end date from date picker',
				'end_date.required' => 'Please select end date from date picker',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}
			
			$UniversityIntake = model('UniversityIntake')::find($req->id);
			$UniversityIntake->update([
				'uni_id' => $req->uni_id,
				'name' => $req->name,
				'intake_month' => $req->start_date,
				'start_date' => $req->start_date,
				'end_date' => $req->end_date,
				'created_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			return res_msg('University intake updated successfully!');
		}elseif($name=="send_invitation_emails"){

			$validator= Validator::make($req->all(), [
				'checked_all'=>'required',
				'agent_ids'=>'required|array'
			],[
				'agent_ids.required'=>'Please select at least one agency.'
			]);
	  
			if($validator->fails()){
				
				$errors=$validator->errors()->all();
				return response(['msg'=>$errors[0]], 422);
	  
			}

			//info($req->all());
			//return res_msg('Working...', 403);

			$batchmail_api_token=env('BATCHMAIL_API_TOKEN', NULL);

			if(empty($batchmail_api_token)){
			  return res_msg('Batch email api credential is missing.', 403);
			}else{
			  $postmark_client=new \App\Helpers\Postmark\PostmarkClient($batchmail_api_token);
			}

			$uni=$auth_user->university;
			$mail_view=new \App\Mail\University\AgentInvitationEmail($uni);

			$mail_from='newsletter@samsglobal.co.uk';
			$subject="Agent signup invitation!";
			$date_time=now()->toDateTimeString();
	  
			$test_email=env(
			  'BATCH_TEST_EMAIL',
			  'asraful3161@gmail.com'
			);

			if($req->checked_all=='true'){
				$qb=new \App\Models\AgentCompany;
			}else{
				$qb=model('AgentCompany')::whereIn('id', $req->agent_ids);
			}

			$qb->select('id', 'name', 'email');

			$expire_at=now()->addDays(30)->toDateTimeString();
			$added_by=$auth_user->id;

			$data_array=[];
			$mail_array=[];

			foreach($qb->cursor() as $key=>$row){

				array_push($data_array, [
				  'university_id'=>$uni->id,
				  'agent_company_id'=>$row->id,
				  'expire_at'=>$expire_at,
				  'status'=>'sent',
				  'added_by'=>$added_by,
				  'created_at'=>$date_time
				]);
	  
				if($test_email===FALSE){
					$to_name=$row->name;
				  	$to_email=$row->email;
				}else{
	  
				  if($key > 1) continue;
				  $to_name=$test_email;
				  $to_email=$test_email;
	  
				}
	  
				$html_body=$mail_view->with([
				  'to_name'=>$to_name
				])->render();
	  
				array_push($mail_array, [
				  'To'=>$to_email,
				  'Subject'=>$subject,
				  'HtmlBody'=>$html_body,
				  'From'=>$mail_from,
				  'MessageStream'=>'batch-email'
				]);
	  
			}

			$collect_mail_array=collect($mail_array);

			foreach($collect_mail_array->chunk(400) as $chunk){
			  $postmark_client->sendEmailBatch($chunk->toArray());
			}

			model('AgentInvitation')::insert($data_array);
			return res_msg('Invitation email sent to selected agents.');

		}elseif($name=="update_agent_status"){

			$validator= Validator::make($req->all(), [
				'agent_id'=>'required|exists:agent_companies,id',
				'new_status'=>'required|in:inactive,pending,approved'
			]);
	  
			if($validator->fails()){
				
				$errors=$validator->errors()->all();
				return response(['msg'=>$errors[0]], 422);
	  
			}

			$agent_company=model('AgentCompany')::where([
				'id'=>$req->agent_id
			])->update([
				'status'=>$req->new_status
			]);

			return res_msg('Agent status updated successfully!.');

		}

		return response(['msg' => 'Name argument not specified.'], 403);
	}
}
