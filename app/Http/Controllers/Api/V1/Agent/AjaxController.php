<?php

namespace App\Http\Controllers\Api\V1\Agent;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Imports\AgentStudentImport;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\AgentCompaniesImport;
use Illuminate\Support\Facades\Response;
use App\Exports\Agent\AgentStudentExport;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AjaxController extends Controller
{
	public function get(Request $req, $name)
	{

		$auth_user = $req->user();
		$carbon = new Carbon;
		$agent_company=$auth_user->agent;
		// $uniAgentCompany = model('UniAgentCompany')::where('agent_company_id', $auth_user->institute_id)->first();
		// $auth_uni = model('University')::find($uniAgentCompany->uni_id);
		$default_per_page = 50;

		if ($name == "auth_user_info") {
			return res_msg('Authenticated user information', 200, [
				'auth_user' => $auth_user,
                'agent_company'=>$agent_company,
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
				'usersList' => model('User')::where('user_type', 'university')
											->select('id', 'name')
											->orderBy('name', 'ASC')
											->get()
			]);

		} else if ($name == "get_student_list") {

			/* $per_page=3;
	        $current_page=1;

	        if(request()->query('page')) $current_page=(int) request()->query('page');

	        if($current_page > 1) $skip=$per_page*($current_page-1);
	        else $skip=0;

	        $qb=model('AgentStudent')::with('country','course_level');

			if($req->country_id){
				$qb->where('country_id', $req->country_id);
			}

			if($req->name){
				$qb->where('first_name', 'like', '%'.$req->name.'%');
			}

	        $total_row=(clone $qb)->count();
	        $qbd=$qb->skip($skip)->take($per_page)->get();

	        $result=[];

	        return laravel_paginate_array(
	            $total_row,
	            $per_page,
	            $current_page,
	            $qbd->toArray()
	        ); */

			$sort_by_status_ids = [14, 100, 15];
			$sort_by_status_ids = implode(',', $sort_by_status_ids);

			$query=model('AgentStudent')::with('country','course_level', 'submission_status', 'intake')
										->where('agent_company_id', $agent_company->id)
										// ->whereNull('intake_id')
										->orderByRaw("FIELD(submission_status_id, $sort_by_status_ids)")
										->orderBy('id', 'desc');

			// if ($req->intake_id) {
			// 	$query->where('intake_id', $req->intake_id);
			// }		

			if ($req->country_id) {
				$query->where('country_id', $req->country_id);
			}

			if ($req->intake_id) {
				$query->where('intake_id', $req->intake_id);
			}

			if ($req->course_level_id) {
				$query->where('course_level_id', $req->course_level_id);
			}

			if ($req->submission_status_id) {
				$query->where('submission_status_id', $req->submission_status_id);
			}

			if ($req->uni_ref_no) {
				$query->where('uni_ref_no', $req->uni_ref_no);
			}

			if ($req->added_to_intake_at) {
				$query->whereNotNull('added_to_intake_at');
			}

			if ($req->name) {
				$query->where('first_name', 'like', "{$req->name}%")
					->orwhere('last_name', 'like', "{$req->name}%");
			}

			if ($req->last_name) {
				$query->where('last_name', 'like', "{$req->last_name}%");
			}

			if ($req->start_date) {
				$date_range = explode('to', $req->start_date);

				$intake = model('UniversityIntake')::whereBetween(
					'start_date', [now()->parse(trim($date_range[0]))->toDateString(), now()->parse(trim($date_range[1]))->toDateString()]
				)->first();

				if ($intake) {
					$query->where('intake_id', $intake->id);
				} else {
					$query->whereBetween('intake_month', [now()->parse(trim($date_range[0]))->toDateString(), now()->parse(trim($date_range[1]))->toDateString()]);
				}
			}

			$studentsCount = $query->count();
			$studentList = $query->paginate($default_per_page);

			foreach($studentList as $student){

				$country_code=NULL;

				if(cn($student, 'country.iso_3166_2', NULL)){
					$country_code=$student->country->iso_3166_2;
				}

				$student->flag_url=flag_url($country_code);
				
			}

			return res_msg('Agent student data list', 200, [
				'studentList' => $studentList,
				'studentsCount' => $studentsCount,
			]);

		} else if ($name == "get_future_payment_student_list") {

			$io_status_tagged_for_future = get_status('student_io_status_tagged_for_future');

			$cl_status_confirmed = get_status('cl_status_confirmed');

			$list_ids = model('AgentStudentList')::where([
				'agent_company_id' => $agent_company->id,
				'cl_status' => $cl_status_confirmed->id,
				])->pluck('id');


				$query=model('AgentStudent')::with(
					'country',
					'course_level', 
					'submission_status', 
					'intake',
					'agent_accept_remarks',
					'programme',
					)->where([
						'agent_company_id' => $agent_company->id,
						'io_status' => $io_status_tagged_for_future->id,
					])
					->whereIn('list_id', $list_ids)
					->orderBy('id', 'desc');
	
				if ($req->country_id) {
					$query->where('country_id', $req->country_id);
				}
	
				if ($req->intake_id) {
					$query->where('intake_id', $req->intake_id);
				}
	
				if ($req->course_level_id) {
					$query->where('course_level_id', $req->course_level_id);
				}
	
				if ($req->submission_status_id) {
					$query->where('submission_status_id', $req->submission_status_id);
				}
	
				if ($req->uni_ref_no) {
					$query->where('uni_ref_no', $req->uni_ref_no);
				}
	
				if ($req->name) {
					$query->where('first_name', 'like', "{$req->name}%")
						->orwhere('last_name', 'like', "{$req->name}%");
				}
	
				if ($req->last_name) {
					$query->where('last_name', 'like', "{$req->last_name}%");
				}
	
				if ($req->start_date) {
					$date_range = explode('to', $req->start_date);
	
					$intake = model('UniversityIntake')::whereBetween(
						'start_date', [now()->parse(trim($date_range[0]))->toDateString(), now()->parse(trim($date_range[1]))->toDateString()]
					)->first();
	
					if ($intake) {
						$query->where('intake_id', $intake->id);
					} else {
						$query->whereBetween('intake_month', [now()->parse(trim($date_range[0]))->toDateString(), now()->parse(trim($date_range[1]))->toDateString()]);
					}
				}
	
				$studentList = $query->paginate($default_per_page);
	
				foreach($studentList as $student){
	
					$country_code=NULL;
	
					if(cn($student, 'country.iso_3166_2', NULL)){
						$country_code=$student->country->iso_3166_2;
					}
	
					$student->flag_url=flag_url($country_code);
					
				}
	
				return res_msg('Agent student data list', 200, [
					'studentList' => $studentList,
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
			$list = model('UniCourseLevel')::with('university', 'course_level')->get();

			return res_msg('University course level data list', 200, [
				'list' => $list
			]);
		} else if ($name == "get_university_intake_list") {
			$intake_status_published = get_status('intake_status_published');
			
			$uni_ids = model('UniAgentCompany')::where('agent_company_id', $auth_user->institute_id)->pluck('uni_id');

			$list = model('UniversityIntake')::with('university')->whereIn('uni_id', $uni_ids)->where([
				'status' => $intake_status_published->id
			])->get();

			return res_msg('University intake data list', 200, [
				'list' => $list
			]);
		} else if ($name == "get_company_university_intake_list") {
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

		} else if ($name == "get_statuses_list_by_group_code") {

			$list=[];

			if ($req->group_code) {

				$list = model('Status')::whereHas('group', function($q)use($req){
					$q->where('code', $req->group_code);
				})->where([
					'active'=>1
				])->get();

			}

			return res_msg('Statuses list by group code', 200, [
				'list' => $list
			]);

		} elseif($name=="pre_uni_submit_intakes"){

	        /*Pagination insilization code*/
	        $per_page=$default_per_page;
	        $current_page=1;

	        if(request()->query('page')) $current_page=(int) request()->query('page');

	        if($current_page > 1) $skip=$per_page*($current_page-1);
	        else $skip=0;
	        /*End of Pagination insilization code*/
			

	        $past_date=now()->subDays(30)->toDateTimeString();
	        $cur_date=now()->toDateTimeString();

			$status = model('Status')::where('code', 'intake_status_published')->first();

			$uni_ids=$agent_company->agent_universities()->pluck('uni_id');

	        $qb = model('UniversityIntake')::whereIn('uni_id', $uni_ids)->where(
	            'status', $status->id
	        )->orderBy(
	            'intake_month', 'DESC'
	        );

	        $intake_count=(clone $qb)->count();
	        $intakes=$qb->skip($skip)->take($per_page)->get();

			$as_submission_submitted=get_status('as_submission_submitted');
			$fo_status_completed = get_status('student_fo_status_completed');

			

	        $result=[];

	        foreach($intakes as $row){

				$agentStudentList = model('AgentStudentList')::where([
					'intake_id' => $row->id,
					'agent_company_id' => $agent_company->id,
				])->first();

				
				$agentStudentListByFoStatusCompleted = model('AgentStudentList')::where([
					'intake_id' => $row->id,
					'agent_company_id' => $agent_company->id,
					// 'fo_status' => $fo_status_completed->id,
					])->whereNotNull('cl_status')->first();
					
				

				$agentStudentConfirmCount = 0;

				if ($agentStudentListByFoStatusCompleted) {
					$agentStudentConfirmCount = model('AgentStudent')::where([
						'intake_id' => $row->id,
						'agent_company_id'=> $agent_company->id,
						'list_id'=> $agentStudentListByFoStatusCompleted->id,
						'finance_office_status'=> $fo_status_completed->id,
					])->count();
				}

				$asqb=model('AgentStudent')::where([
					'intake_id'=>$row->id,
					'agent_company_id'=>$agent_company->id
				]);

				$count_intake_student=(clone $asqb)->count();

				$submitted_students=(clone $asqb)->where([
					'submission_status_id'=>$as_submission_submitted->id
				])->count();

				$verified_students=(clone $asqb)->whereNotNull('verified_at')->count();

				$unverified_students=(clone $asqb)->whereNull('verified_at')->count();

				$as_list_req_count = 0;
				$as_list_exists = FALSE;

				if($agentStudentList){

					$as_list_req_exists=model('StudentListRequest')::where([
						'list_id'=>$agentStudentList->id
					])->exists();

					$as_list_req_count = model('StudentListRequest')::where([
						'list_id'=>$agentStudentList->id
					])->count();
					
					$as_list_exists = TRUE;

				}else{
					$as_list_req_exists=FALSE;
					$as_list_exists = FALSE;
				}

				$cl_status_confirmed = get_status('cl_status_confirmed');

				$agentStudentListConfirmed = model('AgentStudentList')::where([
					'intake_id' => $row->id,
					'agent_company_id' => $agent_company->id,
					'cl_status' => $cl_status_confirmed->id,
				])->first();

				if ($agentStudentListConfirmed) {
					$dispute_count = (clone $asqb)->where([
						'submission_status_id'=>$as_submission_submitted->id
					])->whereBetween('dispute_status',[1, 10])->count();
				} else {
					$dispute_count = 0;
				}

	            array_push($result, [
					'id'=>$row->id,
	                'intake_name'=>$row->name,
	                'agent'=>$row->name,
	                'student'=>$count_intake_student,
					'submitted_students'=>$submitted_students,
					'verified_students'=>$verified_students,
					'unverified_students'=>$unverified_students,
	                'tuition_fees'=>'Not Specified',
	                'commission'=>'Not Specified',
	                'start'=>$row->start_date,
	                'deadline'=>$row->end_date,
	                'status'=>$row->intake_status->name,
	                'status_colour'=>$row->intake_status->colour_code,
	                'bg_colour_code'=>$row->intake_status->bg_colour_code,
	                'student_list_id'=> $agentStudentList ? $agentStudentList->id : '',
	                'student_list_code'=> $agentStudentList ? $agentStudentList->list_code : '',
	                'student_submitted_at'=> $agentStudentList ? $agentStudentList->submitted_at : '',
	                'as_confirm_count'=> $agentStudentConfirmCount,
	                'asl_completed_list_id'=> $agentStudentListByFoStatusCompleted ? $agentStudentListByFoStatusCompleted->id : '',
					'list_req_exists'=>$as_list_req_exists,
					'as_list'=>$agentStudentList,
					'dispute_count' => $dispute_count,
					'as_list_req_count' => $as_list_req_count,
					'as_list_exists' => $as_list_exists,
	            ]);

	        }

	        return laravel_paginate_array(
	            $intake_count,
	            $per_page,
	            $current_page,
	            $result
	        );

		}elseif($name == "get_agency_detials"){

			if(cn($agent_company, 'logo_media', NULL)){
				$logo_url=tmp_aws_media($agent_company->logo_media);
			}else{
				$logo_url=NULL;
			}			

			return res_msg('Agent company data by id', 200, [
				'agentCompany' => model('AgentCompany')::with('office', 'profile')->where(
					'id', $agent_company->id
				)->first(),
				'logo_url'=>$logo_url
			]);

		} else if ($name == "get_country_list") {
			$country = model('Country')::all();

			return res_msg('Country list', 200, [
				'country' => $country
			]);
		} else if ($name == "check_in_intake_deadline") {
			$intake_in_deadline = model('UniversityIntake')::where('id', $req->intake_id)
												->where('start_date', '<=', $carbon->now())
												->where('end_date', '>=', $carbon->now())
												->exists();

			$intake = model('UniversityIntake')::where('id', $req->intake_id)->first();


			return res_msg('Check in intake deadline', 200, [
				'intake' => $intake,
				'in_expiry_intake' => $intake_in_deadline
			]);
		} else if ($name == "get_uni_course_level_list") {
			$uni = $agent_company->agent_universities()->first();

			$course_level_ids = model('UniCourseLevel')::where('university_id', $uni->id)->pluck('course_level_id');

			return res_msg('Course level data list', 200, [
				'list' => model('CourseLevel')::whereIn('id', $course_level_ids)->where('status', 1)->orderby('serial_count')->get()
			]);
		} else if ($name == "get_statuses_by_groups") {

			//use this to fetch all status dropdown list

			if(empty($req->group_code)){
				return res_msg('Group code not found.', 403);
			}

			$statuses = model('Status')::whereHas('group', function($q)use($req){
				$q->where(['active' => 1, 'code' =>$req->group_code]);
			})->where(['active' => 1])->get();

			if(empty($statuses)){
				return res_msg('Group code not found.', 403);
			}

			return res_msg('Statuses by group', 200, [
				'statuses' => $statuses
			]);

		} else if ($name == "agent_student_duplicate_check") {

			$as_exists= model('AgentStudent')::where([
				'uni_ref_no' => $req->uni_ref_no,
				'agent_company_id' => $agent_company->id,
			])->exists();

			$country = model('Country')::where(
				'id', $req->country_id
			)->first();

			// $level = model('CourseLevel')::where(
			// 	'id', $req->course_level_id
			// )->first();

			$domicile = 0;

			if ($country) {
				$recruitmentMarket = model('RecruitmentMarket')::where([
					'agent_company_id' => $agent_company->id,
					'country_id' => $country->id,
				])->first();
	
				$domicile = $recruitmentMarket ? 1 : 0;
			}

			return res_msg('Agent student duplicate check!', 201, [
				'success' => true,
				'duplicate' => $as_exists ? 1 : 0,
				'nationality' => $country ? NULL : $country->citizenship,
				// 'course_level' => $level->name,
				'domicile' => $domicile,
			]);

		}elseif($name=="mulitiple_student_inport_init_data"){

			$months=months('M');
			$formatted_months=[];

			foreach($months as $key=>$val){
				array_push($formatted_months, [
					'id'=>$key,
					'label'=>$val
				]);
			}

			$year_range=range(now()->subYears(1)->year, now()->addYears(1)->year);

			$years=[];

			foreach($year_range as $val){
				array_push($years, [
					'id'=>$val,
					'label'=>$val
				]);
			}

			return res_msg('Initial data', 200, [
				'months'=>$formatted_months,
				'years'=>$years
			]);

		}elseif($name=="manage_student_init_data"){

			$status=get_status('intake_status_published');
			$uni_ids=$agent_company->agent_universities()->pluck('uni_id');

	        $intakes=model('UniversityIntake')::whereIn(
				'uni_id', $uni_ids
			)->where(
	            'status', $status->id
	        )->orderBy(
	            'intake_month', 'ASC'
	        )->pluck('name', 'id');

			return res_msg('Manage students initial data', 200, [
				'intakes'=>$intakes
			]);

		}elseif($name=="unassigned_students_init_data"){
			
			$intake=model('UniversityIntake')::find($req->intake_id);
			if(empty($intake)) return res_msg('Invalid intake argument.', 403);

			return res_msg('Initial data.', 200, [
				'intake'=>$intake
			]);

		} else if ($name == "get_unassigned_students") {

			$query=model('AgentStudent')::with(
				'country','course_level', 'submission_status'
			)->where(
				'agent_company_id', $agent_company->id
			)->whereNull('intake_id')->orderBy('id', 'desc');

			if ($req->country_id) {
				$query->where('country_id', $req->country_id);
			}

			if ($req->intake_id) {
				$query->where('intake_id', $req->intake_id);
			}

			if ($req->course_level_id) {
				$query->where('course_level_id', $req->course_level_id);
			}

			if ($req->submission_status_id) {
				$query->where('submission_status_id', $req->submission_status_id);
			}

			if ($req->uni_ref_no) {
				$query->where('uni_ref_no', $req->uni_ref_no);
			}

			if ($req->added_to_intake_at) {
				$query->whereNotNull('added_to_intake_at');
			}

			if ($req->name) {
				$query->where('first_name', 'like', "{$req->name}%")
					->orwhere('last_name', 'like', "{$req->name}%");
			}

			if ($req->last_name) {
				$query->where('last_name', 'like', "{$req->last_name}%");
			}

			if ($req->start_date) {
				$date_range = explode('to', $req->start_date);

				$intake = model('UniversityIntake')::whereBetween(
					'start_date', [now()->parse(trim($date_range[0]))->toDateString(), now()->parse(trim($date_range[1]))->toDateString()]
				)->first();

				if ($intake) {
					$query->where('intake_id', $intake->id);
				}
			}

			$unassigned_students=$query->get();

			foreach($unassigned_students as $student){

				$country_code=NULL;

				if(cn($student, 'country.iso_3166_2', NULL)){
					$country_code=$student->country->iso_3166_2;
				}

				$student->flag_url=flag_url($country_code);
				
			}

			return res_msg('Unassigned Students', 200, [
				'unassigned_students' => $unassigned_students
			]);

		} else if ($name == "check_student_list_submitted") {
			$AgentStudentList = model('AgentStudentList')::where('intake_id', $req->intake_id)
												->where('agent_company_id', $agent_company->id)
												->first();

			$intake = model('UniversityIntake')::where('id', $req->intake_id)->first();


			return res_msg('Check in intake deadline', 200, [
				'data' => $AgentStudentList,
			]);
		} else if($name=="get_student_list_comments"){

			$visible_type=get_status($req->visible_type);

			$student_list_comments=model('StudentListComment')::with(
				'visible_type', 'added_by'
			)->where([
				'list_id'=>$req->list_id,
				'visible_type_id'=>$visible_type->id
			])->latest()->get()->toArray();

			foreach($student_list_comments as $key=>$row){
				$student_list_comments[$key]['created_at']=$carbon->parse(
					$row['created_at']
				)->diffForHumans();
			}

			return res_msg('Student list comments history', 200, [
				'student_list_comments'=>$student_list_comments
			]);

		} else if ($name == "get_confirm_agent_student_list_by_list_id") {

			$fo_status_completed = get_status('student_fo_status_completed');
			$cl_status_confirmed = get_status('cl_status_confirmed');

			$agentStudentList = model('AgentStudentList')::where([
				'id' => $req->list_id,
				'cl_status' => $cl_status_confirmed->id,
				])->first();


			if ($agentStudentList) {
				$query=model('AgentStudent')::with(
					'country',
					'course_level', 
					'submission_status', 
					'intake',
					'agent_accept_remarks',
					'programme',
					)->where([
						'agent_company_id' => $agent_company->id,
						'finance_office_status' => $fo_status_completed->id,
						'list_id' => $req->list_id,
					])
					->orderBy('id', 'desc');
	
				if ($req->country_id) {
					$query->where('country_id', $req->country_id);
				}
	
				if ($req->intake_id) {
					$query->where('intake_id', $req->intake_id);
				}
	
				if ($req->course_level_id) {
					$query->where('course_level_id', $req->course_level_id);
				}
	
				if ($req->submission_status_id) {
					$query->where('submission_status_id', $req->submission_status_id);
				}
	
				if ($req->uni_ref_no) {
					$query->where('uni_ref_no', $req->uni_ref_no);
				}
	
				if ($req->name) {
					$query->where('first_name', 'like', "{$req->name}%")
						->orwhere('last_name', 'like', "{$req->name}%");
				}
	
				if ($req->last_name) {
					$query->where('last_name', 'like', "{$req->last_name}%");
				}
	
				if ($req->start_date) {
					$date_range = explode('to', $req->start_date);
	
					$intake = model('UniversityIntake')::whereBetween(
						'start_date', [now()->parse(trim($date_range[0]))->toDateString(), now()->parse(trim($date_range[1]))->toDateString()]
					)->first();
	
					if ($intake) {
						$query->where('intake_id', $intake->id);
					} else {
						$query->whereBetween('intake_month', [now()->parse(trim($date_range[0]))->toDateString(), now()->parse(trim($date_range[1]))->toDateString()]);
					}
				}
	
				$studentList = $query->paginate($default_per_page);
	
				foreach($studentList as $student){
	
					$country_code=NULL;
	
					if(cn($student, 'country.iso_3166_2', NULL)){
						$country_code=$student->country->iso_3166_2;
					}
	
					$student->flag_url=flag_url($country_code);
					
				}
	
				return res_msg('Agent student data list', 200, [
					'studentList' => $studentList,
					'data_type' => 'object',
				]);
			} else {
				return res_msg('Agent student data list', 200, [
					'studentList' => [],
					'data_type' => 'array',
				]);
			}

			

		} else if ($name == "get_intake_by_id") {
			$intake = model('UniversityIntake')::find($req->intake_id);

			return res_msg('Check in intake deadline', 200, [
				'intake' => $intake,
			]);
		}elseif($name=="get_student_list_requests"){

			$qb=model('StudentListRequest')::with(
				'agent_student_list.agent_company.country',
				'agent_student.country',
				'request_type',
				'added_by',
				'attachments',
				'comments.added_by',
				'comments.student_list_request',
				'comments.attachment',
				'comments.attachments',
			)->where([
				'list_id'=>$req->list_id
			]);

			if($req->student_id){
				$qb->where('student_id', $req->student_id);
			}

			$student_list_requests=$qb->latest()->get()->toArray();

			foreach($student_list_requests as $key=>$row){

				foreach($row['attachments'] as $attchment){
					tmp_aws_media($attchment['id']);
				}

				$student_list_requests[$key]['created_at_diff']=$carbon->parse(
					$row['created_at']
				)->diffForHumans();
				$student_list_requests[$key]['change_status']=FALSE;
				$student_list_requests[$key]['show_comment_form']=FALSE;
			}

			return res_msg('Student list requests', 200, [
				'student_list_requests'=>$student_list_requests
			]);

		}elseif($name=="get_student_list_req_comments"){

			$comments=model('StudentListRequestComment')::with(
				'added_by', 'attachments'
			)->where([
				'list_request_id'=>$req->list_request_id
			])->latest()->get()->toArray();

			foreach($comments as $key=>$row){

				foreach($row['attachments'] as $attchment){
					tmp_aws_media($attchment['id']);
				}

				$created_at=$row['created_at'];

				$comments[$key]['created_at']=$carbon->parse(
					$created_at
				)->diffForHumans();

				$comments[$key]['created_at_date']=dDate($created_at);

			}

			return res_msg('List request related comments.', 200, [
				'list_req_comments'=>$comments
			]);

		} else if($name=="get_agent_wise_student_list_item_by_list_id"){

			$agentStudentList = model('AgentStudentList')::with(
				'agent_company', 
				'agent_company.account_manager',
				'agent_company.supervisor',
				'io_supervisor',
				'fo_supervisor'
				)->where(
					'id', $req->list_id
				)->first();

	        return res_msg('Agent Student List code', 200, [
				'item' => $agentStudentList
			]);

		} else if($name=="count_student_by_statuses"){

			$ss_counter = [
                'total_student' => 0,
                'total_submitted' => 0,
                'total_confirmed' => 0,
                'total_disputed' => 0,
                'cl_status' => NULL,
			];

	        $qb = model('AgentStudent')::where([
				'agent_company_id' => $agent_company->id,
				'intake_id' => $req->intake_id,
				'list_id' => $req->list_id,
			]);

	        $intakeStudents = model('AgentStudent')::where([
				'agent_company_id' => $agent_company->id,
				'intake_id' => $req->intake_id,
			]);

			$as_list = model('AgentStudentList')::find($req->list_id);

			$ss_counter['total_student'] = (clone $intakeStudents)->count();

			$as_status_submitted = get_status('as_submission_submitted');
			$fo_status_completed = get_status('student_fo_status_completed');
			

			$ss_counter['total_submitted'] = (clone $qb)->where([
				'submission_status_id'=> $as_status_submitted->id
			])->count();

			$ss_counter['total_disputed'] = (clone $intakeStudents)->where([
				'submission_status_id' => $as_status_submitted->id
			])->whereBetween('dispute_status',[1, 10])->count();

			$agentStudentListConfirmed = model('AgentStudentList')::where([
				'id' => $req->list_id,
			])->whereNotNull('cl_status')->first();

			if ($agentStudentListConfirmed) {
				$ss_counter['total_confirmed'] = (clone $qb)->where([
					'finance_office_status'=> $fo_status_completed->id
				])->count();
			}

			$ss_counter['cl_status'] = model('AgentStudentList')::where('id', $req->list_id)->pluck('cl_status')->first();

			return res_msg('Status wise students count', 200, [
				'ss_counter' => $ss_counter
			]);

		} else if ($name == "get_submitted_agent_student_list_by_list_id") {

			$as_status_submitted = get_status('as_submission_submitted');

			// info($fo_status_completed);

			$query=model('AgentStudent')::with(
				'country',
				'course_level', 
				'submission_status',
				'finance_office_status_data',
				'intake',
				'agent_accept_remarks',
				'list_info',
				'requirements',
				'list_requests',
				)->where([
					'agent_company_id' => $agent_company->id,
					'list_id' => $req->list_id,
					'submission_status_id' => $as_status_submitted->id,
				])
				->orderBy('id', 'desc');

			if ($req->country_id) {
				$query->where('country_id', $req->country_id);
			}

			if ($req->intake_id) {
				$query->where('intake_id', $req->intake_id);
			}

			if ($req->course_level_id) {
				$query->where('course_level_id', $req->course_level_id);
			}

			// if ($req->submission_status_id) {
			// 	$query->where('submission_status_id', $req->submission_status_id);
			// }

			if ($req->uni_ref_no) {
				$query->where('uni_ref_no', $req->uni_ref_no);
			}

			if ($req->name) {
				$query->where('first_name', 'like', "{$req->name}%")
					->orwhere('last_name', 'like', "{$req->name}%");
			}

			if ($req->last_name) {
				$query->where('last_name', 'like', "{$req->last_name}%");
			}

			if ($req->start_date) {
				$date_range = explode('to', $req->start_date);

				$intake = model('UniversityIntake')::whereBetween(
					'start_date', [now()->parse(trim($date_range[0]))->toDateString(), now()->parse(trim($date_range[1]))->toDateString()]
				)->first();

				if ($intake) {
					$query->where('intake_id', $intake->id);
				} else {
					$query->whereBetween('intake_month', [now()->parse(trim($date_range[0]))->toDateString(), now()->parse(trim($date_range[1]))->toDateString()]);
				}
			}

			$studentList = $query->paginate($default_per_page);

			foreach($studentList as $student){

				$country_code=NULL;

				if(cn($student, 'country.iso_3166_2', NULL)){
					$country_code=$student->country->iso_3166_2;
				}

				$student->flag_url=flag_url($country_code);

				$agentStudentList = model('AgentStudentList')::find($student->list_id);

				$student->cl_status = $agentStudentList->cl_status;

				$student->as_requirements_count = $student->requirements->count();
				$student->as_requests_count = $student->list_requests->count();
				
			}

			return res_msg('Agent student data list', 200, [
				'studentList' => $studentList
			]);

		} else if($name=="get_as_list_req_init_data"){

			$as_list_ids=model('AgentStudentList')::where([
				'agent_company_id'=>$agent_company->id
			])->pluck('id');

			$qb=model('StudentListRequest')::whereIn(
				'list_id', $as_list_ids
			);

			$type_dispute=get_status('as_list_req_dispute');

			return res_msg('Student list request count result', 200, [
				'list_req_counter'=>[
					'total'=>(clone $qb)->count(),
					'open'=>(clone $qb)->where([
						'status'=>'Open'
					])->count(),
					'closed'=>(clone $qb)->where([
						'status'=>'Closed'
					])->count(),
					'dispute'=>(clone $qb)->where([
						'req_type_id'=>$type_dispute->id
					])->count()
				],
				'list_req_types'=>get_statuses('as_list_req_types')
			]);

		} else if ($name == "get_disputed_agent_student_list_by_list_id") {

			$as_status_submitted = get_status('as_submission_submitted');

			// info($fo_status_completed);

			$query=model('AgentStudent')::with(
				'country',
				'course_level', 
				'submission_status',
				'finance_office_status_data',
				'intake',
				'agent_accept_remarks',
				'programme',
				)->where([
					'agent_company_id' => $agent_company->id,
					'list_id' => $req->list_id,
					'submission_status_id' => $as_status_submitted->id,
				])->whereBetween('dispute_status', [1, 10])
				->orderBy('id', 'desc');

			if ($req->country_id) {
				$query->where('country_id', $req->country_id);
			}

			if ($req->intake_id) {
				$query->where('intake_id', $req->intake_id);
			}

			if ($req->course_level_id) {
				$query->where('course_level_id', $req->course_level_id);
			}

			// if ($req->submission_status_id) {
			// 	$query->where('submission_status_id', $req->submission_status_id);
			// }

			if ($req->uni_ref_no) {
				$query->where('uni_ref_no', $req->uni_ref_no);
			}

			if ($req->name) {
				$query->where('first_name', 'like', "{$req->name}%")
					->orwhere('last_name', 'like', "{$req->name}%");
			}

			if ($req->last_name) {
				$query->where('last_name', 'like', "{$req->last_name}%");
			}

			if ($req->start_date) {
				$date_range = explode('to', $req->start_date);

				$intake = model('UniversityIntake')::whereBetween(
					'start_date', [now()->parse(trim($date_range[0]))->toDateString(), now()->parse(trim($date_range[1]))->toDateString()]
				)->first();

				if ($intake) {
					$query->where('intake_id', $intake->id);
				} else {
					$query->whereBetween('intake_month', [now()->parse(trim($date_range[0]))->toDateString(), now()->parse(trim($date_range[1]))->toDateString()]);
				}
			}

			$studentList = $query->paginate($default_per_page);

			foreach($studentList as $student){

				$country_code=NULL;

				if(cn($student, 'country.iso_3166_2', NULL)){
					$country_code=$student->country->iso_3166_2;
				}

				$student->flag_url=flag_url($country_code);

				$agentStudentList = model('AgentStudentList')::find($student->list_id);

				$student->cl_status = $agentStudentList->cl_status;
				
			}

			return res_msg('Agent student data list', 200, [
				'studentList' => $studentList
			]);

		}elseif($name=="get_as_list_requests"){

	        /*Pagination insilization code*/
	        $per_page=$default_per_page;
	        $current_page=1;

	        if(request()->query('page')) $current_page=(int) request()->query('page');

	        if($current_page > 1) $skip=$per_page*($current_page-1);
	        else $skip=0;
	        /*End of Pagination insilization code*/

			$as_list_ids=model('AgentStudentList')::where([
				'agent_company_id'=>$agent_company->id
			])->pluck('id');

			$qb=model('StudentListRequest')::whereIn(
				'list_id', $as_list_ids
			)->with([
				'agent_student_list.agent_company.country',
				'agent_student.country',
				'request_type', 'added_by', 'attachments', 'comments.attachments'
			])->orderBy(
	            'id', 'DESC'
	        );

			if($req->type=='status_open'){

				$qb->where('status', 'Open');

			}elseif($req->type=='status_closed'){

				$qb->where('status', 'Closed');

			}elseif($req->type=='type_dispute'){

				$type_dispute=get_status('as_list_req_dispute');
				$qb->where('req_type_id', $type_dispute->id);

			}

			if($req->student_id){
				$qb->where('student_id', $req->student_id);
			}

	        $total_row=(clone $qb)->count();
	        $qbd=$qb->skip($skip)->take($per_page)->get();

			foreach($qbd as $row){

				$last_comment=$row->comments()->latest()->first();

				if($last_comment){
					$row->last_comment_at_diff=$carbon->parse($last_comment->created_at)->diffForHumans();
				}else{
					$row->last_comment_at_diff=NULL;
				}

				$row->last_comment=$last_comment;

				$row->created_at_diff=$carbon->parse(
					$row->created_at
				)->diffForHumans();

				foreach($row->attachments as $attchment){
					tmp_aws_media($attchment);
				}

				$row->change_status=false;

			}

	        return laravel_paginate_array(
	            $total_row,
	            $per_page,
	            $current_page,
	            $qbd->toArray()
	        );

		}elseif($name=="get_bell_notifications"){

			$notifications=$auth_user->unreadNotifications()->latest()->take(6)->get();

			$bell_notifications=[];

			foreach($notifications as $row){
				$data=$row->data;
				$data['id']=$row->id;
				array_push($bell_notifications, $data);
			}

			return res_msg('Bell notification list', 200, [
				'bell_notifications'=>$bell_notifications

			]);

		}elseif($name=="uclan_get_stu_reqs"){

			$stu_reqs=model('StudentRequirement')::with(
				'uni', 'as_list', 'agent_student', 'media', 'added_by'
			)->where('agent_company_id', $agent_company->id);

			if($req->as_list_id){
				$stu_reqs->where('as_list_id', $req->as_list_id);
			}

			if($req->student_id){
				$stu_reqs->where('student_id', $req->student_id);
			}

			$stu_reqs=$stu_reqs->latest()->get();

			foreach($stu_reqs as $stu_req){
				$stu_req->show_info=FALSE;
			}

			$agentStudent = model('AgentStudent')::find($req->student_id);

			return res_msg('Student\'s requirement list.', 200, [
				'stu_reqs'=>$stu_reqs,
				'agent_student_item' => $agentStudent,
			]);

		} else if($name=="get_student_remarks_list_id_wise_data"){

			$studentRemark = model('StudentRemark')::with('added_by', 'university')->where([
				'agent_company_id' => $auth_user->id,
				'as_list_id' => $req->list_id,
				'remarks_type' => 'agent',
			])->latest()->get();

			return res_msg('Student Remarks list.', 200, [
				'list'=> $studentRemark
			]);

		} else if($name=="get_bank_account_informations"){

			$bankAccountInformation = model('BankAccountInformation')::with('agent_company', 'country', 'created_by')->where([
				'agent_company_id' => $auth_user->institute_id,
			])->latest()->get();

			return res_msg('get bank account information list.', 200, [
				'list'=> $bankAccountInformation
			]);

		} else if($name=="get_bank_primary_account_informations"){

			$bankAccountInformation = model('BankAccountInformation')::with('agent_company', 'country', 'created_by')->where([
				'agent_company_id' => $auth_user->institute_id,
				'is_primary' => 1,
			])->latest()->get();

			return res_msg('get bank account information list.', 200, [
				'list'=> $bankAccountInformation
			]);

		} else if($name=="get_as_list_requests_item_by_id"){

			$studentListRequest=model('StudentListRequest')::where([
				'id'=> $req->id
			])->with([
				'agent_student_list.agent_company.country',
				'agent_student.country',
				'request_type', 'added_by', 'attachments', 'comments.attachments'
			])->first();

			$last_comment=$studentListRequest->comments()->latest()->first();

			if($last_comment){
				$studentListRequest->last_comment_at_diff=$carbon->parse($last_comment->created_at)->diffForHumans();
			}else{
				$studentListRequest->last_comment_at_diff=NULL;
			}

			$studentListRequest->last_comment=$last_comment;

			$studentListRequest->created_at_diff=$carbon->parse(
				$studentListRequest->created_at
			)->diffForHumans();

			foreach($studentListRequest->attachments as $attchment){
				tmp_aws_media($attchment);
			}

			$studentListRequest->change_status=false;

			return res_msg('Student request item.', 200, [
				'studentListRequestItem'=>$studentListRequest,
			]);

		}

		return response(['msg' => 'Name argument not specified.'], 403);
	}

	public function post(Request $req, $name){

		$auth_user = $req->user();
		$carbon = new Carbon;
		$agent_company=$auth_user->agent;
		// $uniAgentCompany = model('UniAgentCompany')::where('agent_company_id', $auth_user->institute_id)->first();
		// $auth_uni = model('University')::find($uniAgentCompany->uni_id);

		if($name == "add_student") {

			$validator = Validator::make($req->all(), [
				'students' => 'required|array',
				'students.*.uni_ref_no' => 'required',
				'students.*.first_name' => 'required',
				'students.*.last_name' => 'required',
				//'students.*.email' => 'required|email',
				// 'students.*.dob' => 'required',
				//'students.*.mobile' => 'required|numeric',
				//'students.*.gender' => 'required',
				//'students.*.passport_no' => 'required',
				// 'students.*.nationality_id' => 'required',
				//'students.*.intake_id' => 'required',
				'students.*.intake_month' => 'required',
				'students.*.intake_year' => 'required',
				// 'students.*.course_level_id' => 'required',
				// 'students.*.subject_name' => 'required',
				//'students.*.tuition_fee' => 'required',
				//'students.*.progression' => 'required',
				// 'students.*.commission_type' => 'required',
				// 'students.*.funding_source' => 'required|string|in:Sponsored,Self Funded',
			]
			, [
				'students.*.uni_ref_no.required' => 'Please fill the student ID field.',
				'students.*.first_name.required' => 'Please fill the given name field.',
				'students.*.last_name.required' => 'Please fill the family name field.',
				//'students.*.email.required' => 'Please fill the email field.',
				//'students.*.email.email' => 'Enter valid email address.',
				// 'students.*.dob.required' => 'Please fill the dob field.',
				//'students.*.mobile.required' => 'Please fill the mobile field.',
				//'students.*.mobile.numeric' => 'Please enter valid mobile.',
				//'students.*.gender.required' => 'The gender field is required.',
				//'students.*.passport_no.required' => 'Please fill the passport no field.',
				// 'students.*.nationality_id' => 'Please select nationality.',
				//'students.*.intake_id' => 'Please select intake.',
				'students.*.intake_month' => 'Please select intake month.',
				'students.*.intake_year' => 'Please select intake year.',
				// 'students.*.course_level_id' => 'Please select course level.',
				// 'students.*.subject_name' => 'Please fill the subject name field.',
				//'students.*.tuition_fee' => 'Please fill the tuition fee field.',
				//'students.*.progression' => 'The progression field is required.',
				// 'students.*.commission_type' => 'Please fill the commission type field.',
				// 'students.*.funding_source.required' => 'Please select funding source from dropdown.',
			]
			);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			foreach ($req->students as $student){

				$AgentStudent = model('AgentStudent')::where([
					'uni_ref_no' => $student['uni_ref_no'],
					'agent_company_id'=>$agent_company->id
				])->exists();

				if ($AgentStudent) {
					return res_msg('Please remove uni ref no ' .$student['uni_ref_no'] .' and intake month duplicate entry before submit', 403);
				}

			}

			$status = model('Status')::where('code', 'as_submission_pending')->first();

			$agent_uni=$agent_company->agent_universities()->first();

			foreach($req->students as $student){

				$intake_month= Carbon::createFromFormat(
					'Y-m-d',
					$student['intake_year'].'-'.$student['intake_month'].'-01'
				)->toDateTimeString();

				$student_data = model('AgentStudent')::create([
					'uni_ref_no' => $student['uni_ref_no'],
					'agent_company_id' => $auth_user->institute_id,
					'country_id' => $student['nationality_id'],
					'first_name' => $student['first_name'],
					'last_name' => $student['last_name'],
					//'email' => $student['email'],
					'dob' => empty($student['dob']) ? NULL : now()->parse($student['dob']),
					//'mobile_country_id' => $student['nationality_id'],
					//'mobile' => $student['mobile'],
					//'gender' => $student['gender'],
					//'passport_no' => $student['passport_no'],
					//'intake_id' => $student['intake_id'],
					'submission_status_id' => $status ? $status->id : NULL,
					// 'intake_month' => now()->parse($student['intake_month'])->toDateString(),
					'intake_month' => $intake_month,
					// 'course_level_id' => $student['course_level_id'],
					'subject' => $student['subject_name'],
					// 'tuition_fee' => $student['tuition_fee'],
					//'progression' => $student['progression'],
					// 'commission_type' => $student['commission_type'],
					// 'funding_source' => $student['funding_source'],
					'added_by' => $auth_user->id,
					'created_at' => $carbon->now()
				]);

				$student_data->student_no='S'.str_pad($student_data->id, 4, '0', STR_PAD_LEFT);
				$student_data->update();

				$duplicate_agent_students=model('AgentStudent')::where([
					'uni_ref_no'=>$student_data->uni_ref_no,
					['agent_company_id', '!=', $agent_company->id]
				])->whereMonth(
					'intake_month', now()->parse($student_data->intake_month)->month
				)->whereYear(
					'intake_month', now()->parse($student_data->intake_month)->year
				)->get();

				$agent_tagged_status=get_status('agent_tagged_status_dispute');

				foreach($duplicate_agent_students as $agent_student){

					// \DB::table('as_duplicate_entries')->insert([
					// 	[
					// 		'uni_id'=>empty($agent_uni)?NULL:$agent_uni->id,
					// 		'agent_company_id'=>$student_data->agent_company_id,
					// 		'uni_ref_no'=>$student_data->uni_ref_no,
					// 		'source_as_id'=>$student_data->id,
					// 		'duplicate_as_id'=>$agent_student->id
					// 	]
					// ]);

					$student_data->update([
						'duplicate_exists'=>1,
						'dispute_status'=>1,
						'agent_tagged_status'=>$agent_tagged_status->id
					]);

					$agent_student->update([
						'duplicate_exists'=>1,
						'dispute_status'=>1,
						'agent_tagged_status'=>$agent_tagged_status->id
					]);

				}

			}

			return res_msg('Student created successfully!');

		} else if ($name == "update_agency_general_data") {
			$validator = Validator::make($req->all(), [
				'company_name' => 'required',
				'admin_email' => 'required|email',
				'primary_phone' => 'required|digits:11',
				'agent_mobile_country_id' => 'required',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$agent_company = model('AgentCompany')::find($req->id);

			$agent_company->update([
				'name' => $req->company_name,
				'email' => $req->admin_email,
				'agent_mobile_country_id' => $req->agent_mobile_country_id,
				'agent_mobile' => $req->primary_phone,
				'contact_person' => $req->contact_person,
				'contact_email' => $req->contact_email,
				'contact_number_country_id' => $req->contact_number_country_id,
				'contact_number' => $req->contact_number,
				'contact_person_designation' => $req->contact_person_designation,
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

			model('UniCourseLevel')::create([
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

			$UniCourseLevel = model('UniCourseLevel')::find($req->id);

			$UniCourseLevel->update([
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

			$batchmail_api_token=env('POSTMARK_SERVER_API_TOKEN', NULL);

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

		} else if ($name == "mulitiple_agent_student_excel_file_import") {

			$validator = Validator::make($req->all(), [
				'file' => 'required|mimes:xlsx',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$file = $req->file('file');
			

            $agentCompany = model('AgentCompany')::where('id', $auth_user->institute_id)->first();

			$agent_student_import = new AgentStudentImport($agentCompany);

			$agent_student_import->import($file);

			$imported_list = $agent_student_import->getImportedRows();

			foreach($imported_list as $key => $item){
		
				$agent_student_exists=model('AgentStudent')::where([
					'uni_ref_no'=>$item['uni_ref_no'],
					'agent_company_id'=>$agent_company->id
				])->exists();

				$imported_list[$key]['duplicate'] =$agent_student_exists?1:0;

			}

			return res_msg('Agent student Excel file imported successfully!', 201, [
				'success' => true,
				'imported_list' => $imported_list,
			]);

		} else if ($name == "mulitiple_agent_student_excel_file_import_by_intake_id") {

			$validator = Validator::make($req->all(), [
				'file' => 'required|mimes:xlsx',
				'intake_id' => 'required',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$file = $req->file('file');

			$agentCompany = model('AgentCompany')::where('id', $auth_user->institute_id)->first();

			$agent_student_import = new AgentStudentImport($agentCompany);

			$agent_student_import->import($file);

			$imported_list = $agent_student_import->getImportedRows();

			foreach ($imported_list as $item) {
				
				if (!$item['intake_id']) {
					$item['match'] = 0;
				} else {
					if ($item['intake_id'] == $req->intake_id) {
						$item['match'] = 1;
					} else {
						$item['match'] = 0;
					}
				}
			}

			return res_msg('Agent student Excel file imported successfully!', 201, [
				'success' => true,
				'imported_list' => $imported_list,
			]);

		}elseif($name == "mulitiple_form_student_store"){

			$validator = Validator::make($req->all(), [
	            'agent_students'=> 'required|array',
	            'agent_students.*.uni_ref_no' => 'required',
	            'agent_students.*.first_name' => 'required',
	            'agent_students.*.last_name' => 'required',
	            'agent_students.*.dob' => 'required|date',
	            'agent_students.*.country_id' => 'required',
	            'agent_students.*.subject' => 'required',
	            'agent_students.*.course_level' => 'required',
	            'agent_students.*.intake_month' => 'required',
	            'agent_students.*.intake_year' => 'required',
	            'agent_students.*.intake_id' => 'required',
	            'agent_students.*.tuition_fee' => 'required',
	        ], [
				'agent_students.*.uni_ref_no.required' => 'Please fill the uni_ref_no field.',
				'agent_students.*.first_name.required' => 'Please fill the first_name field.',
				'agent_students.*.last_name.required' => 'Please fill the last_name field.',
				'agent_students.*.dob.required' => 'Please fill the dob field.',
				'agent_students.*.country_id.required' => 'Please fill the country_id field.',
				'agent_students.*.subject.required' => 'Please fill the subject field.',
				'agent_students.*.course_level.required' => 'Please enter course_level number.',
				'agent_students.*.intake_month.required' => 'intake_month Not match or empty.',
				'agent_students.*.intake_year.required' => 'intake_year Not match or empty.',
				'agent_students.*.tuition_fee.required' => 'Please fill the tuition_fee field.',
			]);

	        if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$now=$carbon->now()->toDateTimeString();

			$status = model('Status')::where('code', 'as_submission_pending')->first();

			foreach ($req->agent_students as $item) {

				$as_list=model('AgentStudentList')::firstOrCreate([
					'intake_id'=> $item['intake_id'],
					'agent_company_id'=> $auth_user->institute_id,
				], [
					'list_code'=>gen_agent_student_list_code($auth_user->institute_id, $item['intake_id']),
					'added_by'=>$auth_user->id,
					'created_at'=>$now
				]);

				$student_info = model('AgentStudent')::create([
					'uni_ref_no' => $item['uni_ref_no'],
					'first_name' => $item['first_name'],
					'last_name' => $item['last_name'],
					'dob' => new Carbon($item['dob']),
					'country_id' => $item['country_id'],
					'subject' => $item['subject'],
					'course_level_id' => $item['course_level_id'],
					'tuition_fee' => $item['tuition_fee'],
					'intake_id' => $item['intake_id'],
					'intake_month' => $item['intake_month'],
					'intake_year' => $item['intake_year'],
					'submission_status_id' => $status->id,
					'added_by' => $auth_user->id,
					'agent_company_id' => $auth_user->institute_id,
					'list_id'=>$as_list->id,
					'created_at' =>$now
				]);

			}

			return res_msg('Student Created Successfully!');

		}elseif($name=="mulitiple_agent_student_store"){

	        $validator = Validator::make($req->all(), [
	            'agent_students'=> 'required|array',
	            'agent_students.*.uni_ref_no' => 'required',
	            'agent_students.*.first_name' => 'required',
	            'agent_students.*.last_name' => 'required',
	            'agent_students.*.dob' => 'required|date',
	            'agent_students.*.country_id' => 'required',
	            'agent_students.*.subject' => 'required',
	            'agent_students.*.course_level' => 'required',
	            'agent_students.*.intake_month' => 'required',
	            'agent_students.*.intake_year' => 'required',
	            //'agent_students.*.intake_id' => 'required',
	            'agent_students.*.tuition_fee' => 'required',
	            'agent_students.*.funding_source' => 'required',
	        ], [
				'agent_students.*.uni_ref_no.required' => 'Please fill the uni_ref_no field.',
				'agent_students.*.first_name.required' => 'Please fill the first_name field.',
				'agent_students.*.last_name.required' => 'Please fill the last_name field.',
				'agent_students.*.dob.required' => 'Please fill the dob field.',
				'agent_students.*.country_id.required' => 'Please fill the country_id field.',
				'agent_students.*.subject.required' => 'Please fill the subject field.',
				'agent_students.*.course_level.required' => 'Please enter course_level number.',
				'agent_students.*.intake_month.required' => 'intake_month Not match or empty.',
				'agent_students.*.intake_year.required' => 'intake_year Not match or empty.',
				'agent_students.*.tuition_fee.required' => 'Please fill the tuition_fee field.',
				'agent_students.*.funding_source.required' => 'Funding source is missing in given document.',
			]);

	        if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$now=$carbon->now()->toDateTimeString();

			$status = model('Status')::where('code', 'as_submission_pending')->first();

			$agent_uni=$agent_company->agent_universities()->first();

			foreach ($req->agent_students as $item) {

				/* $as_list=model('AgentStudentList')::firstOrCreate([
					'intake_id'=> $item['intake_id'],
					'agent_company_id'=> $auth_user->institute_id,
				], [
					'list_code'=>gen_agent_student_list_code($auth_user->institute_id, $item['intake_id']),
					'added_by'=>$auth_user->id,
					'created_at'=>$now
				]); */

				$intake_month=\Carbon\Carbon::createFromFormat(
					'Y-m-d',
					$item['intake_year'].'-'.$item['intake_month'].'-01'
				)->toDateTimeString();

				$student_info = model('AgentStudent')::create([
					'uni_ref_no' => $item['uni_ref_no'],
					'first_name' => $item['first_name'],
					'last_name' => $item['last_name'],
					'dob' => new Carbon($item['dob']),
					'country_id' => $item['country_id'],
					'subject' => $item['subject'],
					'course_level_id' => $item['course_level_id'],
					'tuition_fee' => $item['tuition_fee'],
					'funding_source' => $item['funding_source'],
					'domicile' => $item['domicile'],
					//'intake_id' => $item['intake_id'],
					'intake_month'=>$intake_month,
					//'intake_year' => $item['intake_year'],
					'submission_status_id' => $status->id,
					'added_by' => $auth_user->id,
					'agent_company_id' => $auth_user->institute_id,
					//'list_id'=>$as_list->id,
					'created_at' =>$now
				]);

/* 				$duplicate_agent_students=model('AgentStudent')::where([
					'uni_ref_no'=>$student_info->uni_ref_no,
					['agent_company_id', '!=', $agent_company->id]
				])->whereMonth(
					'intake_month', $item['intake_month']
				)->whereYear(
					'intake_month', $item['intake_year']
				)->get();

				$agent_tagged_status=get_status('agent_tagged_status_dispute');

				foreach($duplicate_agent_students as $agent_student){

					\DB::table('as_duplicate_entries')->insert([
						[
							'uni_id'=>empty($agent_uni)?NULL:$agent_uni->id,
							'agent_company_id'=>$student_info->agent_company_id,
							'uni_ref_no'=>$student_info->uni_ref_no,
							'source_as_id'=>$student_info->id,
							'duplicate_as_id'=>$agent_student->id
						]
					]);

					$student_info->update([
						'duplicate_exists'=>1,
						'dispute_status'=>1,
						'agent_tagged_status'=>$agent_tagged_status->id
					]);

					$agent_student->update([
						'duplicate_exists'=>1,
						'dispute_status'=>1,
						'agent_tagged_status'=>$agent_tagged_status->id
					]);

				} */

			}

			return res_msg('Students Added Successfully!.');

		} else if ($name == "upload_agent_company_logo") {
			
			//info ($req->all());

			$validator = Validator::make($req->all(), [
				'image_file' => 'required|mimes:jpg,gif,png',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$aws_media=upload_aws_media($req->image_file, [
				'model'=>get_class($agent_company),
				'model_id'=>$agent_company->id
			]);

			if($agent_company->logo_media_id){
				delete_aws_media($agent_company->logo_media_id);
			}

			$agent_company->logo_media_id=$aws_media->id;
			$agent_company->update();

			return res_msg('Company logo uploaded successfully!.', 200, [
				'logo_url' => tmp_aws_media($aws_media)
			]);

		} else if ($name == "update_agency_headquarter_data") {
			
			$validator = Validator::make($req->all(), [
				'address_one' => 'required',
				// 'state' => 'required',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$agentoffice = model('AgentOffice')::where('agent_company_id', $agent_company->id)->first();

			if ($agentoffice) {
				$agentoffice->update([
					'address_one' => $req->address_one,
					'address_two' => $req->address_two,
					'state' => $req->state,
					'city' => $req->city,
					'zipcode' => $req->zipcode,
					'country_id' => $req->country_id,
					'added_by' => $auth_user->id,
					'updated_at' => $carbon->now()
				]);
			} else {
				model('Agentoffice')::create([
					'agent_company_id' => $agent_company->id,
					'address_one' => $req->address_one,
					'address_two' => $req->address_two,
					'state' => $req->state,
					'city' => $req->city,
					'zipcode' => $req->zipcode,
					'country_id' => $req->country_id,
					'added_by' => $auth_user->id,
				]);
			}

			return res_msg('Headquarter data updated successfully!', 201);
		} else if ($name == "update_agency_contact_person_data") {

			$validator = Validator::make($req->all(), [
				'contact_person_designation' => 'required',
				'contact_country_id' => 'required',
				'contact_phone' => 'required|min:11|numeric',
				'contact_email' => 'required|email',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$agentCompanyProfile = model('AgentCompanyProfile')::where('agent_company_id', $req->agent_company_id)->first();

			if ($agentCompanyProfile) {
				$agentCompanyProfile->update([
					'contact_person_name' => $req->contact_person_name,
					'address_two' => $req->address_two,
					'contact_person_designation' => $req->contact_person_designation,
					'contact_country_id' => $req->contact_country_id,
					'contact_phone' => $req->contact_phone,
					'contact_email' => $req->contact_email,
					'added_by' => $auth_user->id,
					'updated_at' => $carbon->now()
				]);
			} else {
				model('AgentCompanyProfile')::create([
					'agent_company_id' => $req->agent_company_id,
					'contact_person_name' => $req->contact_person_name,
					'address_two' => $req->address_two,
					'contact_person_designation' => $req->contact_person_designation,
					'contact_country_id' => $req->contact_country_id,
					'contact_phone' => $req->contact_phone,
					'contact_email' => $req->contact_email,
					'added_by' => $auth_user->id,
				]);
			}

			return res_msg('Contact person data updated successfully!', 201);
		} else if ($name == "update_agency_web_and_social_data") {

			$agentCompanyProfile = model('AgentCompanyProfile')::where('agent_company_id', $req->agent_company_id)->first();

			if ($agentCompanyProfile) {
				$agentCompanyProfile->update([
					'website' => $req->website,
					'twitter' => $req->twitter,
					'facebook' => $req->facebook,
					'linkedin' => $req->linkedin,
					'instagram' => $req->instagram,
					'agent_company_id' => $req->agent_company_id,
					'added_by' => $auth_user->id,
					'updated_at' => $carbon->now()
				]);
			} else {
				model('AgentCompanyProfile')::create([
					'agent_company_id' => $req->agent_company_id,
					'website' => $req->website,
					'twitter' => $req->twitter,
					'facebook' => $req->facebook,
					'linkedin' => $req->linkedin,
					'instagram' => $req->instagram,
					'agent_company_id' => $req->agent_company_id,
					'added_by' => $auth_user->id,
				]);
			}

			return res_msg('Web & social data updated successfully!', 201);
		} else if ($name == "submit_agent_all_student") {

			$agentStudentCurrentStatus = model('Status')::where('code', 'as_submission_pending')->first();
			$agentStudentSubmissionStatus = model('Status')::where('code', 'as_submission_submitted')->first();

			$intake=model('UniversityIntake')::find($req->intake_id);

			if(empty($intake)){
				return res_msg('Found not intake against given request.', 422);
			}

			DB::beginTransaction();

			try {

				$as_list=model('AgentStudentList')::firstOrCreate([
					'intake_id'=> $req->intake_id,
					'agent_company_id'=> $auth_user->institute_id,
				], [
					'list_code'=>gen_agent_student_list_code($auth_user->institute_id, $req->intake_id),
					'added_by'=>$auth_user->id,
					'created_at'=>now()->toDateString()
				]);

				$as_list->submitted_at = $carbon->now();
				$as_list->agent_submitted = 1;
				$as_list->save();

				DB::table('agent_students')->where([
					'agent_company_id' => $agent_company->id,
					'intake_id' => $req->intake_id,
					'submission_status_id' => $agentStudentCurrentStatus->id,
				])->WhereNotNull('added_to_intake_at')
				->whereNotNull('intake_id')
				->update([
					'submission_status_id' => $agentStudentSubmissionStatus->id,
					'added_by' => $auth_user->id,
					'updated_at' => $carbon->now(),
					'list_id'=>$as_list->id
				]);

				DB::commit();
				// all good
			}catch(\Exception $ex){
				DB::rollback();
				return res_msg($ex->getMessage(), 403);
			}

			try{

				$uni_users=model('User')::where([
					'active'=>1,
					'user_type'=>'university',
					'institute_id'=>$intake->uni_id
				])->get();

				\Notification::send(
					$uni_users,
					new \App\Notifications\AgentIntakeStudentSubmitted(
						$as_list, $auth_user->name
					)
				);

				$mail_view=new \App\Mail\Agent\StudentSubmissionNotificationToAgent($as_list);		
				$mail_body=$mail_view->render();



				postmark_tsn_email(
					'newsletter@samsglobal.co.uk',
					$mail_view->agent->email,
					$mail_view->subject,
					$mail_body
				);

			}catch(\Exception $ex){
				return res_msg($ex->getMessage(), 403);
			}

			return res_msg('Agent all student submitted successfully!', 201);

		} else if ($name == "submit_agent_all_student_uclan_agent") {

			$as_submission_not_submitted_status = get_status('as_submission_not_submitted');
			$agentStudentSubmissionStatus = get_status('as_submission_submitted');

			$intake=model('UniversityIntake')::find($req->intake_id);
			
			if(empty($intake)){
				return res_msg('Found not intake against given request.', 422);
			}
			
			$uni=$intake->university;

			DB::beginTransaction();

			try {

				$as_list=model('AgentStudentList')::firstOrCreate([
					'intake_id'=> $req->intake_id,
					'agent_company_id'=> $auth_user->institute_id,
				], [
					'list_code'=>gen_agent_student_list_code($auth_user->institute_id, $req->intake_id),
					'added_by'=>$auth_user->id,
					'created_at'=>now()->toDateString()
				]);

				$as_list->submitted_at = $carbon->now();
				$as_list->agent_submitted = 1;
				$as_list->save();


				$agent_students = model('AgentStudent')::where([
					'agent_company_id' => $agent_company->id,
					'intake_id' => $req->intake_id,
					// 'submission_status_id' => $as_submission_not_submitted_status->id,
				])->WhereNotNull('added_to_intake_at')
				->whereNotNull('intake_id')
				->get();

				$uniAgentCompany = model('UniAgentCompany')::where('agent_company_id', $auth_user->institute_id)->first();

				foreach($agent_students as $student_info) {


					$duplicate_agent_students=model('AgentStudent')::where([
						'uni_ref_no'=>$student_info->uni_ref_no,
						['agent_company_id', '!=', $agent_company->id],
						'intake_id' => $student_info->intake_id
					])->get();
	
					$agent_tagged_status=get_status('agent_tagged_status_dispute');
	
					foreach($duplicate_agent_students as $agent_student){
	
						\DB::table('as_duplicate_entries')->insert([
							[
								'uni_id'=> $uniAgentCompany->uni_id,
								'agent_company_id'=>$student_info->agent_company_id,
								'intake_id'=>$student_info->intake_id,
								'uni_ref_no'=>$student_info->uni_ref_no,
								'source_as_id'=>$student_info->id,
								'duplicate_as_id'=>$agent_student->id
							]
						]);
	
						$student_info->update([
							'duplicate_exists'=>1,
							'dispute_status'=>1,
							'agent_tagged_status'=>$agent_tagged_status->id
						]);
	
						$agent_student->update([
							'duplicate_exists'=>1,
							'dispute_status'=>1,
							'agent_tagged_status'=>$agent_tagged_status->id
						]);

						/* Code to send dispute related email */
						$src_as_agent_acc_mgr_id=cn($student_info, 'agent_company.assigned_account_manager.id', NULL);

						$duplicate_as_agent_acc_mgr_id=cn($agent_student, 'agent_company.assigned_account_manager.id', NULL);

						if($src_as_agent_acc_mgr_id != $duplicate_as_agent_acc_mgr_id){
							try{

								$mail_view=new \App\Mail\Uclan\DisputeNotificationEmail(
									$intake, $agent_student
								);
										
								$html_body=$mail_view->render();

								$mail=new \App\Helpers\SendMailViaDbConfig(
									$uni, 
									"Dispute Alert {$agent_student->uni_ref_no}"
								);

								$mail->setBody(
									$html_body
								)->setRecipient(
									$mail_view->acc_mgr->email
								)->send();

							}catch(\Exception $ex){					
								info($ex->getMessage());					
							}

						}
						/* End of code to send dispute related email */
	
					}

					/* Code to send dispute related email */
					if($student_info->agent_tagged_status==$agent_tagged_status->id){

						try{

							$mail_view=new \App\Mail\Uclan\DisputeNotificationEmail(
								$intake, $student_info
							);

							$html_body=$mail_view->render();

							$mail=new \App\Helpers\SendMailViaDbConfig(
								$uni, 
								"Dispute Alert {$student_info->uni_ref_no}"
							);
		
							$mail->setBody(
								$html_body
							)->setRecipient(
								$mail_view->acc_mgr->email
							)->send();
		
						}catch(\Exception $ex){					
							info($ex->getMessage());					
						}

					}
					/* End of code to send dispute related email */

				} //End of $agent_students foreach


				DB::table('agent_students')->where([
					'agent_company_id' => $agent_company->id,
					'intake_id' => $req->intake_id,
					// 'submission_status_id' => $as_submission_not_submitted_status->id,
				])->WhereNotNull('added_to_intake_at')
				->whereNotNull('intake_id')
				->update([
					'submission_status_id' => $agentStudentSubmissionStatus->id,
					'added_by' => $auth_user->id,
					'updated_at' => $carbon->now(),
					'list_id'=>$as_list->id
				]);

				// Set Student percentage with commission
				$uniAgentCompany = model('UniAgentCompany')::with('university')->where('agent_company_id', $agent_company->id)->first();
				$as_list = model('AgentStudentList')::with('agent_students', 'agent_company')->where('id', $as_list->id)->first();

				foreach($as_list->agent_students as $student) {
					
					$uclan_comm=\App\Helpers\ProcessUclanCommission::init(
						$uniAgentCompany->university, $as_list->agent_company
					);

					$ulcan_commission=$uclan_comm->getPreIoStatusCommission();
					if ($ulcan_commission->percentage > 0) {
						$commission = ($student->tuition_fee * ($ulcan_commission->percentage / 100));
					} else {
						$commission = 0;
					}

					$student->update([
						'commissionable_tuition_fee' => $student->tuition_fee,
						'commission_percentage' => $ulcan_commission->percentage,
						'commission' => $commission,
					]);
				}

				DB::commit();
				// all good
			}catch(\Exception $ex){
				DB::rollback();
				return res_msg($ex->getMessage(), 403);
			}

			try{

				$uni_users=model('User')::where([
					'active'=>1,
					'user_type'=>'university',
					'institute_id'=>$intake->uni_id
				])->get();

				\Notification::send(
					$uni_users,
					new \App\Notifications\AgentIntakeStudentSubmitted(
						$as_list, $auth_user->name
					)
				);

				$mail_view=new \App\Mail\Agent\StudentSubmissionNotificationToAgent($as_list);		
				$mail_body=$mail_view->render();

				$uniAgentCompany = model('UniAgentCompany')::with('university')->where('agent_company_id', $auth_user->institute_id)->first();
				try{

					$mail=new \App\Helpers\SendMailViaDbConfig($uniAgentCompany->university, $mail_view->subject);

					$mail->setBody(
						$mail_body
					)->setRecipient(
						$mail_view->agent->email
					)->send();

				}catch(\Exception $ex){					
					return res_msg($ex->getMessage(), 403);					
				}

			}catch(\Exception $ex){
				return res_msg($ex->getMessage(), 403);
			}

			return res_msg('Agent all student submitted successfully!', 201);

		} else if ($name == "update_agent_student_info") {

			$validator = Validator::make($req->all(), [
				'first_name' => 'required',
				'last_name' => 'required',
				// 'dob' => 'required',
				// 'course_level_id' => 'required',
				// 'subject' => 'required',
				// 'country_id' => 'required',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}
			
			$AgentStudent = model('AgentStudent')::find($req->id);
			$AgentStudent->update([
				'uni_id' => $auth_user->institute_id,
				'first_name' => $req->first_name,
				'last_name' => $req->last_name,
				'dob' => empty($req->dob) ? NULL : new Carbon($req->dob),
				// 'course_level_id' => $req->course_level_id,
				'subject' => $req->subject,
				'country_id' => $req->country_id,
				'updated_at' => $carbon->now()
			]);

			return res_msg('Data updated successfully!');
		} else if ($name == "update_agency_contact_data") {
			
			$validator = Validator::make($req->all(), [
				'company_name' => 'required',
				'admin_email' => 'required|email',
				'primary_phone' => 'required|min:11|numeric',
				'agent_mobile_country_id' => 'required',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$agent_company = model('AgentCompany')::find($req->id);

			$agent_active_status=get_status('uni_agent_status_approved');

			$agent_company->update([
				'name' => $req->company_name,
				'email' => $req->admin_email,
				'uni_status_id'=>$agent_active_status->id,
				'agent_mobile_country_id' => $req->agent_mobile_country_id,
				'agent_mobile' => $req->primary_phone,
				'contact_person' => $req->contact_person,
				'contact_email' => $req->contact_email,
				'contact_number_country_id' => $req->contact_number_country_id,
				'contact_number' => $req->contact_number,
				'contact_person_designation' => $req->contact_person_designation,
				'signup_setup_completed' => 1,
				'updated_at' => $carbon->now()
			]);		


			// $uni=model('University')::first();
			$uni=$agent_company->agent_universities->first();
			if(empty($uni)){
				return response(['msg' => 'Found no associated university.'], 403);
			}
			$mail_view=new \App\Mail\Agent\WelcomeEmail($uni);
	
			$mail_from='newsletter@samsglobal.co.uk';
			$subject="Welcome to UCLan";
	
			
			$html_body=$mail_view->with([
				'to_email'=>$req->admin_email
			])->render();

	
			postmark_tsn_email($mail_from, $req->admin_email, $subject, $html_body);

			act_log([
				'code'=>'agent_company_signup_completion',
				'model'=>$agent_company,
				'action'=>'Update',
				'subject'=> "{$agent_company->name} sign up process completed successfully",
				'user'=>$auth_user,
			]);

			act_log([
				'code'=>'agent_company_welcome_notification',
				'model'=>$agent_company,
				'action'=>'Update',
				'subject'=> "A welcome email has been sent to {$agent_company->name}",
				'user'=>$auth_user,
			]);

			return res_msg('You have successfully setup your account. Now enjoy the journey!');

		} else if ($name == "update_agency_contact_data_uclan_agent") {
			
			$validator = Validator::make($req->all(), [
				'company_name' => 'required',
				'admin_email' => 'required|email',
				'primary_phone' => 'required|min:11|numeric',
				'agent_mobile_country_id' => 'required',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$agent_company = model('AgentCompany')::find($req->id);

			$agent_active_status=get_status('uni_agent_status_approved');

			$agent_company->update([
				'name' => $req->company_name,
				'email' => $req->admin_email,
				'uni_status_id'=>$agent_active_status->id,
				'agent_mobile_country_id' => $req->agent_mobile_country_id,
				'agent_mobile' => $req->primary_phone,
				'contact_person' => $req->contact_person,
				'contact_email' => $req->contact_email,
				'contact_number_country_id' => $req->contact_number_country_id,
				'contact_number' => $req->contact_number,
				'contact_person_designation' => $req->contact_person_designation,
				'signup_setup_completed' => 1,
				'updated_at' => $carbon->now()
			]);		


			// $uni=model('University')::first();
			$uni=$agent_company->agent_universities->first();
			if(empty($uni)){
				return response(['msg' => 'Found no associated university.'], 403);
			}
			$mail_view=new \App\Mail\Agent\WelcomeEmail($uni);
	
			$mail_from='newsletter@samsglobal.co.uk';
			$subject="Welcome to UCLan";
	
			
			$html_body=$mail_view->with([
				'to_email'=>$req->admin_email
			])->render();

	
			$uniAgentCompany = model('UniAgentCompany')::with('university')->where('agent_company_id', $auth_user->institute_id)->first();
            try{

                $mail=new \App\Helpers\SendMailViaDbConfig($uniAgentCompany->university, $subject);

                $mail->setBody(
                    $html_body
                )->setRecipient(
                    $req->admin_email
                )->send();

            }catch(\Exception $ex){					
                return res_msg($ex->getMessage(), 403);					
            }

			act_log([
				'code'=>'agent_company_signup_completion',
				'model'=>$agent_company,
				'action'=>'Update',
				'subject'=> "{$agent_company->name} sign up process completed successfully",
				'user'=>$auth_user,
			]);

			act_log([
				'code'=>'agent_company_welcome_notification',
				'model'=>$agent_company,
				'action'=>'Update',
				'subject'=> "A welcome email has been sent to {$agent_company->name}",
				'user'=>$auth_user,
			]);

			return res_msg('You have successfully setup your account. Now enjoy the journey!');

		} elseif($name == 'download_student_in_excel'){
			
			
			$query=model('AgentStudent')::with(
				'country','course_level', 'submission_status'
			)->where(
				'agent_company_id', $agent_company->id
			);

			if ($req->country_id) {
				$query->where('country_id', $req->country_id);
			}

			if ($req->course_level_id) {
				$query->where('course_level_id', $req->course_level_id);
			}

			if ($req->submission_status_id) {
				$query->where('submission_status_id', $req->submission_status_id);
			}

			if ($req->uni_ref_no) {
				$query->where('uni_ref_no', $req->uni_ref_no);
			}

			if ($req->name) {
				$query->where('first_name', 'like', "{$req->name}%")
					->orwhere('last_name', 'like', "{$req->name}%");
			}

			if ($req->last_name) {
				$query->where('last_name', 'like', "{$req->last_name}%");
			}

			if ($req->start_date) {
				$date_range = explode('to', $req->start_date);

				$intake = model('UniversityIntake')::whereBetween(
					'start_date', [now()->parse(trim($date_range[0]))->toDateString(), now()->parse(trim($date_range[1]))->toDateString()]
				)->first();

				if ($intake) {
					$query->where('intake_id', $intake->id);
				}
			}

			$studentList=$query->get();

			return Excel::download(new AgentStudentExport, 'students.xlsx');

		} else if ($name == "add_to_intake_agent_student") {

			$v=validate_ajax([
				// 'id'=>'required|exists:agent_students',
				'id'=>'required',
				'intake_id'=>'required|exists:uni_intakes,id'
			]);

			if($v->error) return $v->msg;

			$status_not_submitted = get_status('as_submission_not_submitted');

			if ($req->id == 'all') {
				model('AgentStudent')::with('country','course_level', 'submission_status', 'intake')
				->where([
					'agent_company_id' => $agent_company->id
				])->whereNull('intake_id')
				->update([
					'intake_id'=>$req->intake_id,
					'submission_status_id' => $status_not_submitted->id,
					'added_to_intake_at' => $carbon->now()
				]);
	
				return res_msg('All Students added to intake successfully!');
			} else {
				$AgentStudent = model('AgentStudent')::find($req->id);
				$AgentStudent->update([
					'intake_id'=>$req->intake_id,
					'submission_status_id' => $status_not_submitted->id,
					'added_to_intake_at' => $carbon->now()
				]);
	
				return res_msg('Student added to intake successfully!');
			}
			
			

		} else if ($name == "delete_from_intake_agent_student") {
			$as_submission_pending = get_status('as_submission_pending');
			
			$AgentStudent = model('AgentStudent')::find($req->id);
			$AgentStudent->update([
				'added_to_intake_at' => NULL,
				'intake_id'=>NULL,
				'submission_status_id'=> $as_submission_pending->id,
			]);

			return res_msg('Student deleted from intake successfully!');

		} else if ($name == "add_to_intake_agent_all_students") {

			$v=validate_ajax([
				'intake_id'=>'required|exists:uni_intakes,id',
				'student_ids'=>'required|array',
				'checked_all'=>'required'
			]);

			if($v->error) return $v->msg;
			
			$AgentStudent = model('AgentStudent')::where([
				'agent_company_id'=>$agent_company->id
			])->whereNull(
				'added_to_intake_at'
			)->whereNull('intake_id');

			if($req->checked_all=='true'){

				$AgentStudent->update([
					'added_to_intake_at' => $carbon->now(),
					'intake_id'=>$req->intake_id
				]);

			}else{

				$AgentStudent->whereIn(
					'id', $req->student_ids
				)->update([
					'added_to_intake_at' => $carbon->now(),
					'intake_id'=>$req->intake_id
				]);

			}

			return res_msg('Selected students added to intake successfully!.');

		} elseif($name=="reset_user_password"){

			$validator = Validator::make($req->all(), [
				'old_password'=>'required',
				'password'=>'required|string|min:8|max:30|required_with:confirm_password|same:confirm_password',
				'confirm_password'=>'required|string|min:8|max:30',
			]);

			if($validator->fails()){
            
				$errors=$validator->errors()->all();
				return response(['msg'=>$errors[0]], 422);
	  
			}

			if (!\Hash::check($req->old_password, $auth_user->password)) {
				return res_msg('Old password not match', 403);
			}

			$user = model('User')::find($auth_user->id);

			$user->password = Hash::make($req->password);
			$user->update();
			
            $uni=$agent_company->agent_universities->first();
            if(empty($uni)){
				return response(['msg' => 'Found no associated university.'], 403);
			}

            $mail_view=new \App\Mail\University\AfterPasswordUpdateEmail($uni, $user);
    
            $mail_from='newsletter@samsglobal.co.uk';
            $subject="Your password has been changed";

            $html_body=$mail_view->with([
                'time'=>now()->toDateTimeString()
            ])->render();

            postmark_tsn_email($mail_from, $user->email, $subject, $html_body);

			return res_msg('Password has been changed successfully!');
		} elseif($name=="reset_user_password_uclan_agent"){

			$validator = Validator::make($req->all(), [
				'old_password'=>'required',
				'password'=>'required|string|min:8|max:30|required_with:confirm_password|same:confirm_password',
				'confirm_password'=>'required|string|min:8|max:30',
			]);

			if($validator->fails()){
            
				$errors=$validator->errors()->all();
				return response(['msg'=>$errors[0]], 422);
	  
			}

			if (!\Hash::check($req->old_password, $auth_user->password)) {
				return res_msg('Old password not match', 403);
			}

			$user = model('User')::find($auth_user->id);

			$user->password = Hash::make($req->password);
			$user->update();
			
            $uni=$agent_company->agent_universities->first();
            if(empty($uni)){
				return response(['msg' => 'Found no associated university.'], 403);
			}

            $mail_view=new \App\Mail\University\AfterPasswordUpdateEmail($uni, $user);
    
            $mail_from='newsletter@samsglobal.co.uk';
            $subject="Your password has been changed";

            $html_body=$mail_view->with([
                'time'=>now()->toDateTimeString()
            ])->render();

			$uniAgentCompany = model('UniAgentCompany')::with('university')->where('agent_company_id', $user->institute_id)->first();
            try{

                $mail=new \App\Helpers\SendMailViaDbConfig($uniAgentCompany->university, $subject);

                $mail->setBody(
                    $html_body
                )->setRecipient(
                    $user->email
                )->send();

            }catch(\Exception $ex){					
                return res_msg($ex->getMessage(), 403);					
            }

			return res_msg('Password has been changed successfully!');
		} else if($name=="save_student_list_comment"){

			$validator = Validator::make($req->all(), [
				'visible_type' => 'required|string|in:user_type_agent,user_type_university',
				'message' => 'required|string',
				'list_id' => 'required'
			], [
				'visible_type.required' => 'Please select user type.'
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$creator_type=get_status('user_type_university');
			$visible_type=get_status($req->visible_type);

			model('StudentListComment')::create([
				'list_id'=>$req->list_id,
				'creator_type_id'=>$creator_type->id,
				'creator_id'=>$auth_user->id,
				'visible_type_id'=>$visible_type->id,
				'message'=>$req->message
			]);

			return res_msg('Comment submitted successfully.');

		}elseif($name=="save_student_list_request"){

			$validator = Validator::make($req->all(), [
				'message' => 'required|string',
				'attachments'=>'nullable|array',
				'attachments.*.file'=>'required|file|max:5000|mimes:png,jpg,pdf,xlsx,xls,doc,docx,csv,txt'
			], [
				'attachments.*.file.required'=>'Add vaild file format for attachments',
				'attachments.*.file.file'=>'Add vaild file format for attachments',
				'attachments.*.file.max'=>'Each attached file size can\'t exceed 5MB.',
				'attachments.*.file.mimes'=>'Please upload permitted file type only'
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$as_list=model('AgentStudentList')::find($req->list_id);

			$creator_type=get_status('user_type_agent');

			if($req->req_type_id){
				$as_list_req_type=get_status((int) $req->req_type_id);
			}else{
				$as_list_req_type=get_status('as_list_req_others');
			}

			$uni=$agent_company->agent_universities()->first();

			$as_list_req=model('StudentListRequest')::create([
				'uni_id'=>empty($uni)?NULL:$uni->id,
				'list_id'=>$req->list_id,
				'creator_type_id'=>$creator_type->id,
				'creator_id'=>$auth_user->id,
				'student_id'=>$req->student_id,
				//'visible_type_id'=>$visible_type->id,
				'message'=>$req->message,
				'req_type_id'=>$as_list_req_type->id
			]);

			$attachments=$req->attachments;

			if($attachments){

				foreach($attachments as $row){

					upload_aws_media($row['file'], [
						'model'=>get_class($as_list_req),
						'model_id'=>$as_list_req->id,
						'note'=>empty($row['remarks'])?NULL:$row['remarks']
					]);
	
				}

			}

			$uni_users=model('User')::where([
				'active'=>1,
				'institute_id'=>cn($as_list, 'intake.uni_id', NULL),
				'user_type'=>'university'
			])->get();
			
			$uniAgentCompany = model('UniAgentCompany')::with('university')->where('agent_company_id', $auth_user->institute_id)->first();

			$query = "";
			$url = "";
			$subject = "";

			if ($req->student_id) {
				$agent_student = model('AgentStudent')::find($req->student_id);
				$query = "uni_ref_no={$agent_student->uni_ref_no}&
				id={$agent_student->student_id}&
				list_id={$agent_student->list_id}&
				list_request_id={$as_list_req->id}&
				action=communication_request";

				$url="{$uniAgentCompany->university->samspay_url_for_university}/#/gateway/communications/query?".$query;
				$subject= "New Message Received for Student ID - {$as_list_req->student_id}";
			} else {
				$query = "list_id={$req->list_id}&list_request_id={$as_list_req->id}&action=communication_request";
				$url="{$uniAgentCompany->university->samspay_url_for_university}/#/gateway/communications/query?".$query;
				$subject= "New Message Received for List ID - {$as_list->list_code}";
			}

			\Notification::send(
				$uni_users,
				new \App\Notifications\StudentListRequest($as_list_req, $url)
			);

			$uni=$agent_company->agent_universities->first();

			$users = model('User')::whereIn('id', [$agent_company->account_manager_id, $as_list_req->creator_id])->get();

			if(empty($uni)){
				return response(['msg' => 'Found no associated university.'], 403);
			}

			$mail_view=new \App\Mail\UclanAgent\AsListCommunicationEmail($as_list_req, $uni, $agent_company, $url);

			$mail_from='newsletter@samsglobal.co.uk';
			// $subject= "Student List request of {$agent_company->name} ";

			$html_body=$mail_view->with([
				'time'=>now()->toDateTimeString()
			])->render();

			$uniAgentCompany = model('UniAgentCompany')::with('university')->where('agent_company_id', $auth_user->institute_id)->first();

			foreach($users as $user) {

				try{

					$mail=new \App\Helpers\SendMailViaDbConfig($uniAgentCompany->university, $subject);

					$mail->setBody(
						$html_body
					)->setRecipient(
						$user->email
					)->send();

				}catch(\Exception $ex){					
					return res_msg($ex->getMessage(), 403);					
				}
			}

			return res_msg('Communication message to university submitted successfully.');

		}elseif($name=="save_student_list_req_comment"){

			$v=Validator::make($req->all(), [
				'list_request_id'=>'required',
				'comment' => 'required',
				'attachments'=>'nullable|array',
				'attachments.*.file'=>'required|file|max:5000|mimes:png,jpg,pdf,xlsx,xls,doc,docx,csv,txt'
			], [
				'attachments.*.file.required'=>'Add vaild file format for attachments',
				'attachments.*.file.file'=>'Add vaild file format for attachments',
				'attachments.*.file.max'=>'Each attached file size can\'t exceed 5MB.',
				'attachments.*.file.mimes'=>'Please upload permitted file type only'
			]);

			if($v->fails()){
				$errors = $v->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$as_list_req=model('StudentListRequest')::find($req->list_request_id);

			$comment=model('StudentListRequestComment')::create([
				'list_request_id'=>$req->list_request_id,
				'comment'=>$req->comment,
				'creator_id'=>$auth_user->id
			]);

			$attachments=$req->attachments;

			if($attachments){

				foreach($attachments as $row){

					upload_aws_media($row['file'], [
						'model'=>get_class($comment),
						'model_id'=>$comment->id,
						'note'=>empty($row['remarks'])?NULL:$row['remarks']
					]);
	
				}

			}

			$uni_users=model('User')::where([
				'active'=>1,
				'institute_id'=>cn($as_list_req, 'agent_student_list.intake.uni_id', NULL),
				'user_type'=>'university'
			])->get();

			$as_list=model('AgentStudentList')::find($as_list_req->list_id);

			$uniAgentCompany = model('UniAgentCompany')::with('university')->where('agent_company_id', $auth_user->institute_id)->first();

			// $url = "{$uniAgentCompany->university->samspay_url_for_university}/#/gateway/communications/";
			$query = "";
			$url = "";
			$subject = "";

			if ($as_list_req->student_id) {
				$agent_student = model('AgentStudent')::find($as_list_req->student_id);
				$query = "uni_ref_no={$agent_student->uni_ref_no}&
				id={$agent_student->student_id}&
				list_id={$agent_student->list_id}&
				list_request_id={$as_list_req->id}&
				action=communication_request";

				$url="{$uniAgentCompany->university->samspay_url_for_university}/#/gateway/communications/query?".$query;
				$subject= "New Message Received for Student ID - {$as_list_req->student_id}";
			} else {
				$query = "list_id={$as_list_req->list_id}&list_request_id={$as_list_req->id}&action=communication_request";
				$url="{$uniAgentCompany->university->samspay_url_for_university}/#/gateway/communications/query?".$query;
				$subject= "New Message Received for List ID - {$as_list->list_code}";
			}

			\Notification::send(
				$uni_users,
				new \App\Notifications\StudentListReqComment($comment, $url)
			);

			$agentStudent = model('AgentStudent')::find($as_list_req->student_id);
			if ($agentStudent) {
				act_log([
					'code' => 'activity_log_communication',
					'model' => $agentStudent,
					'action' => 'Comment',
					'subject' => "'$req->comment' Communication message replied",
					'user' => $auth_user,
				]);
			}

			$agentStudentList = model('AgentStudentList')::find($as_list_req->list_id);
			if ($agentStudentList) {
				act_log([
					'code' => 'activity_log_communication',
					'model' => $agentStudentList,
					'action' => 'Comment',
					'subject' => "'$req->comment' Communication message replied",
					'user' => $auth_user,
				]);
			}
			
			act_log([
				'code' => 'activity_log_communication',
				'model' => $as_list_req,
				'action' => 'Comment',
				'subject' => "'$req->comment' Communication message replied",
				'user' => $auth_user,
			]);
			
            $uni=$agent_company->agent_universities->first();

			$users = model('User')::whereIn('id', [$agent_company->account_manager_id, $as_list_req->creator_id])->get();

            if(empty($uni)){
				return response(['msg' => 'Found no associated university.'], 403);
			}

            $mail_view=new \App\Mail\UclanAgent\AsListCommunicationReplyEmail($comment, $uni, $agent_company, $url);
    
            $mail_from='newsletter@samsglobal.co.uk';
            // $subject= "{$agent_company->name} replied of student list request";

            $html_body=$mail_view->with([
                'time'=>now()->toDateTimeString()
            ])->render();

			$uniAgentCompany = model('UniAgentCompany')::with('university')->where('agent_company_id', $auth_user->institute_id)->first();

			foreach($users as $user) {

				try{

					$mail=new \App\Helpers\SendMailViaDbConfig($uniAgentCompany->university, $subject);

					$mail->setBody(
						$html_body
					)->setRecipient(
						$user->email
					)->send();

				}catch(\Exception $ex){					
					return res_msg($ex->getMessage(), 403);					
				}
			}

			return res_msg('Communications reply submitted successfully!.');

		}elseif($name=="update_list_req_status"){

			$v=Validator::make($req->all(), [
				'id' => 'required|exists:student_list_requests',
				'status' => 'required|string|in:Open,Closed',
				'status_remarks'=>'nullable|string|max:255'
			]);

			if($v->fails()) {

				$errors = $v->errors()->all();
				return response(['msg' => $errors[0]], 422);

			}

			$comment=model('StudentListRequest')::where([
				'id'=>$req->id
			])->update([
				'status'=>$req->status,
				'status_note'=>$req->status_remarks
			]);

			$as_list_req=model('StudentListRequest')::find($req->id);
			
			$agentStudent = model('AgentStudent')::find($as_list_req->student_id);
			if ($agentStudent) {
				act_log([
					'code' => 'activity_log_communication',
					'model' => $agentStudent,
					'action' => 'Comment',
					'subject' => "'$req->status_remarks' Communication message $req->status",
					'user' => $auth_user,
				]);
			}

			$agentStudentList = model('AgentStudentList')::find($as_list_req->list_id);
			if ($agentStudentList) {
				act_log([
					'code' => 'activity_log_communication',
					'model' => $agentStudentList,
					'action' => 'Comment',
					'subject' => "'$req->status_remarks' Communication message $req->status",
					'user' => $auth_user,
				]);
			}
			
			act_log([
				'code' => 'activity_log_communication',
				'model' => $as_list_req,
				'action' => 'Comment',
				'subject' => "'$req->status_remarks' Communication message $req->status",
				'user' => $auth_user,
			]);

			return res_msg('Student list request status updated.');

		}elseif($name=="set_notification_read_at"){

			$v=validate_ajax([
				'notification_id'=>'required|exists:notifications,id'
			]);

			if($v->error) return $v->msg;

			$auth_user->unreadNotifications()->where([
				'id'=>$req->notification_id
			])->update(['read_at' => now()]);

			return res_msg('Notification mark as read.');

		} else if($name == "agent_student_agent_accept_status_update"){

			$data = model('AgentStudent')::find($req->id);
			$data->agent_accept_status = $req->agent_accept_status;
			$data->update();


			act_log([
				'code'=>'agent_accept_status',
				'model'=>$data,
				'action'=>'Update',
				'value'=> $req->code,
				'subject'=> 'Agent accept status updated',
				'user'=>$auth_user,
			]);

			model('StatusRemarks')::updateOrCreate([
				'agent_student_id' => $req->id,
				'remarks_type' => 'agent_accepted',
				'stages' => 'AGT',
			],[
				'agent_student_list_id' => $req->list_id,
				'status_id' => $req->agent_accept_status,
				'remarks' => $req->swal_input,
				'added_by' => $auth_user->id,
				'added_at' => $carbon->now(),
			]);

			return res_msg('Agent accept status update Successfully!');

		}elseif($name=="save_stu_req"){

			//info($req->all());
			//return res_msg('Working...', 403);

			$validator = Validator::make($req->all(), [
				//'visible_type' => 'required|string|in:user_type_agent,user_type_university',
				'description' => 'required|string|max:255',
				//'list_id' => 'required',
				//'attachment'=>'nullable|file',
				'attachments'=>'nullable|array',
				'attachments.*'=>'required|file|max:5000|mimes:png,jpg,pdf,xlsx,xls,doc,docx,csv,txt',
				'need_to_upload'=>'required'
				//'req_type_id'=>'required'
			], [
				'visible_type.required' => 'Please select user type.',
				'attachments.*.file'=>'Add vaild file format for attachments',
				'attachments.*.max'=>'Each attached file size can\'t exceed 5MB.',
				'attachments.*.mimes'=>'Please upload permitted file type only',
				'need_to_upload.required'=>'Please select requirement type.'
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$as_list=model('AgentStudentList')::find($req->as_list_id);

			/* if($req->attachment){
				$aws_media=upload_aws_media($req->attachment);
			}else{
				$aws_media=NULL;
			} */
			
			$uni=$agent_company->agent_universities()->first();

			$stu_req=model('StudentRequirement')::create([
				'uni_id'=>empty($uni)?NULL:$uni->id,
				'agent_company_id'=>$agent_company->id,
				'as_list_id'=>$req->as_list_id,
				'student_id'=>$req->student_id,
				'creator_id'=>$auth_user->id,
				'description'=>$req->description,
				'need_to_upload'=>$req->need_to_upload,
				//'attachment_id'=>cn($aws_media, 'id', NULL)
			]);

			/* $attachments = $req->attachments;

			if ($attachments) {
				foreach($attachments as $key=>$attachment){

					upload_aws_media($attachment, [
						'model'=>get_class($as_list_req),
						'model_id'=>$as_list_req->id
					]);

				}
			} */

			/* \Notification::send(
				$agent_users,
				new \App\Notifications\StudentListRequest($as_list_req)
			); */

			/* $agent_users=model('User')::where([
				'active'=>1,
				'institute_id'=>$as_list->agent_company_id
			])->get();*/

			$uni_users=model('User')::where([
				'active'=>1,
				'institute_id'=>empty($uni)?NULL:$uni->id,
				'user_type'=>'university'
			])->get();

			$uniAgentCompany = model('UniAgentCompany')::with('university')->where('agent_company_id', $auth_user->institute_id)->first();

			$query = "uni_ref_no={$stu_req->agent_student->uni_ref_no}&id={$stu_req->agent_student->id}&list_id={$stu_req->agent_student->list_id}&action=requirement";
			$url = "{$uniAgentCompany->university->samspay_url_for_university}/#/gateway/dispute-list-by-intake/query?".$query;

			\Notification::send(
				$uni_users,
				new \App\Notifications\AsReqNotification($stu_req, $url)
			);

			return res_msg('Student requirement added successfully!.');

		}elseif($name=="save_stu_req_doc_or_info"){

			$v=Validator::make($req->all(), [
				'id'=>'required|exists:student_requirements',
				'information' => 'nullable|string',
				'attachments'=>'nullable|array',
				'attachments.*'=>'required|file|max:5000|mimes:png,jpg,pdf,xlsx,xls,doc,docx,csv,txt'
			], [
				'attachments.*.file'=>'Add vaild file format for attachments',
				'attachments.*.max'=>'Each attached file size can\'t exceed 5MB.',
				'attachments.*.mimes'=>'Please upload permitted file type only'
			]);

			if($v->fails()){
				$errors = $v->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$stu_req=model('StudentRequirement')::find($req->id);

			if($stu_req->need_to_upload && empty($req->attachments)){
				return res_msg('Please upload required document.', 422);
			}elseif(!$stu_req->need_to_upload && empty($req->information)){
				return res_msg('Please provide required information.', 422);
			}

			if($stu_req->need_to_upload){

				$attachments=$req->attachments;

				if($attachments){
	
					foreach($attachments as $key=>$attachment){
	
						if($key==0){
	
							$aws_media=upload_aws_media($attachment);
							$stu_req->aws_media_id=$aws_media->id;
							$stu_req->save();
	
						}else exit;
	
					}
	
				}

				$msg="Student's required document submitted successfully!.";
				$act_log_msg="Required document attached by {$agent_company->name}";

			}else{

				$stu_req->information=$req->information;
				$stu_req->req_provided_at = Carbon::now();
				$stu_req->save();

				$msg="Student's required infromation submitted successfully!.";
				$act_log_msg="Required information provided by {$agent_company->name}";

			}

			act_log([
				'code'=>'activity_log_student_requirement',
				'model'=>$stu_req->agent_student,
				'action'=>'Add',
				'subject'=>$act_log_msg,
				'user'=>$auth_user,
			]);

			$stu_req=model('StudentRequirement')::with(
				'uni', 'as_list', 'agent_student', 'media', 'added_by'
			)->find($req->id);

			$uniAgentCompany = model('UniAgentCompany')::with('university')->where('agent_company_id', $auth_user->institute_id)->first();

			$query = "uni_ref_no={$stu_req->agent_student->uni_ref_no}&id={$stu_req->agent_student->id}&list_id={$stu_req->agent_student->list_id}&action=requirement";
			$url = "{$uniAgentCompany->university->samspay_url_for_university}/#/gateway/dispute-list-by-intake/query?".$query;

			$uni_users=model('User')::where([
				'active'=>1,
				'user_type'=>'university',
				'institute_id'=>$uniAgentCompany->uni_id
			])->get();

			\Notification::send(
				$uni_users,
				new \App\Notifications\AsReqNotification($stu_req, $url)
			);

			return res_msg($msg, 200, [
				'active_stu_req'=>$stu_req
			]);

		} else if($name=="store_student_remarks"){

			$validator = Validator::make($req->all(), [
				'remarks' => 'required',
				'list_id' => 'required',
			], [
				'remarks.required'=>'Please enter remarks.',
				'list_id.required'=>'List id not found'
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			model('StudentRemark')::create([
				'uni_id' => $auth_user->institute_id,
				'agent_company_id' => $auth_user->id,
				'as_list_id' => $req->list_id,
				'remarks' => $req->remarks,
				'remarks_type' => 'agent',
				'added_by' => $auth_user->id,
			]);

			return res_msg('Student remarks added successfully!.');

		} else if ($name == "add_bank_account_information") {

			$validator = Validator::make($req->all(), [
				'bank_name' => 'required',
				'beneficiary_name' => 'required',
				'account_number' => 'required',
				'iban_number' => 'required',
				'sort_code' => 'required',
				'country_id' => 'required',
				// 'address' => 'required',
			], [
				'bank_name.required' => 'Please fill the bank name field',
				'beneficiary_name.required' => 'Please fill the beneficiary name field',
				'account_number.required' => 'Please fill the account number field',
				'iban_number.required' => 'Please fill the iban number field',
				'sort_code.required' => 'Please fill the sort code field',
				'country_id.required' => 'Please select the country from country dropdown field',
				// 'address.required' => 'Please fill the address field',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$bankAccountInformation = model('BankAccountInformation')::where('agent_company_id', $auth_user->institute_id)->first();

			model('BankAccountInformation')::create([
				'agent_company_id' => $auth_user->institute_id,
				'bank_name' => $req->bank_name,
				'beneficiary_name' => $req->beneficiary_name,
				'account_number' => $req->account_number,
				'iban_number' => $req->iban_number,
				'swift_code' => $req->swift_code,
				'sort_code' => $req->sort_code,
				'country_id' => $req->country_id,
				'address' => $req->address,
				'is_primary' => empty($bankAccountInformation) ? 1 : 0,
				'active' => empty($bankAccountInformation) ? 1 : 0,
				'created_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			return res_msg('Bank account information added successfully!');
		} else if ($name == "update_bank_account_information") {

			$validator = Validator::make($req->all(), [
				'bank_name' => 'required',
				'beneficiary_name' => 'required',
				'account_number' => 'required',
				'iban_number' => 'required',
				'sort_code' => 'required',
				'country_id' => 'required',
				// 'address' => 'required',
			], [
				'bank_name.required' => 'Please fill the bank name field',
				'beneficiary_name.required' => 'Please fill the beneficiary name field',
				'account_number.required' => 'Please fill the account number field',
				'iban_number.required' => 'Please fill the iban number field',
				'sort_code.required' => 'Please fill the sort code field',
				'country_id.required' => 'Please select the country from country dropdown field',
				// 'address.required' => 'Please fill the address field',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$bankAccountInformation = model('BankAccountInformation')::find($req->id);

			$bankAccountInformation->update([
				'bank_name' => $req->bank_name,
				'beneficiary_name' => $req->beneficiary_name,
				'account_number' => $req->account_number,
				'iban_number' => $req->iban_number,
				'swift_code' => $req->swift_code,
				'sort_code' => $req->sort_code,
				'country_id' => $req->country_id,
				'address' => $req->address,
				'active' => $req->active == 'true' ? 1: 0,
				'updated_at' => $carbon->now()
			]);

			return res_msg('Bank account information updated successfully!');
		} else if ($name == "delete_bank_account_information") {
			
			$bankAccountInformation = model('BankAccountInformation')::find($req->id);
			$bankAccountInformation->delete();

			return res_msg('Bank account deleted successfully!');

		} else if ($name == "active_inactive_bank_account_information") {

			$bankAccountInformation = model('BankAccountInformation')::find($req->id);

			$bankAccountInformation->update([
				'active' => $req->active == 'true' ? 1: 0,
				'updated_at' => $carbon->now()
			]);

			return res_msg('Bank account active status updated successfully!');
		} else if ($name == "update_bank_account_information_is_primary") {

			model('BankAccountInformation')::where([
				'agent_company_id' => $req->agent_company_id
			])
			->update([
				'is_primary' => 0,
				'updated_at' => $carbon->now()
			]);

			$bankAccountInformation = model('BankAccountInformation')::find($req->id);

			$bankAccountInformation->update([
				'is_primary' => 1,
				'updated_at' => $carbon->now()
			]);

			return res_msg('Bank account primary status updated successfully!');
		} else if ($name == "uclan_mulitiple_agent_student_excel_file_import") {

			$validator = Validator::make($req->all(), [
				'file' => 'required|mimes:xlsx',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$file = $req->file('file');
			

            $agentCompany = model('AgentCompany')::where('id', $auth_user->institute_id)->first();

			$agent_student_import = new \App\Imports\UclanAgentStudentImport($agentCompany);

			$agent_student_import->import($file);

			$imported_list = $agent_student_import->getImportedRows();

			foreach($imported_list as $key => $item){
		
				$agent_student_exists=model('AgentStudent')::where([
					'uni_ref_no'=>$item['uni_ref_no'],
					'agent_company_id'=>$agent_company->id
				])->exists();

				$imported_list[$key]['duplicate'] =$agent_student_exists?1:0;

			}

			return res_msg('Agent student Excel file imported successfully!', 201, [
				'success' => true,
				'imported_list' => $imported_list,
			]);

		} elseif($name=="uclan_mulitiple_agent_student_store"){

	        $validator = Validator::make($req->all(), [
	            'agent_students'=> 'required|array',
	            'agent_students.*.uni_ref_no' => 'required',
	            'agent_students.*.first_name' => 'required',
	            'agent_students.*.last_name' => 'required',
	            // 'agent_students.*.dob' => 'required|date',
	            // 'agent_students.*.country_id' => 'required',
	            // 'agent_students.*.subject' => 'required',
	            // 'agent_students.*.course_level' => 'required',
	            'agent_students.*.intake_month' => 'required',
	            'agent_students.*.intake_year' => 'required',
	            //'agent_students.*.intake_id' => 'required',
	            // 'agent_students.*.tuition_fee' => 'required',
	            // 'agent_students.*.funding_source' => 'required',
	        ], [
				'agent_students.*.uni_ref_no.required' => 'Please fill the uni_ref_no field.',
				'agent_students.*.first_name.required' => 'Please fill the first_name field.',
				'agent_students.*.last_name.required' => 'Please fill the last_name field.',
				// 'agent_students.*.dob.required' => 'Please fill the dob field.',
				// 'agent_students.*.country_id.required' => 'Please fill the country_id field.',
				// 'agent_students.*.subject.required' => 'Please fill the subject field.',
				// 'agent_students.*.course_level.required' => 'Please enter course_level number.',
				'agent_students.*.intake_month.required' => 'intake_month Not match or empty.',
				'agent_students.*.intake_year.required' => 'intake_year Not match or empty.',
				// 'agent_students.*.tuition_fee.required' => 'Please fill the tuition_fee field.',
				// 'agent_students.*.funding_source.required' => 'Funding source is missing in given document.',
			]);

	        if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$now=$carbon->now()->toDateTimeString();

			$status = model('Status')::where('code', 'as_submission_pending')->first();

			$agent_uni=$agent_company->agent_universities()->first();

			foreach ($req->agent_students as $item) {

				/* $as_list=model('AgentStudentList')::firstOrCreate([
					'intake_id'=> $item['intake_id'],
					'agent_company_id'=> $auth_user->institute_id,
				], [
					'list_code'=>gen_agent_student_list_code($auth_user->institute_id, $item['intake_id']),
					'added_by'=>$auth_user->id,
					'created_at'=>$now
				]); */

				$intake_month=\Carbon\Carbon::createFromFormat(
					'Y-m-d',
					$item['intake_year'].'-'.$item['intake_month'].'-01'
				)->toDateTimeString();

				$student_info = model('AgentStudent')::create([
					'uni_ref_no' => $item['uni_ref_no'],
					'first_name' => $item['first_name'],
					'last_name' => $item['last_name'],
					'dob' => empty($item['dob']) ? NULL : new Carbon($item['dob']),
					'country_id' => $item['country_id'],
					'subject' => $item['subject'],
					// 'course_level_id' => $item['course_level_id'],
					// 'tuition_fee' => $item['tuition_fee'],
					// 'funding_source' => $item['funding_source'],
					'domicile' => $item['domicile'],
					//'intake_id' => $item['intake_id'],
					'intake_month'=>$intake_month,
					//'intake_year' => $item['intake_year'],
					'submission_status_id' => $status->id,
					'added_by' => $auth_user->id,
					'agent_company_id' => $auth_user->institute_id,
					//'list_id'=>$as_list->id,
					'created_at' =>$now
				]);

/* 				$duplicate_agent_students=model('AgentStudent')::where([
					'uni_ref_no'=>$student_info->uni_ref_no,
					['agent_company_id', '!=', $agent_company->id]
				])->whereMonth(
					'intake_month', $item['intake_month']
				)->whereYear(
					'intake_month', $item['intake_year']
				)->get();

				$agent_tagged_status=get_status('agent_tagged_status_dispute');

				foreach($duplicate_agent_students as $agent_student){

					\DB::table('as_duplicate_entries')->insert([
						[
							'uni_id'=>empty($agent_uni)?NULL:$agent_uni->id,
							'agent_company_id'=>$student_info->agent_company_id,
							'uni_ref_no'=>$student_info->uni_ref_no,
							'source_as_id'=>$student_info->id,
							'duplicate_as_id'=>$agent_student->id
						]
					]);

					$student_info->update([
						'duplicate_exists'=>1,
						'dispute_status'=>1,
						'agent_tagged_status'=>$agent_tagged_status->id
					]);

					$agent_student->update([
						'duplicate_exists'=>1,
						'dispute_status'=>1,
						'agent_tagged_status'=>$agent_tagged_status->id
					]);

				} */

			}

			return res_msg('Students Added Successfully!.');

		}

		return response(['msg' => 'Name argument not specified.'], 403);
	}
}
