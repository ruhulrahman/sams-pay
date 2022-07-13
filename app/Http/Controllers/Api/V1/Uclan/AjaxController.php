<?php

namespace App\Http\Controllers\Api\V1\Uclan;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Notification;

class AjaxController extends Controller{

	public function get(Request $req, $name){

		$auth_user = $req->user();
		// $auth_user->user_permissions = $auth_user->user_permissions;
		$auth_uni = $auth_user->university;
		$carbon = new Carbon;
		$default_per_page = 50;

		if($name == "auth_user_info"){

			$user = model('User')::with('user_permissions.permission', 'university')->find($auth_user->id);

			/* Code Check User is super admin or system admin  */
			$user_is_super_or_system_admin=\DB::table('user_roles')->join(
				'roles', 'user_roles.role_id', '=', 'roles.id'
			)->where([
				'user_roles.user_id'=>$user->id
			])->whereIn(
				'roles.role_code', ['super_admin', 'system_admin']
			)->exists();
			/* End of code to Check User is super admin or system admin  */

			if($user_is_super_or_system_admin){

				$permissions = \DB::table('permits')->where([
					'active'=>1,
					['permits.permit_code', '!=', 'only_territory']
				])->pluck('permit_code');

			}else{

				$permissions = \DB::table('user_roles')->join(
					'role_permits', 'user_roles.role_id', '=', 'role_permits.role_id'
				)->join(
					'permits', 'role_permits.permit_id', '=', 'permits.id'
				)->where([
					'user_roles.id'=>$user->id,
					'permits.active' => 1,
				])->select('permits.permit_code as permit_code')->pluck('permit_code');

			}

			return res_msg('Authenticated user information', 200, [
				'auth_user' => $user,
				'permission_disable' => config('permission.disable_role_permission'),
				'countries' => model('Country')::select('id', 'name', 'iso_3166_2')->get(),
				'permissions' => $permissions,
			]);

		}elseif($name=="get_email_config"){

			return res_msg('University email configurations', 200, [
				'mail_config'=>model('EmailDriverConfig')::where([
					'uni_id'=>$auth_uni->id
				])->first()
			]);

		}elseif($name=="get_bulk_student_import_summary"){

			$intake=model('UniversityIntake')::find($req->intake_id);
			$bi_log=model('BatchImportLog')::find($req->import_log_id);

			$query = model('BulkAgentStudent')::where([
				'import_log_id'=>$bi_log->id
			]);


			if ($req->student_name) {
				$student_names = explode(" ", $req->student_name);

				foreach($student_names as $student_name) {
					$query->where('first_name', 'LIKE', "%$student_name%")
					->orwhere('middle_name', 'LIKE', "%$student_name%")
					->orwhere('last_name', 'LIKE', "%$student_name%");
				}
			}

			if ($req->uni_ref_no) {
				$query->where('uni_ref_no', $req->uni_ref_no);
			}

			if ($req->course_level) {
				$query->where('course_level_id', $req->course_level);
			}

			if ($req->verification_status) {
				$query->where('bulk_verification_status_id', $req->verification_status);
			}

			if ($req->agent_name_or_code) {
				$agentCompany = model('AgentCompany')::where('agent_code', $req->agent_name_or_code)
				->orWhere('name', 'LIKE', "%$req->agent_name_or_code%")->first();

				if ($agentCompany) {
					$query->where('agent_company_id', $agentCompany->id);
				}
			}

			$total_imported = (clone $query)->count();

			$related_agents = (clone $query)->whereNotNull(
				'agent_company_id'
			)->distinct('agent_company_id')->count();

			if(empty($intake) && empty($ba_log)){
				return res_msg('Unable to import this data please try again.', 403);
			}

			$course_levels=$auth_uni->course_levels()->select(
				"course_levels.id AS id", "course_levels.name AS label"
			)->get();

			return res_msg('Unable to import this data please try again.', 200, [
				'intake'=>$intake,
				'bi_log'=>$bi_log,
				'total_imported'=>$total_imported,
				'related_agents'=>$related_agents,
				'course_levels' => $course_levels
			]);

		}elseif($name=="get_bulk_agent_student_list"){
			
			/*Pagination insilization code*/
			$per_page = $default_per_page;
			$current_page = 1;

			if(request()->query('page')) $current_page=(int) request()->query('page');

			if($current_page > 1) $skip=$per_page*($current_page-1);
			else $skip=0;
			/*End of Pagination insilization code*/

			//$agentStudentList = model('AgentStudentList')::find($req->list_id);

			$qb=model('BulkAgentStudent')::with(
				'intake', 'university', 'course_level', 'bulk_verification_status', 'added_by'
			)->where([
				'bulk_intake_id'=>$req->intake_id
			])->orderBy('id', 'DESC');

			if ($req->student_name) {
				$student_names = explode(" ", $req->student_name);

				foreach($student_names as $student_name) {
					$qb->where('first_name', 'LIKE', "%$student_name%")
					->orwhere('middle_name', 'LIKE', "%$student_name%")
					->orwhere('last_name', 'LIKE', "%$student_name%");
				}
			}

			if ($req->uni_ref_no) {
				$qb->where('uni_ref_no', $req->uni_ref_no);
			}

			if ($req->course_level) {
				$qb->where('course_level_id', $req->course_level);
			}

			if ($req->verification_status) {
				$qb->where('bulk_verification_status_id', $req->verification_status);
			}

			if ($req->agent_name_or_code) {
				$agentCompany = model('AgentCompany')::where('agent_code', $req->agent_name_or_code)
				->orWhere('name', 'LIKE', "%$req->agent_name_or_code%")->first();

				if ($agentCompany) {
					$qb->where('agent_company_id', $agentCompany->id);
				}
			}
			
			$list_count=(clone $qb)->count();
			$list = $qb->skip($skip)->take($per_page)->get();

			return laravel_paginate_array($list_count, $per_page, $current_page, $list);

		}elseif($name=="bulk_student_upload_intake_info"){

			$intake=model('UniversityIntake')::with(
				'verification_status'
			)->find($req->intake_id);

			$bulk_v_status=get_status('bulk_verification_student_status_verified');

			$bulk_v_agent_not_matched_status=get_status(
				'bulk_verification_student_status_agent_not_matched'
			);

			$bulk_v_student_not_matched_status=get_status(
				'bulk_verification_student_status_student_not_matched'
			);

			$bulk_v_intake_not_matched_status=get_status(
				'bulk_verification_student_status_intake_not_matched'
			);

			$bs_qb=model('BulkAgentStudent')::where([
				'bulk_intake_id'=>$intake->id
			]);

			if ($req->student_name) {
				
					$bs_qb->where(function ($q) use($req) {
						$student_names = explode(" ", $req->student_name);

						foreach($student_names as $student_name) {
							$q->where('first_name', 'LIKE', "%$student_name%")
							->orwhere('middle_name', 'LIKE', "%$student_name%")
							->orwhere('last_name', 'LIKE', "%$student_name%");
						}
						// $q->where('first_name', 'LIKE', "%$req->student_name%")
						// ->orwhere('middle_name', 'LIKE', "%$req->student_name%")
						// ->orwhere('last_name', 'LIKE', "%$req->student_name%");
					});
					
			}

			if ($req->uni_ref_no) {
				$bs_qb->where('uni_ref_no', $req->uni_ref_no);
			}

			if ($req->course_level) {
				$bs_qb->where('course_level_id', $req->course_level);
			}

			if ($req->verification_status) {
				$bs_qb->where('bulk_verification_status_id', $req->verification_status);
			}

			if ($req->agent_name_or_code) {
				$agentCompany = model('AgentCompany')::where('agent_code', $req->agent_name_or_code)
				->orWhere('name', 'LIKE', "%$req->agent_name_or_code%")->first();

				if ($agentCompany) {
					$bs_qb->where('agent_company_id', $agentCompany->id);
				}
			}

			$bulk_v_students=(clone $bs_qb)->where([
				'bulk_verification_status_id'=>$bulk_v_status->id
			])->count();

			$bulk_v_agent_not_matched=(clone $bs_qb)->where([
				'bulk_verification_status_id'=>$bulk_v_agent_not_matched_status->id
			])->count();

			$bulk_v_student_not_matched=(clone $bs_qb)->where([
				'bulk_verification_status_id'=>$bulk_v_student_not_matched_status->id
			])->count();

			$bulk_v_intake_not_matched=(clone $bs_qb)->where([
				'bulk_verification_status_id'=>$bulk_v_intake_not_matched_status->id
			])->count();

			$course_levels=$auth_uni->course_levels()->select(
				"course_levels.id AS id", "course_levels.name AS label"
			)->get();

			return res_msg('Intake details', 200, [
				'intake'=>$intake,
				'bulk_students'=>(clone $bs_qb)->count(),
				'bulk_v_students'=>$bulk_v_students,
				'bulk_v_agent_not_matched'=>$bulk_v_agent_not_matched,
				'bulk_v_student_not_matched'=>$bulk_v_student_not_matched,
				'bulk_v_intake_not_matched'=>$bulk_v_intake_not_matched,
				'course_levels'=>$course_levels
			]);

		}elseif($name == "gateway_all_applications"){

			/*Pagination insilization code*/
			$per_page=$default_per_page;
			$current_page=1;

			if(request()->query('page')) $current_page=(int) request()->query('page');

			if($current_page > 1) $skip=$per_page*($current_page-1);
			else $skip=0;
			/*End of Pagination insilization code*/
			

			$past_date = now()->subDays(30)->toDateTimeString();
			$cur_date = now()->toDateTimeString();

			$qb = model('UniversityIntake')::with('intake_status', 'verification_status', 'university.agent_companies', 'intake_status')->where(
					'uni_id', $auth_user->institute_id
			)->orderBy('intake_month', 'DESC');

			if ($req->status) {
				$status = get_status($req->status);
				$qb->where('status', $status->id);
			}

			$intake_count=(clone $qb)->count();
			$intakes=$qb->skip($skip)->take($per_page)->get();

			$as_submitted_status=get_status('as_submission_submitted');

			$bulk_v_status=get_status('bulk_verification_student_status_verified');

			$bulk_v_agent_not_matched_status=get_status(
				'bulk_verification_student_status_agent_not_matched'
			);

			$bulk_v_student_not_matched_status=get_status(
				'bulk_verification_student_status_student_not_matched'
			);

			$bulk_v_intake_not_matched_status=get_status(
				'bulk_verification_student_status_intake_not_matched'
			);

	    $result=[];

		$user_is_super_or_system_admin=\DB::table('user_roles')->join(
			'roles', 'user_roles.role_id', '=', 'roles.id'
		)->where([
			'user_roles.user_id'=>$auth_user->id,
		])->whereIn(
			'roles.role_code', ['super_admin', 'system_admin']
		)->exists();

			if(has_permission($auth_user, 'only_territory') && !$user_is_super_or_system_admin){

				$territory_ids=model('Territory')::where([
					'territory_manager_id'=>$auth_user->id
				])->pluck('id');

				$territory_country_ids=model('TerritoryMap')::whereIn(
					'territory_id', $territory_ids
				)->where([
					'uni_id'=>$auth_uni->id
				])->pluck('country_id');

				$territory_related_agent_ids=$auth_uni->agent_companies()->whereIn('agent_companies.country_id', $territory_country_ids)->pluck('agent_companies.id')->toArray();

			}else{
				$territory_related_agent_ids=NULL;
			}

	    foreach($intakes as $row){

				if(is_array($territory_related_agent_ids)){

					$related_agents = model('AgentStudentList')::where([
						'intake_id' =>$row->id
					])->whereIn(
						'agent_company_id', $territory_related_agent_ids
					)->count();

					$as_qb=model('AgentStudent')::where([
						'intake_id' => $row->id,
						'submission_status_id'=>$as_submitted_status->id
					])->whereIn(
						'agent_company_id', $territory_related_agent_ids
					);

					$related_students = (clone $as_qb)->count();

				}else{

					$related_agents = model('AgentStudentList')::where(['intake_id' => $row->id])->count();

					$as_qb=model('AgentStudent')::where([
						'intake_id' => $row->id,
						'submission_status_id'=>$as_submitted_status->id
					]);

					$related_students = (clone $as_qb)->count();

				}

				$bs_qb=model('BulkAgentStudent')::where([
					'bulk_intake_id'=>$row->id
				]);

				/* $bulk_v_students=(clone $bs_qb)->where([
					'bulk_verification_status_id'=>$bulk_v_status->id
				])->count(); */

				$bulk_v_students=(clone $as_qb)->whereNotNull(
					'verified_at'
				)->count();

				$bulk_v_agent_not_matched=(clone $bs_qb)->where([
					'bulk_verification_status_id'=>$bulk_v_agent_not_matched_status->id
				])->count();

				$bulk_v_student_not_matched=(clone $bs_qb)->where([
					'bulk_verification_status_id'=>$bulk_v_student_not_matched_status->id
				])->count();

				$bulk_v_intake_not_matched=(clone $bs_qb)->where([
					'bulk_verification_status_id'=>$bulk_v_intake_not_matched_status->id
				])->count();

	      array_push($result, [
					'id'=>$row->id,
					'intake_name'=>$row->name,
					'agent'=>$row->name,
					'student'=>'Not Specified',
					'tuition_fees'=>'Not Specified',
					'commission'=>'Not Specified',
					'start'=>$row->start_date,
					'deadline'=>$row->end_date,
					'intake_status'=>$row->intake_status,
					'bulk_verification_status_id'=> $row->verification_status ? $row->verification_status->id : '',
					'bulk_verification_status_name'=> $row->verification_status ? $row->verification_status->name : '',
					'bulk_verification_status_data'=> $row->verification_status ? $row->verification_status->data : '',
					'bulk_verification_status_code'=> $row->verification_status ? $row->verification_status->code : '',
					// 'related_agents'=> cn($row, 'university.agent_companies', NULL),
					'intake_status'=>$row->intake_status,
					'verification_status'=>$row->verification_status,
					'related_agents'=> $related_agents,
					'related_students'=> $related_students,
					'verified_at'=>act_logs(
						$row, 'act_log_bulk_as_verified'
					)->first(),
					'bulk_students'=>(clone $bs_qb)->count(),
					'bulk_v_students'=>$bulk_v_students,
					'bulk_v_agent_not_matched'=>$bulk_v_agent_not_matched,
					'bulk_v_student_not_matched'=>$bulk_v_student_not_matched,
					'bulk_v_intake_not_matched'=>$bulk_v_intake_not_matched
	      ]);

	    } //End for each

			return laravel_paginate_array(
					$intake_count,
					$per_page,
					$current_page,
					$result
			);

		} else if ($name == "get_territory_list_data") {

			$territories = model('Territory')::with(
				'manager',
				'university',
				'created_by',
				'maps.region',
				'maps.country'
			)->where('uni_id', $auth_uni->id)
			->orderBy('id', 'desc')
			->get();

			// foreach($territories as $territory) {
			// 	$territory->regions_countries = model('RegionsCountry')::with('region')->whereIn('country_id', $territory->maps->pluck('country_id'))->get()->unique('region_id');
			// }

			return res_msg('Territory list data!', 200, [
				'list' => $territories
			]);

		} elseif($name=="gateway_intake_wise_agent_list"){

			$intake=model('UniversityIntake')::where([
				'id'=>$req->intake_id,
				'uni_id'=>$auth_user->institute_id
			])->first();

			if(empty($intake)){
				return res_msg('Send intake id.', 403);
			}

	        /*Pagination insilization code*/
	        $per_page=$default_per_page;
	        $current_page=1;

	        if(request()->query('page')) $current_page=(int) request()->query('page');

	        if($current_page > 1) $skip=$per_page*($current_page-1);
	        else $skip=0;
	        /*End of Pagination insilization code*/

			/* $auth_user_territory = model('Territory')::where([
				'uni_id' => $auth_uni->id,
				'territory_manager_id' => $auth_user->id,
				'active' => 1,
			])->first(); */

			// $uni_agent_company_ids = model('UniAgentCompany')::where('uni_id', $auth_uni->id)->pluck('agent_company_id');

			/* $agent_company_ids = model('AgentCompany')::where([
				'territory_id' => $auth_user_territory->id,
			])->whereIn('territory_id', $uni_agent_company_ids)->pluck('id'); */

	    $qb=model('AgentStudentList')::with(
				'intake', 
				'agent_company', 
				'agent_company.country', 
				'agent_company.assigned_account_manager'
			)->where([
	      'intake_id' => $intake->id
			])
			// ->whereIn('agent_company_id', $agent_company_ids)
			->orderBy('id', 'DESC');
			
			if ($req->agent_code) {
				$agent_company_ids = model('AgentCompany')::where('agent_code', $req->agent_code)->pluck('id');

				$qb->whereIn('agent_company_id', $agent_company_ids);
			}
			
			if ($req->list_id) {
				$qb->where('list_code', $req->list_id);
			}
			
			if ($req->agent_name) {
				$agent_company_ids = model('AgentCompany')::where('name', 'like', '%'.$req->agent_name.'%')->pluck('id');

				$qb->whereIn('agent_company_id', $agent_company_ids);
			}
			
			if ($req->region_id) {
				$countryIds = model('RegionsCountry')::where([
					'region_id' => $req->region_id,
					'uni_id' => $auth_uni->id,
				])->pluck('country_id');

				if ($countryIds) {
					$agentCompanyIds = model('AgentCompany')::whereIn('country_id', $countryIds)->pluck('id');
					if ($agentCompanyIds) {
						$qb->whereIn('agent_company_id', $agentCompanyIds);
					} else {
						$qb->where('id', NULL);
					}
				} else {
					$qb->where('id', NULL);
				}
			}
			
			if ($req->territory_id) {
				$agentCompanyIds = model('AgentCompany')::where('territory_id', $req->territory_id)->pluck('id');
				if ($agentCompanyIds) {
					$qb->whereIn('agent_company_id', $agentCompanyIds);
				} else {
					$qb->where('id', NULL);
				}
			}
			
			if ($req->country_id) {
				$agentCompanyIds = model('AgentCompany')::where('country_id', $req->country_id)->pluck('id');
				if ($agentCompanyIds) {
					$qb->whereIn('agent_company_id', $agentCompanyIds);
				} else {
					$qb->where('id', NULL);
				}
			}
			
			if ($req->account_manager_id) {
				$agentCompanyIds = model('AgentCompany')::where('account_manager_id', $req->account_manager_id)->pluck('id');
				if ($agentCompanyIds) {
					$qb->whereIn('agent_company_id', $agentCompanyIds);
				} else {
					$qb->where('id', NULL);
				}
			}
			
			if ($req->uni_ref_no) {
				$agentStudentListIds = model('AgentStudent')::where('uni_ref_no', $req->uni_ref_no)->pluck('list_id');
				if ($agentStudentListIds) {
					$qb->whereIn('id', $agentStudentListIds);
				} else {
					$qb->where('id', NULL);
				}
			}

			$user_is_super_or_system_admin=\DB::table('user_roles')->join(
				'roles', 'user_roles.role_id', '=', 'roles.id'
			)->where([
				'user_roles.user_id'=>$auth_user->id,
			])->whereIn(
				'roles.role_code', ['super_admin', 'system_admin']
			)->exists();
	
			if(has_permission($auth_user, 'only_territory') && !$user_is_super_or_system_admin){

				$territory_ids=model('Territory')::where([
					'territory_manager_id'=>$auth_user->id
				])->pluck('id');

				$territory_country_ids=model('TerritoryMap')::whereIn(
					'territory_id', $territory_ids
				)->where([
					'uni_id'=>$auth_uni->id
				])->pluck('country_id');

				$territory_related_agent_ids=$auth_uni->agent_companies()->whereIn('agent_companies.country_id', $territory_country_ids)->pluck('agent_companies.id')->toArray();

				$qb->whereIn('agent_company_id', $territory_related_agent_ids);

			}

			$as_submitted_status=get_status('as_submission_submitted');

			$list_ids = (clone $qb)->select('id')->get();
			$issue_related_list_ids = [];

			if ($req->issue_type == 'all') {
				$issue_related_list_ids = $list_ids->pluck('id');
			} else {
				foreach($list_ids as $item_list_id) {
					$sqb=model('AgentStudent')::where([
						'intake_id'=>$intake->id,
						'submission_status_id'=>$as_submitted_status->id,
						'list_id' => $item_list_id->id
					]);
					$studentCount = (clone $sqb)->count();
					$verifiedStudentCount = (clone $sqb)->whereNotNull('verified_at')->count();
					
					if($req->issue_type == 'with_issue' && $studentCount != $verifiedStudentCount) {
						array_push($issue_related_list_ids, $item_list_id->id);
					} else if($req->issue_type == 'no_issue' && $studentCount == $verifiedStudentCount) {
						array_push($issue_related_list_ids, $item_list_id->id);
					}
				}
			}

			$qb->whereIn('id', $issue_related_list_ids);

			if ($req->status == 'io_status') {
				$qb->whereNull('io_status')->whereNull('fo_status')->whereNull('cl_status');
			}
			
			if ($req->status == 'fo_status') {
				$qb->whereNotNull('io_status')->whereNull('fo_status')->whereNull('cl_status');
			}
			
			if ($req->status == 'cl_status') {
				$qb->whereNotNull('io_status')->whereNotNull('fo_status')->whereNull('cl_status');
			}
			
			if ($req->status == 'in_status') {
				$qb->whereNotNull('fo_status')->whereNotNull('cl_status')->whereNotNull('cl_status');
			}
			
			if ($req->status == 'ir_status') {
				$qb->whereNotNull('fo_status')->whereNotNull('cl_status')->whereNotNull('in_status');
			}
			
			if ($req->status == 'ip_status') {
				$qb->whereNotNull('fo_status')->whereNotNull('cl_status')->whereNotNull('in_status')->whereNotNull('ir_status');
			}
			
			if ($req->status == 'pd_status') {
				$qb->whereNotNull('fo_status')->whereNotNull('cl_status')->whereNotNull('in_status')->whereNotNull('ir_status')->whereNotNull('pd_status');
			}

			$total_row=(clone $qb)->count();
			// $total_agent_company_ids = (clone $qb)->pluck('agent_company_id');
			

			$qbd=$qb->skip($skip)->take($per_page)->get();

			$result=[];

			$io_approved_status=get_status('student_io_status_completed');
			$dispute_status=get_status('agent_tagged_status_dispute');
			$fo_approved_status=get_status('student_fo_status_completed');

			$total_projected_comm = 0;

			foreach($qbd as $row){

				$total_task_count = model('Task')::where('as_list_id', $row->id)->count();
				$total_communication_count = model('StudentListRequest')::where('list_id', $row->id)->count();

				$agent_country_code=NULL;

				if(cn($row, 'agent_company.country.iso_3166_2', NULL)){
					$agent_country_code = $row->agent_company->country->iso_3166_2;
				}
				
				$sqb=model('AgentStudent')::where([
					'intake_id'=>$intake->id,
					'agent_company_id'=>$row->agent_company_id,
					'submission_status_id'=>$as_submitted_status->id
				]);
				
				if ($req->issue_type == 'with_issue') {
					$studentCount=(clone $sqb)->count();
					$verifiedStudentCount = (clone $sqb)->whereNotNull('verified_at')->count();
				}

				$students=(clone $sqb)->first();

				$studentCount=(clone $sqb)->count();
				$verifiedStudentCount = (clone $sqb)->whereNotNull('verified_at')->count();

				$io_status_completed = get_status('student_io_status_completed');

				$total_student_count_without_io_status = (clone $sqb)->count();
				$total_student_count_io_status_null = (clone $sqb)->whereNull('io_status')->count();

				if ($total_student_count_without_io_status == $total_student_count_io_status_null) {
					$projected_comm = (clone $sqb)->sum('commission');
				} else {
					$projected_comm = (clone $sqb)->where('io_status', $io_status_completed->id)->sum('commission');
				}
				// $projected_comm = (clone $sqb)->where('io_status', $io_status_completed->id)->sum('commission');
				$total_projected_comm += $projected_comm;

				$bulkVerifiedStudents = model('BulkAgentStudent')::where([
					'agent_company_id' => $row->agent_company_id,
					'intake_id' => $req->intake_id
				])->WhereNotNull('verified_at')->get();
				
				$bulkVerifiedStudentsCount=$bulkVerifiedStudents->count();

				/* if(empty($students)){
					$students=[];
				} */

				$total_io_approved=(clone $sqb)->where([
					'io_status'=>$io_approved_status->id
				])->count();

				$total_dispute=(clone $sqb)->where([
					'agent_tagged_status'=>$dispute_status->id
				])->count();

				$total_fo_approved=(clone $sqb)->where([
					'finance_office_status'=>$fo_approved_status->id
				])->count();

				$total_cl_approved = NULL;
				if ($row->cl_status) {
					$total_cl_approved = (clone $sqb)->where([
						'finance_office_status'=>$fo_approved_status->id
					])->count();
				}

				$stage = '';

				if ($row->io_status == NULL && $row->fo_status == NULL && $row->cl_status == NULL) {
					$stage = 'IO';
				} else if ($row->io_status != NULL && $row->fo_status == NULL && $row->cl_status == NULL) {
					$stage = 'FO';
				} else if ($row->io_status != NULL && $row->fo_status != NULL && $row->cl_status == NULL) {
					$stage = 'CL';
				} else if ($row->io_status != NULL && $row->fo_status != NULL && $row->cl_status != NULL) {
					$stage = 'WI';
				} else if ($row->io_status != NULL && $row->fo_status != NULL && $row->cl_status != NULL && $row->in_status != NULL) {
					$stage = 'IR';
				} else if ($row->cl_status != NULL && $row->in_status != NULL && $row->ir_status != NULL) {
					$stage = 'IP';
				}

				$tmp=$row->toArray();
				$tmp['student_img']=default_avatar();
				$tmp['agent_name']=@$row->agent_company->name;
				$tmp['agent_code']=@$row->agent_company->agent_code;
				$tmp['agent_flag_url'] = flag_url($agent_country_code);
				$tmp['list_info']=$row;
				$tmp['list_id']=$row->id;
				$tmp['list_code']=$row->list_code;
				$tmp['submission_date']= empty($students->created_at)?NULL:$students->created_at;
				$tmp['dispute_icon']=1;
				$tmp['student_total'] = $studentCount;
				$tmp['verified_students'] = $verifiedStudentCount;
				$tmp['bulk_verified_students'] = $bulkVerifiedStudentsCount;
				$tmp['bulk_unverified_students'] = ($studentCount - $bulkVerifiedStudentsCount);
				$tmp['student_total_confirmed']=1;
				$tmp['student_total_partially_paid']=1;
				$tmp['student_total_dispute']=1;
				$tmp['student_fees']=number_format(1000000);
				$tmp['student_commission']=number_format(10000);
				$tmp['accepted_by_name']= 'Not Specified';
				$tmp['accepted_user_image']=default_avatar();
				$tmp['accepted_date'] = empty($students->created_at)?NULL:$students->created_at;
				$tmp['list_submitted_at'] = $row->submitted_at;
				$tmp['io_status'] = $row->io_status;
				$tmp['fo_status'] = $row->fo_status;
				$tmp['cl_status'] = $row->cl_status;
				$tmp['in_status'] = $row->in_status;
				$tmp['ir_status'] = $row->ir_status;
				$tmp['pd_status'] = $row->pd_status;
				$tmp['total_io_approved'] = (int) $total_io_approved;
				$tmp['total_dispute'] = (int) $total_dispute;
				$tmp['total_fo_approved'] = (int) $total_fo_approved;
				$tmp['total_cl_approved'] = (int) $total_cl_approved;
				$tmp['total_task_count'] = (int) $total_task_count;
				$tmp['total_communication_count'] = (int) $total_communication_count;
				$tmp['projected_comm'] = (int) $projected_comm;
				$tmp['stage'] = $stage;
				array_push($result, $tmp);

			}
			

			$list = laravel_paginate_array(
					$total_row,
					$per_page,
					$current_page,
					$result
			);

			return res_msg('Total Commission', 200, [
				'list' => $list,
				'total_projected_comm' => $total_projected_comm,
			]);

		}elseif($name == "get_agency_list"){

			/*Pagination insilization code*/
			$per_page=$default_per_page;
			$current_page=1;

			if(request()->query('page')) $current_page=(int) request()->query('page');

			if($current_page > 1) $skip=$per_page*($current_page-1);
			else $skip=0;
			/*End of Pagination insilization code*/

			$qb=$auth_uni->agent_companies()->with(
				'country',
				'supervisor.user',
				'uni_status',
				'account_manager.user',
				'region',
				'assigned_account_manager',
				'territory',
				'recruitment_markets.country',
				'recruitment_markets.territory'
			)->orderBy('name', 'ASC');

			if($req->region_id){

				$region_country_ids=model('RegionsCountry')::where([
					'region_id'=>$req->region_id
				])->pluck('country_id');

				$qb->whereIn('country_id', $region_country_ids);

			}

			if($req->territory_id){
				$qb->where('territory_id', $req->territory_id);
			}

			if($req->country_id){
				$qb->where('country_id', $req->country_id);
			}

			if($req->account_manager_id){
				$qb->where('account_manager_id', $req->account_manager_id);
			}

			if($req->uni_status_id){
				$qb->where('uni_status_id', $req->uni_status_id);
			}

			if($req->agent_code){
				$qb->where('agent_code', $req->agent_code);
			}

			if($req->name){
				$qb->where('name', 'like', '%'.$req->name.'%');
			}

			if($req->contact_person){
				$qb->where('contact_person', 'like', '%'.$req->contact_person.'%');
			}

			if($req->contact_email){
				$qb->where('contact_email', $req->contact_email);
			}

			if ($req->signed_up_id == 1){
				$qb->whereNotNull('signed_up_at');
			}

			if ($req->signed_up_id == 2){
				$qb->whereNull('signed_up_at');
			}

			if ($req->status == 'new'){
				$agent_status_pending = get_status('uni_agent_status_pending');
				$qb->where('uni_status_id', $agent_status_pending->id);
			}

			if ($req->status == 'active'){
				$status_active = get_status('uni_agent_status_approved');
				$qb->where('uni_status_id', $status_active->id);
			}

			if ($req->status == 'inactive'){
				$status_inactive = get_status('uni_agent_status_inactive');
				$status_suspended = get_status('uni_agent_status_suspended');
				$qb->whereIn('uni_status_id', [$status_inactive->id, $status_suspended->id]);
			}

			if(has_permission($auth_user, 'only_territory')){

				$territory_ids=model('Territory')::where([
					'territory_manager_id'=>$auth_user->id
				])->pluck('id');

				$territory_country_ids=model('TerritoryMap')::whereIn(
					'territory_id', $territory_ids
				)->where([
					'uni_id'=>$auth_uni->id
				])->pluck('country_id');

				$qb->whereIn('country_id', $territory_country_ids);

			}

			$total_row=(clone $qb)->count();
			$qbd=$qb->skip($skip)->take($per_page)->get();

			$result=[];

			foreach ($qbd as $row) {
				$row->count_invitation = $row->email_invitaions()->where('university_id', $auth_uni->id)->count();
				$row->last_invitation = $row->email_invitaions()->where('university_id', $auth_uni->id)->latest()->first();
				$country_code=NULL;
				$row->recruitment_market_country_ids = model('RecruitmentMarket')::where('agent_company_id', $row->id)->pluck('country_id');
				$row->recruitment_market_territory_ids = model('RecruitmentMarket')::where('agent_company_id', $row->id)->distinct()->pluck('territory_id');
				$row->count_agent_remarks = model('AgentRemark')::where('agent_company_id', $row->id)->count();

				if(cn($row, 'country.iso_3166_2', NULL)){
					$country_code=$row->country->iso_3166_2;
				}

				$row->flag_url=flag_url($country_code);
				$row->signed_up=$row->email_invitaions()->where('status', 'signed_up')->exists();

			}

			return laravel_paginate_array(
				$total_row,
				$per_page,
				$current_page,
				$qbd->toArray()
			);

		}elseif($name=="get_agency_list_count") {

			$status_inactive = get_status('uni_agent_status_inactive');
			$status_suspended = get_status('uni_agent_status_suspended');
			$status_active = get_status('uni_agent_status_approved');

			$qb=$auth_uni->agent_companies();

			if($req->region_id){

				$region_country_ids=model('RegionsCountry')::where([
					'region_id'=>$req->region_id
				])->pluck('country_id');
				
				$qb->whereIn('country_id', $region_country_ids);
				
			}
				
			if($req->territory_id){
				$qb->where('territory_id', $req->territory_id);
			}
			
			if($req->country_id){
				$qb->where('country_id', $req->country_id);
			}
			
			if($req->account_manager_id){
				$qb->where('account_manager_id', $req->account_manager_id);
			}
			
			if($req->uni_status_id){
				$qb->where('uni_status_id', $req->uni_status_id);
			}
			
			if($req->agent_code){
				$qb->where('agent_code', $req->agent_code);
			}
			
			if($req->name){
				$qb->where('name', 'like', '%'.$req->name.'%');
			}
			
			if($req->contact_person){
				$qb->where('contact_person', 'like', '%'.$req->contact_person.'%');
			}
			
			if($req->contact_email){
				$qb->where('contact_email', $req->contact_email);
			}
			
			if ($req->signed_up_id == 1){
				$qb->whereNotNull('signed_up_at');
			}
			
			if ($req->signed_up_id == 2){
				$qb->whereNull('signed_up_at');
			}
			
			if ($req->status == 'new'){
				$agent_status_pending = get_status('uni_agent_status_pending');
				$qb->where('uni_status_id', $agent_status_pending->id);
			}
			
			if ($req->status == 'active'){
				$status_active = get_status('uni_agent_status_approved');
				$qb->where('uni_status_id', $status_active->id);
			}
			
			if ($req->status == 'inactive'){
				$status_inactive = get_status('uni_agent_status_inactive');
				$status_suspended = get_status('uni_agent_status_suspended');
				$qb->whereIn('uni_status_id', [$status_inactive->id, $status_suspended->id]);
			}

			if(has_permission($auth_user, 'only_territory')){

				$territory_ids=model('Territory')::where([
					'territory_manager_id'=>$auth_user->id
				])->pluck('id');

				$territory_country_ids=model('TerritoryMap')::whereIn(
					'territory_id', $territory_ids
				)->where([
					'uni_id'=>$auth_uni->id
				])->pluck('country_id');

				$qb->whereIn('country_id', $territory_country_ids);

			}
			
	    	$total_row = (clone $qb)->count();

			$signed_up_count = (clone $qb)
										->whereNotNull('signed_up_at')
										->where('uni_status_id', $status_active->id)
										->count();

			$inactive_count = (clone $qb)->whereIn(
				'uni_status_id', [$status_inactive->id, $status_suspended->id]
			)->count();

			$agent_status_pending=get_status('uni_agent_status_pending');

			$newly_signed_up_count = (clone $qb)->where([
				'uni_status_id'=>$agent_status_pending->id
			])->count();

	    	return res_msg('Agency list count', 200, [
				'list_count' => $total_row,
				'signed_up_count' => $signed_up_count,
				'inactive_count' => $inactive_count,
				'newly_signed_up_count' => $newly_signed_up_count,
			]);

		} else if($name=="get_uni_intake_info"){

			$intake=model('UniversityIntake')::where([
				'uni_id'=>$auth_uni->id,
				'id'=>$req->intake_id
			])->first();

			$as_submitted_status=get_status('as_submission_submitted');

			if(has_permission($auth_user, 'only_territory')){

				$territory_ids=model('Territory')::where([
					'territory_manager_id'=>$auth_user->id
				])->pluck('id');

				$territory_country_ids=model('TerritoryMap')::whereIn(
					'territory_id', $territory_ids
				)->where([
					'uni_id'=>$auth_uni->id
				])->pluck('country_id');

				$territory_related_agent_ids=$auth_uni->agent_companies()->whereIn('agent_companies.country_id', $territory_country_ids)->pluck('agent_companies.id')->toArray();

				$total_agents = model('AgentStudentList')::where([
					'intake_id' => $intake->id
				])->whereIn(
					'agent_company_id', $territory_related_agent_ids
				)->count();

				$total_students=$intake->students()->where(
					'submission_status_id', $as_submitted_status->id
				)->whereIn(
					'agent_company_id', $territory_related_agent_ids
				)->count();

			}else{

				$total_agents = model('AgentStudentList')::where([
					'intake_id' => $intake->id
				])->count();

				$total_students=$intake->students()->where(
					'submission_status_id', $as_submitted_status->id
				)->count();

			}	


			return res_msg('Universities intake infromation', 200, [
				'intake'=>$intake,
				'total_agents'=>$total_agents,
				'total_students'=>$total_students
			]);

		} else if ($name == "get_auth_university_users_count") {
			$users_count = model('User')::where([
				'user_type' => 'university',
				'institute_id' => $auth_uni->id,
			])->count();

			return res_msg('Auth University Users count', 200, [
				'users_count'=>$users_count,
			]);
		}elseif($name=="get_stu_reqs"){

			$stu_reqs=model('StudentRequirement')::with(
				'uni', 'as_list', 'agent_student', 'media', 'added_by'
			)->where('uni_id', $auth_uni->id);

			if($req->as_list_id){
				$stu_reqs->where('as_list_id', $req->as_list_id);
			}

			if($req->student_id){
				$stu_reqs->where('student_id', $req->student_id);
			}

			$stu_reqs=$stu_reqs->latest()->get();

			foreach($stu_reqs as $stu_req){
				$stu_req->change_status=FALSE;
				$stu_req->show_info=FALSE;
			}

			$agentStudent = model('AgentStudent')::with('agent_company')->find($req->student_id);

			return res_msg('Student\'s requirement list.', 200, [
				'stu_reqs'=>$stu_reqs,
				'agent_student_item' => $agentStudent,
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

		} else if ($name == "get_dispute_intake_list") {

			$as_submitted_status = get_status('as_submission_submitted');

			$as_duplicate_entries = model('AsDuplicateEntry')::where('uni_id', $auth_uni->id)->get();
			

			$source_as_ids = $as_duplicate_entries->pluck('source_as_id')->unique();
			$source_as_ids = $source_as_ids->merge($as_duplicate_entries->pluck('duplicate_as_id')->unique());
			$query = model('UniversityIntake')::whereIn('id', $as_duplicate_entries->pluck('intake_id'))
					->orderBy('intake_month', 'DESC');

			if ($req->intake_id) {
				$query->where('id', $req->intake_id);
			}

			if ($req->status) {
				$status = get_status($req->status);
				$query->where('status', $status->id);
			}

			$dispute_intakes = $query->paginate($default_per_page);

			foreach($dispute_intakes as $row){

					$row->related_students = model('AgentStudent')::where([
						'intake_id' => $row->id,
						'submission_status_id'=>$as_submitted_status->id
					])->whereIn('id', $source_as_ids)->count();

					// $row->related_agents = $as_duplicate_entries->where('intake_id', $row->id)->pluck('agent_company_id')->unique()->count();
					$agent_company_ids = model('AgentStudent')::where([
						'intake_id' => $row->id,
						'submission_status_id'=>$as_submitted_status->id
					])->whereIn('id', $source_as_ids)->pluck('agent_company_id');
					
					$row->related_agents = model('AgentCompany')::whereIn('id', $agent_company_ids)->count();

					
					$row->case_solved = model('AsDuplicateEntry')::where([
						'uni_id' => $auth_uni->id,
						'intake_id' => $row->id
					])->whereNotNull('resolved_as_id')->count();

					$row->case_unsolved = model('AsDuplicateEntry')::where([
						'uni_id' => $auth_uni->id,
						'intake_id' => $row->id
					])->whereNull('resolved_as_id')->count();
					
					$row->total_case = model('AsDuplicateEntry')::where([
						'uni_id' => $auth_uni->id,
						'intake_id' => $row->id
					])->count();
					
			}
			// $studentData = $studentList->paginate($default_per_page);


			return res_msg('Agent student data list', 200, [
				'dispute_intakes' => $dispute_intakes
			]);

		} else if ($name == "get_disputed_agent_student_list_by_intake") {

			$as_status_submitted = get_status('as_submission_submitted');

			$as_duplicate_entries = model('AsDuplicateEntry')::where('uni_id', $auth_uni->id)
								->select('uni_ref_no', 'resolved_as_id', 'dispute_resolved_at',)
								->groupBy('uni_ref_no', 'resolved_as_id', 'dispute_resolved_at')
								->where('intake_id', $req->intake_id)
								->get();

			// $source_as_ids = $as_duplicate_entries->pluck('source_as_id')->unique();
			// $source_as_ids = $source_as_ids->merge($as_duplicate_entries->pluck('duplicate_as_id')->unique());

			$studentList = [];

			$agent_company = model('AgentCompany')::where('agent_code', $req->agent_code)->first();

			$query = model('AgentStudent')::with(
				'country',
				'course_level_data', 
				'submission_status',
				'finance_office_status_data',
				'intake',
				'agent_accept_remarks',
				'agent_company',
				'agent_company.country',
				'list_info',
				'agent_remarks',
				'student_remarks',
				'dispute_remarks',
				'programme',
				'related_io_status',
				)->where([
					'submission_status_id' => $as_status_submitted->id,
				])
				->orderBy('uni_ref_no', 'desc');
			
			if ($req->country_id) {
				$query->where('country_id', $req->country_id);
			}
			
			if ($agent_company) {
				$query->where('agent_company_id', $agent_company->id);
			}

			if ($req->agent_code) {
				$agentCompany = model('AgentCompany')::where('agent_code', $req->agent_code)->first();
				if ($agentCompany) {
					$query->where('agent_company_id', $agentCompany->id);
				} else {
					$query->where('agent_company_id', 0);
				}
			}

			if ($req->intake_id) {
				$query->where('intake_id', $req->intake_id);
			}

			if ($req->list_id) {
				$query->where('list_id', $req->list_id);
			}

			if ($req->course_level_id) {
				$query->where('course_level_id', $req->course_level_id);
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

			foreach($as_duplicate_entries as $uni_ref) {
				$data = model('AsDuplicateEntry')::where(
					'uni_ref_no', $uni_ref->uni_ref_no
				)->get();
				$studentIds = $data->pluck('source_as_id');
				$studentIds = $studentIds->merge($data->pluck('duplicate_as_id'))->unique();
				
				$agentStudents = (clone $query)->whereIn('id', $studentIds)->get();

				$duplicateData = model('AsDuplicateEntry')::with('resolved_by')->where(
					'uni_ref_no', $uni_ref->uni_ref_no
				)->first();

				foreach ($agentStudents as $student_item) {

					$country_code=NULL;
					$agent_country_code=NULL;
	
					if(cn($student_item, 'country.iso_3166_2', NULL)){
						$country_code = $student_item->country->iso_3166_2;
					}
					
					if(cn($student_item, 'agent_company.country.iso_3166_2', NULL)){
						$agent_country_code = $student_item->agent_company->country->iso_3166_2;
					}
	
					$student_item['flag_url']=flag_url($country_code);
					$student_item['agent_flag_url']=flag_url($agent_country_code);
	
					$agentStudentList = model('AgentStudentList')::find($student_item->list_id);
	
					$student_item['cl_status'] = $agentStudentList->cl_status;

					$student_item['as_requirements']=model('StudentRequirement')::where([
						'student_id'=>$student_item->id
					])->count();

					$student_item['communication_count']=model('StudentListRequest')::where([
						'student_id'=>$student_item->id,
						'list_id'=>$student_item->list_id,
					])->count();

				}


				array_push($studentList, [
					'uni_ref_no' => $uni_ref->uni_ref_no,
					'resolved_as_id' => $uni_ref->resolved_as_id,
					'resolved_by' => $duplicateData->resolved_by,
					'dispute_resolved_at' => $uni_ref->dispute_resolved_at,
					'agent_students' => $agentStudents,
				]);
			}

			// $studentData = $studentList->paginate($default_per_page);


			return res_msg('Agent student data list', 200, [
				'studentList' => $studentList
			]);

		} else if ($name == "get_disputed_resolved_student_list_by_intake") {

			$as_status_submitted = get_status('as_submission_submitted');

			$as_duplicate_entries = model('AsDuplicateEntry')::with('resolved_by')->where([
				'uni_id' => $auth_uni->id,
				'intake_id' => $req->intake_id
			])->whereNotNull('resolved_as_id')->get();

			$resolved_as_ids = $as_duplicate_entries->pluck('resolved_as_id');

			// $source_as_ids = $as_duplicate_entries->pluck('source_as_id')->unique();
			// $source_as_ids = $source_as_ids->merge($as_duplicate_entries->pluck('duplicate_as_id')->unique());

			$studentList = [];

			$agent_company = model('AgentCompany')::where('agent_code', $req->agent_code)->first();

			$query = model('AgentStudent')::with(
				'country',
				'course_level_data', 
				'submission_status',
				'finance_office_status_data',
				'intake',
				'agent_accept_remarks',
				'agent_company',
				'agent_company.country',
				'list_info',
				'agent_remarks',
				'student_remarks',
				'dispute_remarks',
				'programme',
				'related_io_status',
				)->where([
					'submission_status_id' => $as_status_submitted->id,
				])->whereIn('id', $resolved_as_ids)
				->orderBy('uni_ref_no', 'desc');
			
			if ($req->country_id) {
				$query->where('country_id', $req->country_id);
			}
			
			if ($agent_company) {
				$query->where('agent_company_id', $agent_company->id);
			}

			if ($req->agent_code) {
				$agentCompany = model('AgentCompany')::where('agent_code', $req->agent_code)->first();
				if ($agentCompany) {
					$query->where('agent_company_id', $agentCompany->id);
				} else {
					$query->where('agent_company_id', 0);
				}
			}

			if ($req->intake_id) {
				$query->where('intake_id', $req->intake_id);
			}

			if ($req->list_id) {
				$query->where('list_id', $req->list_id);
			}

			if ($req->course_level_id) {
				$query->where('course_level_id', $req->course_level_id);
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

			foreach($as_duplicate_entries as $as_duplicate_entry) {
				$data = model('AsDuplicateEntry')::where([
					'resolved_as_id' => $as_duplicate_entry->resolved_as_id,
				])->whereNotNull('resolved_as_id')
				->get();
				$studentIds = $data->pluck('source_as_id');
				$studentIds = $studentIds->merge($data->pluck('duplicate_as_id'))->unique();
				
				$agentStudents = (clone $query)->whereIn('id', $studentIds)->get();
				

				foreach ($agentStudents as $student_item) {

					$country_code=NULL;
					$agent_country_code=NULL;
	
					if(cn($student_item, 'country.iso_3166_2', NULL)){
						$country_code = $student_item->country->iso_3166_2;
					}
					
					if(cn($student_item, 'agent_company.country.iso_3166_2', NULL)){
						$agent_country_code = $student_item->agent_company->country->iso_3166_2;
					}
	
					$student_item['flag_url']=flag_url($country_code);
					$student_item['agent_flag_url']=flag_url($agent_country_code);
	
					$agentStudentList = model('AgentStudentList')::find($student_item->list_id);
	
					$student_item['cl_status'] = $agentStudentList->cl_status;

					$student_item['as_requirements']=model('StudentRequirement')::where([
						'student_id'=>$student_item->id
					])->count();

					$student_item['communication_count']=model('StudentListRequest')::where([
						'student_id'=>$student_item->id,
						'list_id'=>$student_item->list_id,
					])->count();

				}


				array_push($studentList, [
					'uni_ref_no' => $as_duplicate_entry->uni_ref_no,
					'resolved_as_id' => $as_duplicate_entry->resolved_as_id,
					'resolved_by' => $as_duplicate_entry->resolved_by,
					'dispute_resolved_at' => $as_duplicate_entry->dispute_resolved_at,
					'agent_students' => $agentStudents,
				]);
			}

			// $studentData = $studentList->paginate($default_per_page);


			return res_msg('Agent student data list', 200, [
				'studentList' => $studentList
			]);

		} else if ($name == "get_disputed_rejected_student_list_by_intake") {

			$as_status_submitted = get_status('as_submission_submitted');

			$as_duplicate_entries = model('AsDuplicateEntry')::with('resolved_by')->where([
				'uni_id' => $auth_uni->id,
				'intake_id' => $req->intake_id
			])->whereNotNull('resolved_as_id')->get();

			$resolved_as_ids = $as_duplicate_entries->pluck('resolved_as_id');

			// $source_as_ids = $as_duplicate_entries->pluck('source_as_id')->unique();
			// $source_as_ids = $source_as_ids->merge($as_duplicate_entries->pluck('duplicate_as_id')->unique());

			$studentList = [];

			$agent_company = model('AgentCompany')::where('agent_code', $req->agent_code)->first();

			$query = model('AgentStudent')::with(
				'country',
				'course_level_data', 
				'submission_status',
				'finance_office_status_data',
				'intake',
				'agent_accept_remarks',
				'agent_company',
				'agent_company.country',
				'list_info',
				'agent_remarks',
				'student_remarks',
				'dispute_remarks',
				'programme',
				'related_io_status',
				)->where([
					'submission_status_id' => $as_status_submitted->id,
				])
				->orderBy('uni_ref_no', 'desc');
			
			if ($req->country_id) {
				$query->where('country_id', $req->country_id);
			}
			
			if ($agent_company) {
				$query->where('agent_company_id', $agent_company->id);
			}

			if ($req->agent_code) {
				$agentCompany = model('AgentCompany')::where('agent_code', $req->agent_code)->first();
				if ($agentCompany) {
					$query->where('agent_company_id', $agentCompany->id);
				} else {
					$query->where('agent_company_id', 0);
				}
			}

			if ($req->intake_id) {
				$query->where('intake_id', $req->intake_id);
			}

			if ($req->list_id) {
				$query->where('list_id', $req->list_id);
			}

			if ($req->course_level_id) {
				$query->where('course_level_id', $req->course_level_id);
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

			foreach($as_duplicate_entries as $as_duplicate_entry) {
				$duplicate_as_id = model('AsDuplicateEntry')::where('source_as_id', $as_duplicate_entry->resolved_as_id)
				->whereNotNull('resolved_as_id')
				->pluck('duplicate_as_id');
				// info($duplicate_as_id);
				$source_as_id = model('AsDuplicateEntry')::where('duplicate_as_id', $as_duplicate_entry->resolved_as_id)
				->whereNotNull('resolved_as_id')
				->pluck('source_as_id');

				$studentIds = $duplicate_as_id->merge($source_as_id);
				
				$agentStudents = (clone $query)->whereIn('id', $studentIds)->get();
				

				foreach ($agentStudents as $student_item) {

					$country_code=NULL;
					$agent_country_code=NULL;
	
					if(cn($student_item, 'country.iso_3166_2', NULL)){
						$country_code = $student_item->country->iso_3166_2;
					}
					
					if(cn($student_item, 'agent_company.country.iso_3166_2', NULL)){
						$agent_country_code = $student_item->agent_company->country->iso_3166_2;
					}
	
					$student_item['flag_url']=flag_url($country_code);
					$student_item['agent_flag_url']=flag_url($agent_country_code);
	
					$agentStudentList = model('AgentStudentList')::find($student_item->list_id);
	
					$student_item['cl_status'] = $agentStudentList->cl_status;

					$student_item['as_requirements']=model('StudentRequirement')::where([
						'student_id'=>$student_item->id
					])->count();

					$student_item['communication_count']=model('StudentListRequest')::where([
						'student_id'=>$student_item->id,
						'list_id'=>$student_item->list_id,
					])->count();

				}


				array_push($studentList, [
					'uni_ref_no' => $as_duplicate_entry->uni_ref_no,
					'resolved_as_id' => $as_duplicate_entry->resolved_as_id,
					'resolved_by' => $as_duplicate_entry->resolved_by,
					'dispute_resolved_at' => $as_duplicate_entry->dispute_resolved_at,
					'agent_students' => $agentStudents,
				]);
			}

			// $studentData = $studentList->paginate($default_per_page);


			return res_msg('Agent student data list', 200, [
				'studentList' => $studentList
			]);

		} else if ($name == "get_agent_country_territory_wise_report_list") {

			$cl_status_confirmed =get_status('cl_status_confirmed');
			$fo_status_completed =get_status('student_fo_status_completed');

			$query = DB::table('agent_student_lists') 
						->join('uni_intakes', 'agent_student_lists.intake_id', '=', 'uni_intakes.id')
						->join('agent_companies', 'agent_student_lists.agent_company_id', '=', 'agent_companies.id')
						->join('countries', 'agent_companies.country_id', '=', 'countries.id')
						->join('territories', 'agent_companies.territory_id', '=', 'territories.id')
						->join('users', 'agent_companies.account_manager_id', '=', 'users.id')
						->join('uni_agent_company', 'agent_student_lists.agent_company_id', '=', 'uni_agent_company.agent_company_id')
						->where('uni_agent_company.uni_id', $auth_uni->id)
						// ->where('agent_student_lists.cl_status', $cl_status_confirmed->id)
						->select(
							'uni_intakes.name as intake_name', 'uni_intakes.id as intake_id',
							'agent_student_lists.id as list_id',
							'agent_student_lists.agent_company_id',
							'agent_companies.name as agent_name', 'agent_companies.agent_code',
							'users.name as account_manager_name',
							'countries.name as country_name', 'countries.iso_3166_2 as country_code',
							'territories.name as territory_name',
						);
			

			if ($req->intake_id) {
				$query = $query->where('uni_intakes.id', $req->intake_id);
			}

			if ($req->intake_year) {
				$query = $query->whereYear('uni_intakes.intake_month', $req->intake_year);
			}

			if ($req->agent_code) {
				$query = $query->where('agent_companies.agent_code', $req->agent_code);
			}

			if ($req->agent_name) {
				$query = $query->where('agent_companies.name', 'like', "{$req->agent_name}%");
			}
			
			if ($req->country_id) {
				$query = $query->where('countries.id', $req->country_id);
			}
			
			if ($req->territory_id) {
				$query = $query->where('territories.id', $req->territory_id);
			}
			
			if ($req->account_manager_id) {
				$query = $query->where('users.id', $req->account_manager_id);
			}
			
			// if ($req->start_date) {
			// 	$date_range = explode('to', $req->start_date);

			// 	$intake = model('UniversityIntake')::whereBetween(
			// 		'start_date', [now()->parse(trim($date_range[0]))->toDateString(), now()->parse(trim($date_range[1]))->toDateString()]
			// 	)->first();

			// 	if ($intake) {
			// 		$query->where('intake_id', $intake->id);
			// 	} else {
			// 		$query->whereBetween('intake_month', [now()->parse(trim($date_range[0]))->toDateString(), now()->parse(trim($date_range[1]))->toDateString()]);
			// 	}
			// }

			// info($query);

        	$report_list = $query->orderBy('uni_intakes.intake_month', 'DESC')
							->orderBy('agent_companies.name', 'ASC')
							->get();
							
							// $report_list = $query->groupBy('territory_name');
							// info($report_list);

			foreach($report_list as $item) {

				$item->student_count = model('AgentStudent')::where([
						'finance_office_status' => $fo_status_completed->id,
						'list_id' => $item->list_id,
					])->count();

				$item->total_commission = model('AgentStudent')::where([
						'finance_office_status' => $fo_status_completed->id,
						'list_id' => $item->list_id,
					])->sum('commission');

				$item->flag_url = flag_url($item->country_code);
			}


			return res_msg('Agent Wise Report data list', 200, [
				'report_list' => $report_list,
			]);

		} else if ($name == "get_report_list_by_territory_country_agent_wise") {

			$cl_status_confirmed =get_status('cl_status_confirmed');
			$fo_status_completed =get_status('student_fo_status_completed');

			$query = DB::table('agent_student_lists') 
						->join('uni_intakes', 'agent_student_lists.intake_id', '=', 'uni_intakes.id')
						->join('agent_companies', 'agent_student_lists.agent_company_id', '=', 'agent_companies.id')
						->join('territories', 'agent_companies.territory_id', '=', 'territories.id')
						->join('countries', 'agent_companies.country_id', '=', 'countries.id')
						->join('uni_agent_company', 'agent_student_lists.agent_company_id', '=', 'uni_agent_company.agent_company_id')
						->join('agent_students', 'agent_student_lists.id', '=', 'agent_students.list_id')
						->where('uni_agent_company.uni_id', $auth_uni->id)
						->where('agent_student_lists.cl_status', $cl_status_confirmed->id)
						->where('agent_students.finance_office_status', $fo_status_completed->id);


			if ($req->tab == 'territory_wise') {
				$query = $query->selectRaw(
					"territories.name as territory_name, count(agent_students.id) as student_count, sum(agent_students.commission) as total_commission"
				)->groupBy('territories.id');
			}

			if ($req->tab == 'country_wise') {
				$query = $query->selectRaw(
					"countries.name as country_name, countries.iso_3166_2 as country_code, count(agent_students.id) as student_count, sum(agent_students.commission) as total_commission"
				)->groupBy('countries.id');
			}

			if ($req->tab == 'agent_wise') {
				$query = $query->selectRaw(
					"agent_companies.name as agent_name, agent_companies.agent_code, count(agent_students.id) as student_count, sum(agent_students.commission) as total_commission"
				)->groupBy('agent_companies.id');
			}

			if ($req->intake_id) {
				$query = $query->where('uni_intakes.id', $req->intake_id);
			}

			if ($req->intake_year) {
				$query = $query->whereYear('uni_intakes.intake_month', $req->intake_year);
			}

			if ($req->agent_code) {
				$query = $query->where('agent_companies.agent_code', $req->agent_code);
			}

			if ($req->agent_name) {
				$query = $query->where('agent_companies.name', 'like', "{$req->agent_name}%");
			}
			
			if ($req->country_id) {
				$query = $query->where('countries.id', $req->country_id);
			}
			
			if ($req->territory_id) {
				$query = $query->where('territories.id', $req->territory_id);
			}
			
			if ($req->account_manager_id) {
				$query = $query->where('users.id', $req->account_manager_id);
			}

        	$report_list = $query->get();

			if ($req->tab == 'country_wise') {
				foreach($report_list as $item) {
					$item->flag_url = flag_url($item->country_code);
				}
			}


			$grand_total = new \stdClass;
			$grand_total->student_count = 0;
			$grand_total->commission = 0;
			
			foreach($report_list as $item) {
				$grand_total->student_count += $item->student_count;
				$grand_total->commission += $item->total_commission;
			}

			return res_msg('Agent Wise Report data list', 200, [
				'report_list' => $report_list,
				'grand_total' => $grand_total,
			]);

		}  else if($name=="get_intake_list"){
			$intake_status_published = get_status('intake_status_published');
			$intake_status_draft = get_status('intake_status_draft');

			$list=model('UniversityIntake')::where([
				'uni_id'=>$auth_uni->id,
				// 'status' => $intake_status_published->id
			])->where('status', '!=', $intake_status_draft->id)->orderBy(
				'intake_month', 'DESC'
			)->get();

			$cl_status_confirmed =get_status('cl_status_confirmed');
			$fo_status_completed =get_status('student_fo_status_completed');

						// ->where('agent_students.finance_office_status', $fo_status_completed->id);
			foreach($list as $intake) {
				$confirmed_list_exist = $intake->related_agent_list()->where([
					'cl_status' => $cl_status_confirmed->id
				])->exists();

				$confirmed_student_exist = $intake->students()->where([
					'finance_office_status' => $fo_status_completed->id
				])->exists();
				if ($confirmed_list_exist && $confirmed_student_exist) {
					$intake->confirmed_student_exist = TRUE;
				} else {
					$intake->confirmed_student_exist = FALSE;
				}
			}

			return res_msg('University intake data list', 200, [
				'list' => $list
			]);

		} else if($name=="get_faculty_list"){

			$query=model('UniFaculty')::where([
				'uni_id'=>$auth_uni->id,
			]);

			if($req->name) {
				$query->where('name', 'like', "%$req->name%");
			}

			if($req->active) {
				$active = $req->active == 1 ? 1 : 0;
				$query->where('active', $active);
			}

			$list = $query->orderBy('id', 'DESC')->get();

			return res_msg('Faculty data list', 200, [
				'list' => $list
			]);

		} else if($name=="get_uni_active_faculty_list"){

			$list=model('UniFaculty')::where([
				'uni_id'=>$auth_uni->id,
			])->orderBy('id', 'DESC')
			->get();

			return res_msg('Faculty data list', 200, [
				'list' => $list
			]);

		}elseif($name=="uni_courses_init_data"){

			$faculties=model('UniFaculty')::where([
				'uni_id' => $auth_uni->id,
				'active' => 1,
			])->select(
				'id', 'name AS label'
			)->orderBy('name', 'ASC')->get();

			$course_types=model('Status')::where([
				'active'=>1
			])->whereHas('group', function($q){
				$q->where('code', 'uni_course_statuses');
			})->select(
				'id', 'name AS label', 'serial'
			)->orderBy('serial')->get();

			return res_msg('Faculty data list', 200, [
				'faculties' => $faculties,
				'course_types'=>$course_types
			]);

		} else if($name=="get_course_list"){

			// $query = model('UniCourse')::with('faculty')->where([
			// 	'uni_id'=>$auth_uni->id,
			// ])->orderBy('name', 'ASC');

			$query = DB::table('uni_courses')->leftJoin(
				'statuses', 'uni_courses.course_type_id', '=', 'statuses.id'
			)->join(
				'uni_faculties', 'uni_courses.faculty_id', '=', 'uni_faculties.id'
			)->where(
				'uni_courses.uni_id', $auth_uni->id
			)->select(
				'uni_courses.*', 'uni_faculties.name as faculty_name',
				'statuses.id AS course_type_id', 'statuses.name AS course_type_name'
			);

			if($req->name) {
				$query->where('uni_courses.name', 'like', "%{$req->name}%");
			}

			if($req->short_name) {
				$query->where('uni_courses.short_name', 'like', "%{$req->short_name}%");
			}

			if($req->faculty_id) {
				$query->where('uni_courses.faculty_id', $req->faculty_id);
			}

			// $query->orderBy('uni_faculties.name', 'ASC')->orderBy('uni_courses.name', 'ASC')->get();
			$query->orderBy('uni_faculties.name', 'ASC')->orderBy('uni_courses.name', 'ASC');
			$total_row_count = (clone $query)->count();
			$list = $query->paginate($default_per_page);

			return res_msg('Course data list', 200, [
				'list' => $list,
				'total_row_count' => $total_row_count,
			]);

		} else if($name=="get_dropdown_course_list"){

			$list = model('UniCourse')::where([
				'uni_id'=>$auth_uni->id,
			])->orderBy('name', 'ASC')->get();

			return res_msg('Course data list', 200, [
				'list' => $list,
			]);

		} else if($name=="get_course_tuition_fees_list"){

			$list=model('UniCourseTuitionFee')::with('course.faculty')->where([
				'uni_id'=>$auth_uni->id,
			])->orderBy('id', 'DESC')
			->get();

			$query = DB::table('uni_course_tuition_fees') 
						->join('uni_courses', 'uni_course_tuition_fees.course_id', '=', 'uni_courses.id')
						->join('uni_faculties', 'uni_courses.faculty_id', '=', 'uni_faculties.id')
						->where('uni_courses.uni_id', $auth_uni->id)
						->select(
							'uni_course_tuition_fees.*',
							'uni_courses.name as course_name', 'uni_courses.short_name as course_short_name',
							'uni_faculties.name as faculty_name', 'uni_faculties.id as faculty_id'
						);

			if($req->faculty_id) {
				$query->where('uni_courses.faculty_id', $req->faculty_id);
			}

			if($req->course_id) {
				$query->where('uni_courses.id', $req->course_id);
			}

			if($req->tuition_fees) {
				$query->where('uni_course_tuition_fees.tuition_fees', $req->tuition_fees);
			}

			$query->orderBy('uni_faculties.name', 'ASC')->orderBy('uni_courses.name', 'ASC');
			$total_row_count = (clone $query)->count();
			$list = $query->paginate($default_per_page);

			return res_msg('Course data list', 200, [
				'list' => $list,
				'total_row_count' => $total_row_count,
			]);

			// return res_msg('Course tuition fees data list', 200, [
			// 	'list' => $list
			// ]);

		} else if($name=="get_course_tuition_fees_list_v2"){

			$faculty_ids = model('UniFaculty')::orderBy('name', 'ASC')->pluck('id')->implode(',');

			$query = model('UniCourse')::with('faculty', 'course_type', 'course_tuition_fees')
			->where('uni_courses.uni_id', $auth_uni->id);

			if($req->faculty_id) {
				$query->where('faculty_id', $req->faculty_id);
			}

			if($req->name) {
				$query->where('name', 'like', "%$req->name%");
			}

			if($req->short_name) {
				$query->where('short_name', $req->short_name);
			}

			if($req->course_type_id) {
				$query->where('course_type_id', $req->course_type_id);
			}

			// if($req->tuition_fees) {
			// 	$query->where('uni_course_tuition_fees.tuition_fees', $req->tuition_fees);
			// }

			$query->orderByRaw("FIELD(faculty_id, $faculty_ids)");
			$query->orderBy('name', 'ASC');

			$total_row_count = (clone $query)->count();
			$list = $query->paginate($default_per_page);

			return res_msg('Course data list', 200, [
				'list' => $list,
				'total_row_count' => $total_row_count,
			]);

			// return res_msg('Course tuition fees data list', 200, [
			// 	'list' => $list
			// ]);

		} else if ($name == "agent_student_duplicate_check") {

			$country = model('Country')::where(
				'id', $req->country_id
			)->first();

			$level = model('CourseLevel')::where(
				'id', $req->course_level_id
			)->first();

			$agentCompany = model('AgentCompany')::where(
				'agent_code', $req->agent_banner_code
			)->first();

			$agent_student_exists=FALSE;

			if($agentCompany){

				$agent_student_exists = model('AgentStudent')::where([
					'uni_ref_no' => $req->uni_ref_no,
					'agent_company_id' => $agentCompany->id
				])->whereMonth(
					'intake_month', $req->intake_month
				)->whereYear(
					'intake_month', $req->intake_year
				)->exists();

			}
			
			$match_banner_code = NULL;
			$agent_company_name = NULL;
			$domicile = 0;

			if ($agentCompany) {
				$match_banner_code = 1;
				$agent_company_name = $agentCompany->name;

				if ($country) {
					$recruitmentMarket = model('RecruitmentMarket')::where([
						'agent_company_id' => $agentCompany->id,
						'country_id' => $country->id,
					])->first();
		
					$domicile = $recruitmentMarket ? 1 : 0;
				}
			} else {
				$match_banner_code = 0;
			}

			return res_msg('Agent student duplicate check!', 201, [
				'success' => true,
				'duplicate_uni_ref_no' => $agent_student_exists?1:0,
				'match_agent_banner_code' => $match_banner_code,
				'agent_company_name' => $agent_company_name,
				'nationality' => $country->citizenship,
				'course_level' => empty($level->name)?'':$level->name,
				'domicile' => $domicile,
			]);

		} else if($name=="get_international_office_agent_student_list"){

			$list_code_info=model('AgentStudentList')::where(
				'id', $req->list_id
			)->with('agent_company.recruitment_markets')->first();

			if(empty($list_code_info)){
				return res_msg('Send list id.', 403);
			}


			$agent=model('AgentCompany')::find($list_code_info->agent_company_id);
			//$stu=model('AgentStudent')::find($req->student_id);

			

	        /*Pagination insilization code*/
	        $per_page=$default_per_page;
	        $current_page=1;

	        if(request()->query('page')) $current_page=(int) request()->query('page');

	        if($current_page > 1) $skip=$per_page*($current_page-1);
	        else $skip=0;
	        /*End of Pagination insilization code*/

	        $qb=model('AgentStudent')::with(
				'approval_status', 
				'course_level_data', 
				'programme',
				'country', 
				'agent_remarks', 
				'student_remarks',
				'io_status_remarks',
				'fo_status_remarks',
				'finance_office_status_data',
				'payment_remarks',
				)->where([
					'agent_company_id' => $list_code_info->agent_company_id,
					'list_id' => $req->list_id,
				]);

			if ($req->country_id) {
				$qb->where('country_id', $req->country_id);
			}

			if ($req->intake_id) {
				$qb->where('intake_id', $req->intake_id);
			}

			if ($req->course_level_id) {
				$qb->where('course_level_id', $req->course_level_id);
			}

			if ($req->submission_status_id) {
				$qb->where('submission_status_id', $req->submission_status_id);
			}

			if ($req->agent_tagged_status) {
				$qb->where('agent_tagged_status', $req->agent_tagged_status);
			}

			if ($req->student_enrollment_status) {
				$qb->where('student_enrollment_status', $req->student_enrollment_status);
			}

			if ($req->io_status) {
				$qb->where('io_status', $req->io_status);
			}

			if ($req->uni_ref_no) {
				$qb->where('uni_ref_no', $req->uni_ref_no);
			}

			if ($req->funding_source) {
				$qb->where('funding_source', $req->funding_source);
			}

			if ($req->first_name) {
				$qb->where('first_name', 'like', "{$req->first_name}%")
					->orwhere('last_name', 'like', "{$req->first_name}%");
			}

			if ($req->last_name) {
				$qb->where('last_name', 'like', "{$req->last_name}%");
			}

			
			$agent_tagged_status = get_status('agent_tagged_status_confirmed');
			$agent_not_tagged_status = get_status('agent_tagged_status_not_tagged');

			if ($req->status == 'tagged') {
				$qb->where('agent_tagged_status', $agent_tagged_status->id);
			}

			if ($req->status == 'not_tagged') {
				$qb->where('agent_tagged_status', $agent_not_tagged_status->id);
			}

			if ($req->status == 'verified') {
				$qb->whereNotNull('verified_at');
			}

			if ($req->status == 'unverified') {
				$qb->whereNull('verified_at');
			}

			if ($req->verification_status == 'verified') {
				$qb->whereNotNull('verified_at');
			}

			if ($req->verification_status == 'unverified') {
				$qb->whereNull('verified_at');
			}

			if ($req->status == 'student_name') {
				$qb->orderBy(
					'first_name', 'ASC'
				);
			}

			if ($req->status == 'course_name') {
				$qb->orderBy(
					'subject', 'ASC'
				);
			}

			if ($req->status == 'student_name_desc') {
				$qb->orderBy(
					'first_name', 'DESC'
				);
			}

			if ($req->status == 'course_name_desc') {
				$qb->orderBy(
					'subject', 'DESC'
				);
			}

			$qb->orderBy(
				'id', 'DESC'
			);

	        $total_row=(clone $qb)->count();
	        $qbd=$qb->skip($skip)->take($per_page)->get();

			$agent_company = $list_code_info->agent_company;
			if ($agent_company) {
				$recruitment_country_ids = $agent_company->recruitment_markets->pluck('country_id');
			} else {
				$recruitment_country_ids = collect([]);
			}


	        $result=[];

			
	        foreach($qbd as $row){

				$uclan_comm=\App\Helpers\ProcessUclanCommission::init(
					$auth_uni, $agent
				);

				$uclan_comm->setAgentStudent($row);
	
				$agent_commissoin = $uclan_comm->getCommission();


				$country_code = NULL;
				
				if(cn($row, 'country.iso_3166_2', NULL)){
					$country_code = $row->country->iso_3166_2;
				}

				$universityIntake = model('UniversityIntake')::find($row->intake_id);

				$agent_tagged_status = model('Status')::find($row->agent_tagged_status);
				$student_enrollment_status = model('Status')::find($row->student_enrollment_status);
				$io_status = model('Status')::find($row->io_status);
				$fo_status = model('Status')::find($row->finance_office_status);
				$payment_status = model('Status')::find($row->payment_status);

				$uniPartnerInstitute = model('UniPartnerInstitute')::where('uni_id', $auth_uni->id)->first();

				$student=[];
				$student['id']= $row->id;
				$student['student_name']= $row->first_name.' '.$row->last_name;
				$student['first_name']= $row->first_name;
				$student['last_name']= $row->last_name;
				$student['student_dob'] = empty($row->dob)?NULL:now()->parse($row->dob)->format('d M Y');
				$student['dob'] = $row->dob;
				$student['country_id']=$row->country_id;
				$student['student_code'] = $row->student_no;
				$student['student_funding_source']=$row->funding_source;
				$student['subject']=$row->subject;
				$student['tuition_fee']=$row->tuition_fee;
				$student['scholarship']=$row->scholarship;
				$student['commissionable_tuition_fee']=$row->commissionable_tuition_fee;
				// $student['commission_percentage']= $row->commission_percentage ? $row->commission_percentage : get_commission($universityIntake, $row->agent_company);
				$student['commission_percentage']= $row->commission_percentage;
				$student['commission']=$row->commission;
				$student['approval_status']=$row->approval_status;
				$student['course_level']=$row->course_level_data;
				$student['course_level_id']=$row->course_level_id;
				$student['agent_company']=$row->agent_company;
				$student['tuition_fee']=$row->tuition_fee;
				$student['progression']=$row->progression;
				$student['commission_type_id']=$row->commission_type_id;
				$student['submission_status_id']=$row->submission_status_id;
				$student['uni_approval_status_id']=$row->uni_approval_status_id;
				$student['agent_tagged_status']=$row->agent_tagged_status;
				$student['student_enrollment_status']=$row->student_enrollment_status;
				$student['io_status']=$row->io_status;
				$student['payment_status']=$row->payment_status;
				$student['finance_office_status']=$row->finance_office_status;
				$student['verified_at']=$row->verified_at;
				$student['student_date']=$row->student_date;
				$student['student_reason']=$row->student_reason;
				$student['uni_ref_no']=$row->uni_ref_no;
				$student['intake_id']=$row->intake_id;
				$student['list_id']=$row->list_id;
				$student['country']=$row->country;
				$student['flag_url'] = flag_url($country_code);
				$student['agent_tagged_status_code'] = $agent_tagged_status ? $agent_tagged_status->code : '';
				$student['student_enrollment_status_code'] = $student_enrollment_status ? $student_enrollment_status->code : '';
				$student['io_status_code'] = $io_status ? $io_status->code : '';
				$student['fo_status_code'] = $fo_status ? $fo_status->code : '';
				$student['payment_status_code'] = $payment_status ? $payment_status->code : '';
				$student['funding_source'] = $row->funding_source;
				$student['agent_remarks'] = $row->agent_remarks;
				$student['student_remarks'] = $row->student_remarks;
				$student['io_status_remarks'] = $row->io_status_remarks;
				$student['fo_status_remarks'] = $row->fo_status_remarks;
				$student['finance_office_status_data'] = $row->finance_office_status_data;
				$student['payment_remarks'] = $row->payment_remarks;
				$student['duplicate_exists'] = $row->duplicate_exists;
				$student['dispute_status']=$row->dispute_status;
				$student['domicile']=$row->domicile;
				// $student['uni_comm_percentage']= get_commission($universityIntake, $row->agent_company);
				$student['uni_comm_percentage'] = $agent_commissoin->percentage;
				$student['programme_name']= $row->programme ? $row->programme->name : '';
				$student['programme_id']=$row->programme_id;
				$student['batch_checked']=$row->batch_checked;
				$student['is_partner']=$row->is_partner;
				$student['partner_institute']=$uniPartnerInstitute;

				if ($agent_company->recruitment_market_type && in_array($agent_company->recruitment_market_type, [1,2]) && !$agent_company->domicile) {
					if ($recruitment_country_ids->contains($row->country_id)) {
						$student['recruitment_market_type'] = false;
					} else {
						$student['recruitment_market_type'] = true;
					}
				} else if(is_null($agent_company->recruitment_market_type)) {
					$student['recruitment_market_type'] = true;
				} else {
					$student['recruitment_market_type'] = false;
				}
					
					// $student['uni_comm_percentage']= get_commission($universityIntake, $row->agent_company);

	            array_push($result, $student);

	        }

	        return laravel_paginate_array(
	            $total_row,
	            $per_page,
	            $current_page,
	            $result,
	        );

		}elseif($name == "get_uni_user_role_list") {

			$system_admin_role=model('Role')::where([
				'role_code'=>'system_admin'
			])->first();

			$user_qb=model('User')::with('user_role.role', 'user_permissions')->where([
				'user_type' => 'university',
				'institute_id' => $auth_uni->id,
			]);

			if($system_admin_role){
				$user_qb->wherehas(
					'user_role',
					function($q)use($system_admin_role)
				{
					$q->where('role_id', '!=', $system_admin_role->id);
				});
			}

			return res_msg('University users data list', 200, [
				'list' =>$user_qb->orderBy('name', 'asc')->latest()->get()
			]);

		}elseif($name=="get_role_permit_list"){

			$roles = model('Role')::with(
				'permits.permit'
			)->where([
				'uni_id'=>$auth_uni->id,
				'role_type'=>'general'
			])->latest()->get();

			$global_roles=model('Role')::with(
				'permits.permit'
			)->where([
				'role_type'=>'global'
			])->latest()->get();
			

	    return res_msg('Permit list', 200, [
				'list' => $roles->merge($global_roles)
			]);

		} elseif($name=="get_university_active_role_list"){

			$role = model('Role')::where([
				'uni_id' => $auth_uni->id,
				'active' => 1,
			])->get();

			$global_roles=model('Role')::where([
				'role_type' =>'global',
				'active' => 1,
			])->get();

	    return res_msg('User role list', 200, [
				'list' => $role->merge($global_roles)
			]);

		}elseif($name=="dashboard_init_data"){

			$status_inactive=get_status('uni_agent_status_inactive');
			$status_suspended =get_status('uni_agent_status_suspended');
			$status_active=get_status('uni_agent_status_approved');
			$status_new=get_status('uni_agent_status_pending');

			$total_agents= $auth_uni->agent_companies()->count();

			$total_agent_signed_up=$auth_uni->agent_companies()->where(
				'uni_status_id', $status_active->id
			)->count();

			$inactive_agents=$auth_uni->agent_companies()->whereNotNull(
				'signed_up_at'
			)->whereIn(
				'uni_status_id', [$status_inactive->id, $status_suspended->id]
			)->count();

			$newly_signed_agents=$auth_uni->agent_companies()->where(
				'uni_status_id', $status_new->id
			)->count();

			$teminated_agents=$auth_uni->agent_companies()->whereIn(
				'uni_status_id', [$status_inactive->id]
			)->count();

			$suspended_agents=$auth_uni->agent_companies()->whereIn(
				'uni_status_id', [$status_suspended->id]
			)->count();

			// $intake_ids=model('UniversityIntake')::where([
			// 	'uni_id'=>$auth_uni->id
			// ])->pluck('id');

			$asl_qb=model('AgentStudentList')::where(
				'intake_id', $req->intake_id
			);

			$as_list_ids=(clone $asl_qb)->pluck('id');

			// $agents_submitted = (clone $asl_qb)->where('agent_submitted', 1)->count();
			$agents_submitted = (clone $asl_qb)->count();
			// $agent_due_to_submit = (clone $asl_qb)->where('agent_submitted', 0)->count();

			

			$as_submitted_status=get_status('as_submission_submitted');
			$agents_no_issue = 0;

			foreach($as_list_ids as $list_id) {
				$agentStudent=model('AgentStudent')::where([
					'intake_id'=>$req->intake_id,
					'submission_status_id'=>$as_submitted_status->id,
					'list_id'=>$list_id,
				]);
	
				$studentCount = (clone $agentStudent)->count();
				$verifiedStudentCount = (clone $agentStudent)->whereNotNull('verified_at')->count();
				
				if($studentCount == $verifiedStudentCount) {
					$agents_no_issue += 1;;
				}

			}

			$agentStudentList = new \stdClass;
			$agentStudentList->total_list_data = (clone $asl_qb)->count();
	        $agentStudentList->total_io_status = (clone $asl_qb)->whereNull('io_status')->whereNull('fo_status')->whereNull('cl_status')->count();
	        $agentStudentList->total_fo_status = (clone $asl_qb)->whereNotNull('io_status')->whereNull('fo_status')->whereNull('cl_status')->count();
	        $agentStudentList->total_cl_status = (clone $asl_qb)->whereNotNull('io_status')->whereNotNull('fo_status')->whereNull('cl_status')->count();
	        $agentStudentList->total_in_status = (clone $asl_qb)->whereNotNull('io_status')->whereNotNull('fo_status')->whereNotNull('cl_status')->count();
	        $agentStudentList->total_ir_status = (clone $asl_qb)->whereNotNull('fo_status')->whereNotNull('cl_status')->whereNotNull('in_status')->count();
	        $agentStudentList->total_ip_status = (clone $asl_qb)->whereNotNull('fo_status')->whereNotNull('cl_status')->whereNotNull('in_status')->whereNotNull('ir_status')->count();
	        $agentStudentList->total_pd_status = (clone $asl_qb)->whereNotNull('fo_status')->whereNotNull('cl_status')->whereNotNull('in_status')->whereNotNull('ir_status')->whereNotNull('pd_status')->count();

	        $io_agent_student_list_ids = (clone $asl_qb)->whereNull('io_status')->whereNull('fo_status')->whereNull('cl_status')->pluck('id');
	        $fo_agent_student_list_ids = (clone $asl_qb)->whereNotNull('io_status')->whereNull('fo_status')->whereNull('cl_status')->pluck('id');
	        $cl_agent_student_list_ids = (clone $asl_qb)->whereNotNull('io_status')->whereNotNull('fo_status')->whereNull('cl_status')->pluck('id');
	        $in_agent_student_list_ids = (clone $asl_qb)->whereNotNull('io_status')->whereNotNull('fo_status')->whereNotNull('cl_status')->pluck('id');
	        $ir_agent_student_list_ids = (clone $asl_qb)->whereNotNull('fo_status')->whereNotNull('cl_status')->whereNotNull('in_status')->pluck('id');
	        $ip_agent_student_list_ids = (clone $asl_qb)->whereNotNull('fo_status')->whereNotNull('cl_status')->whereNotNull('in_status')->whereNotNull('ir_status')->pluck('id');
	        $pd_agent_student_list_ids = (clone $asl_qb)->whereNotNull('fo_status')->whereNotNull('cl_status')->whereNotNull('in_status')->whereNotNull('ir_status')->whereNotNull('pd_status')->pluck('id');

			$agentStudentList->total_io_students = model('AgentStudent')::whereIn('list_id', $io_agent_student_list_ids)->count();
			$agentStudentList->total_fo_students = model('AgentStudent')::whereIn('list_id', $fo_agent_student_list_ids)->where('io_status', get_status('student_io_status_completed')->id)->count();
			$agentStudentList->total_cl_students = model('AgentStudent')::whereIn('list_id', $cl_agent_student_list_ids)->where('finance_office_status', get_status('student_fo_status_completed')->id)->count();
			$agentStudentList->total_in_students = model('AgentStudent')::whereIn('list_id', $in_agent_student_list_ids)->where('finance_office_status', get_status('student_fo_status_completed')->id)->count();
			$agentStudentList->total_ir_students = model('AgentStudent')::whereIn('list_id', $ir_agent_student_list_ids)->where('finance_office_status', get_status('student_fo_status_completed')->id)->count();
			$agentStudentList->total_ip_students = model('AgentStudent')::whereIn('list_id', $ip_agent_student_list_ids)->where('finance_office_status', get_status('student_fo_status_completed')->id)->count();
			$agentStudentList->total_pd_students = model('AgentStudent')::whereIn('list_id', $pd_agent_student_list_ids)->where('finance_office_status', get_status('student_fo_status_completed')->id)->count();
			
			$agent_ids = model('UniAgentCompany')::where([
				'uni_id' => $auth_uni->id
			])->pluck('agent_company_id');

			$active_status = get_status('uni_agent_status_approved');

			$total_active_agent_companies = model('AgentCompany')::where([
				'uni_status_id' => $active_status->id
			])->whereIn('id', $agent_ids)->count();

			$agent_due_to_submit = $total_active_agent_companies - $agents_submitted;

			$status_as_submitted=get_status('as_submission_submitted');

			$students_submitted=model('AgentStudent')::whereIn(
				'list_id', $as_list_ids
			)->where([
				'submission_status_id'=>$status_as_submitted->id
			])->count();

			$intake_exists=Model('UniversityIntake')::where([
				'uni_id'=>$auth_uni->id
			])->exists();		

	    	return res_msg('Agency list count', 200, [
				'total_agents'=>$total_agents,
				'total_agent_signed_up'=>$total_agent_signed_up,
				'inactive_agents'=>$inactive_agents,
				'newly_signed_agents'=>$newly_signed_agents,
				'agent_statistics_series'=>[
					$total_agent_signed_up,
					//$newly_signed_agents,
					$teminated_agents+$suspended_agents
				],
				'submission_statistics'=>[
					'agents_submitted'=>$agents_submitted,
					'agents_no_issue'=>$agents_no_issue,
					'agent_due_to_submit'=>$agent_due_to_submit,
					'students_submitted'=>$students_submitted,
					'projected_commission'=>rand(100, 250)
				],
				'agentStudentList' => $agentStudentList,
				'intake_exists'=>$intake_exists
			]);

		} else if($name=="get_student_activity_log_by_model_id"){

			$activity_log = model('ActivityLog')::with('user')
												->where([
													'model' => 'App\Models\AgentStudent',
													'model_id' => $req->id,
												])
												->orderBy('id', 'desc')
												->get();

			return res_msg('Agent Student List activity log', 200, [
				'data' => $activity_log
			]);

		} else if ($name == "get_university_course_level_list") {
			$list = model('UniCourseLevel')::with('university', 'course_level')->get();

			return res_msg('University course level data list', 200, [
				'list' => $list
			]);
		} else if($name=="get_advance_search_agent_student_list"){
	
	        /*Pagination insilization code*/
	        // $per_page=$default_per_page;
	        $per_page=100;
	        $current_page=1;

	        if(request()->query('page')) $current_page=(int) request()->query('page');

	        if($current_page > 1) $skip=$per_page*($current_page-1);
	        else $skip=0;
	        /*End of Pagination insilization code*/

	        $qb=model('AgentStudent')::with(
				'approval_status', 
				'course_level_data', 
				'programme',
				'country', 
				'agent_remarks', 
				'student_remarks',
				'io_status_remarks',
				'fo_status_remarks',
				'finance_office_status_data',
				'payment_remarks',
				'intake',
				'list_info',
				'agent_company.country',
				'related_agent_tagged_status',
				'related_student_enrollment_status',
				'related_io_status',
				'finance_office_status_data',
				)->whereHas('intake')->whereNotNull('list_id');

			if ($req->country_id) {
				$qb->where('country_id', $req->country_id);
			}

			if ($req->intake_id) {
				$qb->where('intake_id', $req->intake_id);
			}

			if ($req->agency_name) {
				$agentCompany = model('AgentCompany')::where('name', 'like', "%$req->agency_name%")
				->orWhere('agent_code', $req->agency_name)->first();
				if ($agentCompany) {
					$qb->where('agent_company_id', $agentCompany->id);
				}
			}

			if ($req->list_code) {
				$agentStudentList = model('AgentStudentList')::where('list_code', $req->list_code)->first();
				if ($agentStudentList) {
					$qb->where('list_id', $agentStudentList->id);
				}
			}

			if ($req->course_level_id) {
				$qb->where('course_level_id', $req->course_level_id);
			}
			
			if ($req->agent_company_id) {
				$qb->where('agent_company_id', $req->agent_company_id);
			}

			if ($req->submission_status_id) {
				$qb->where('submission_status_id', $req->submission_status_id);
			}

			if ($req->agent_tagged_status) {
				$qb->where('agent_tagged_status', $req->agent_tagged_status);
			}

			if ($req->student_enrollment_status) {
				$qb->where('student_enrollment_status', $req->student_enrollment_status);
			}

			if ($req->io_status) {
				$qb->where('io_status', $req->io_status);
			}

			if ($req->uni_ref_no) {
				$qb->where('uni_ref_no', $req->uni_ref_no);
			}

			if ($req->funding_source) {
				$qb->where('funding_source', $req->funding_source);
			}

			if ($req->first_name) {
				$qb->where('first_name', 'like', "{$req->first_name}%")
					->orwhere('last_name', 'like', "{$req->first_name}%");
			}

			if ($req->last_name) {
				$qb->where('last_name', 'like', "{$req->last_name}%");
			}

			$agent_tagged_status = get_status('agent_tagged_status_confirmed');
			$agent_not_tagged_status = get_status('agent_tagged_status_not_tagged');

			if ($req->status == 'tagged') {
				$qb->where('agent_tagged_status', $agent_tagged_status->id);
			}

			if ($req->status == 'not_tagged') {
				$qb->where('agent_tagged_status', $agent_not_tagged_status->id);
			}

			if ($req->status == 'verified') {
				$qb->whereNotNull('verified_at');
			}

			if ($req->status == 'unverified') {
				$qb->whereNull('verified_at');
			}

			if ($req->verification_status == 'verified') {
				$qb->whereNotNull('verified_at');
			}

			if ($req->verification_status == 'unverified') {
				$qb->whereNull('verified_at');
			}

			if ($req->status == 'student_name') {
				$qb->orderBy('first_name', 'ASC');
			}

			if ($req->status == 'course_name') {
				$qb->orderBy('subject', 'ASC');
			}

			if ($req->status == 'student_name_desc') {
				$qb->orderBy('first_name', 'DESC');
			}

			if ($req->status == 'course_name_desc') {
				$qb->orderBy('subject', 'DESC');
			}

			$qb->orderBy('id', 'DESC');

	        $total_row=(clone $qb)->count();

			$result=$qb->skip($skip)->take($per_page)->get();

			$total_io_submitted_count = 0;

	        foreach($result as $row){

				$country_code = NULL;
				
				if(cn($row, 'country.iso_3166_2', NULL)){
					$country_code = $row->country->iso_3166_2;
					$row->flag_url = flag_url($country_code);
				} else {
					$row->flag_url = '';
				}

				if ($row->list_info) {

					if ($row->list_info->io_status) {
						$row->io_submitted = true;

						$total_io_submitted_count += 1;
					} else {
						$row->io_submitted = false;
					}

				}

				$row->student_name =  $row->first_name.' '.$row->last_name;

	        }

			$list = laravel_paginate_array(
	            $total_row,
	            $per_page,
	            $current_page,
	            $result,
	        );

			return res_msg('student list', 200, [
				'list' => $list,
				'total_io_submitted' => $total_row == $total_io_submitted_count ? TRUE : FALSE,
			]);

		} else if ($name == "get_statuses_by_groups") {

			//use this to fetch all status dropdown list

			if(empty($req->group_code)){
				return res_msg('Group code not found.', 403);
			}

			$statuses = model('Status')::with('roles')->whereHas('group', function($q)use($req){
				$q->where(['active' => 1, 'code' =>$req->group_code]);
			})->where(['active' => 1])->orderBy('serial')->get();

			if(empty($statuses)){
				return res_msg('Group code not found.', 403);
			}

			return res_msg('Statuses by group', 200, [
				'statuses' => $statuses
			]);

		} else if ($name == "get_academic_year_list") {

			$list = model('AcademicYear')::get();

			return res_msg('Academic year list', 200, [
				'list' => $list
			]);

		} else if($name=="get_university_intake_list"){

			$intake_status_active = get_status('intake_status_published');
			$intake_status_draft = get_status('intake_status_draft');
			$intake_status_closed = get_status('intake_status_closed');

			$list = model('UniversityIntake')::where([
				'uni_id'=>$auth_uni->id
			])->with([
				'university', 'related_agent_list', 'verification_status'
			])->orderBy('intake_month', 'DESC');

			if ($req->status) {
				$status = get_status($req->status);
				$list->where('status', $status->id);
			}

			$intakeListData = $list->get();

			$query = model('UniversityIntake')::where('uni_id', $auth_uni->id);

			$total_count = (clone $query)->count();
			$active_count = (clone $query)->where('status', $intake_status_active->id)->count();
			$draft_count = (clone $query)->where('status', $intake_status_draft->id)->count();
			$closed_count = (clone $query)->where('status', $intake_status_closed->id)->count();

			$as_submitted_status=get_status('as_submission_submitted');

			foreach($intakeListData as $row){
				$row->verified_students=$row->students()->where('submission_status_id', $as_submitted_status->id)->whereNotNull('verified_at')->count();
				$row->unverified_students=$row->students()->where('submission_status_id', $as_submitted_status->id)->whereNull('verified_at')->count();
				$row->total_submitted_students=$row->students()->where('submission_status_id', $as_submitted_status->id)->count();
				$row->unverified_bulk_students=$row->bulk_agent_student()->whereNull('verified_at')->count();
			}

			return res_msg('University intake data list', 200, [
				'list' => $intakeListData,
				'total_count' => $total_count,
				'active_count' => $active_count,
				'draft_count' => $draft_count,
				'closed_count' => $closed_count,
			]);

		} else if ($name == "get_agents_list_for_dropdown") {
			$list = model('AgentCompany')::get();

			return res_msg('University agent company list', 200, [
				'list' => $list
			]);
		} else if ($name == "get_status_groups_with_statuses") {

			$status_groups = model('StatusGroup')::with('statuses')->where('active', 1)->get();

			return res_msg('Statuse groups data', 200, [
				'status_groups' => $status_groups
			]);

		}

		return response(['msg' => 'Name argument not specified.'], 403);

	}

	public function post(Request $req, $name){

		$auth_user = $req->user();
		$auth_uni = $auth_user->university;
		$carbon = new Carbon;

		if($name=="save_email_config"){

			$v_rules=[
				'driver_type'=>'required|in:postmark,mailgun',
				'sender_domain'=>'required',
				'api_key'=>'required',
				'mail_from_name'=>'required',
				'mail_from_email'=>'required',
			];

			$v=validate_ajax($v_rules, [
				'driver_type.required'=>'Select email config type from dropdown.',
				'mail_from_name.required'=>'Sender name can\'t be empty.',
				'mail_from_email.required'=>'Sender email address can\'t be empty.',
			]);

			if($v->error) return $v->msg;

			if(
				$req->driver_type=='postmark' &&
				empty($req->postmark_message_stream)
			){

				return res_msg('Please insert message stream information.', 422);

			}

			if($req->id){

				$email_driver_config=model('EmailDriverConfig')::where([
					'id'=>$req->id,
					'uni_id'=>$auth_uni->id
				])->first();

				if(empty($email_driver_config)){
					return res_msg('Invalid email configuration.', 422);
				}

				$email_driver_config->editor_id=$auth_user->id;
				$email_driver_config->updated_at=now()->toDateTimeString();

				$msg="Email configuration updated successfully!.";

			}else{

				$email_driver_config=new \App\Models\EmailDriverConfig([
					'uni_id'=>$auth_uni->id,
					'creator_id'=>$auth_user->id,
					'created_at'=>now()->toDateTimeString()
				]);

				$msg="Email configuration saved successfully!.";

			}

			$email_driver_config->fill([
				'driver_type'=>$req->driver_type,
				'sender_domain'=>$req->sender_domain,
				'api_key'=>$req->api_key,
				'postmark_message_stream'=>$req->postmark_message_stream,
				'mail_from_name'=>$req->mail_from_name,
				'mail_from_email'=>$req->mail_from_email,
			]);

			$email_driver_config->save();

			return res_msg($msg);

		}elseif($name=="send_invitation_emails"){

			// $validator= \Validator::make($req->all(), [
			// 	'checked_all'=>'required',
			// 	'agent_ids'=>'required|array'
			// ],[
			// 	'agent_ids.required'=>'Please select at least one agency.'
			// ]);
	  
			// if($validator->fails()){
				
			// 	$errors=$validator->errors()->all();
			// 	return response(['msg'=>$errors[0]], 422);
	  
			// }

			$uni=$auth_user->university;

			$mail_view=new \App\Mail\University\AgentInvitationEmailTemplate($uni, $auth_user);

			$subject= $mail_view->subject;
			$date_time=now()->toDateTimeString();

			if($req->checked_all=='true'){
				// $qb=new \App\Models\AgentCompany;
				
				$agent_status_pending = get_status('uni_agent_status_pending');
				$qb=$auth_uni->agent_companies()->where('uni_status_id', $agent_status_pending->id);
			}else{
				$qb=model('AgentCompany')::whereIn('id', $req->agent_ids);
			}

			$expire_at=now()->addDays(30)->toDateTimeString();
			$added_by=$auth_user->id;

			$data_array=[];
			$mail_array=[];

			$marketingSuiteEmail = model('MarketingSuiteEmail')::where([
				'uni_id' => $auth_uni->id,
				'email_code' => 'agent_invitation',
				'type' => 'university',
				'email_type' => 'template',
			])->first();

			foreach($qb->cursor() as $key=>$row){

				if(empty($row->email)){
					continue;
				}

				$signup_token=(string) \Str::uuid();

				array_push($data_array, [
				  'university_id'=>$uni->id,
				  'agent_company_id'=>$row->id,
				  'signup_token'=>$signup_token,
				  'expire_at'=>$expire_at,
				  'status'=>'sent',
				  'added_by'=>$added_by,
				  'created_at'=>$date_time
				]);
	  
				$html_body=$mail_view->with([
				  'to_name'=>$row->name,
				  'signup_token'=>$signup_token,
				  'to_email'=>$row->email
				])->render();

				try{

					$mail=new \App\Helpers\SendMailViaDbConfig($auth_uni, $subject);

					$mail->setBody(
						$html_body
					)->setRecipient(
						$row->email
					)->send();

				}catch(\Exception $ex){					
					return res_msg($ex->getMessage(), 403);					
				}

				act_log([
					'code'=>'agent_invitation_batch_email',
					'model'=>$row,
					'action'=>'Add',
					'subject'=> "Invitation email sent to {$row->name} agent",
					'user'=>$auth_user,
				]);
				
			
				$marketingSuiteEmail->update([
					'total_mail_sent' => $marketingSuiteEmail->total_mail_sent + 1
				]);
	  
			}
			
			$marketingSuiteEmail->update([
				'sent_at' => now()
			]);

			model('AgentInvitation')::insert($data_array);

			return res_msg('Invitation email sent to selected agents.');

		}elseif($name=="send_invitation_emails_for_all_agents"){

			$uni=$auth_user->university;

			$mail_view=new \App\Mail\University\AgentInvitationEmailTemplate($uni, $auth_user);

			$subject= $mail_view->subject;
			$date_time=now()->toDateTimeString();

			$agent_status_pending = get_status('uni_agent_status_pending');
			$qb=$auth_uni->agent_companies()->where('uni_status_id', $agent_status_pending->id);

			$expire_at=now()->addDays(30)->toDateTimeString();
			$added_by=$auth_user->id;

			$data_array=[];
			$mail_array=[];

			$marketingSuiteEmail = model('MarketingSuiteEmail')::where([
				'uni_id' => $auth_uni->id,
				'email_code' => 'agent_invitation',
				'type' => 'university',
				'email_type' => 'template',
			])->first();

			foreach($qb->cursor() as $key=>$row){

				if(empty($row->email)){
					continue;
				}

				$signup_token=(string) \Str::uuid();

				array_push($data_array, [
				  'university_id'=>$uni->id,
				  'agent_company_id'=>$row->id,
				  'signup_token'=>$signup_token,
				  'expire_at'=>$expire_at,
				  'status'=>'sent',
				  'added_by'=>$added_by,
				  'created_at'=>$date_time
				]);
	  
				$html_body=$mail_view->with([
				  'to_name'=>$row->name,
				  'signup_token'=>$signup_token,
				  'to_email'=>$row->email
				])->render();

				try{

					$mail=new \App\Helpers\SendMailViaDbConfig($auth_uni, $subject);

					$mail->setBody(
						$html_body
					)->setRecipient(
						$row->email
					)->send();

				}catch(\Exception $ex){					
					return res_msg($ex->getMessage(), 403);					
				}

				act_log([
					'code'=>'agent_invitation_batch_email',
					'model'=>$row,
					'action'=>'Add',
					'subject'=> "Invitation email sent to {$row->name} agent",
					'user'=>$auth_user,
				]);
				
			
				$marketingSuiteEmail->update([
					'total_mail_sent' => $marketingSuiteEmail->total_mail_sent + 1
				]);
	  
			}
			
			$marketingSuiteEmail->update([
				'sent_at' => now()
			]);

			model('AgentInvitation')::insert($data_array);

			return res_msg('Invitation email sent to selected agents.');

		}elseif($name=="all_agent_student_submit_confirm_list_to_agents"){

			$cl_status_confirmed =get_status('cl_status_confirmed');
			$fo_status_completed =get_status('student_fo_status_completed');

			$intake = model('UniversityIntake')::where('id', $req->intake_id)->first();
			$agentStudentList = model('AgentStudentList')::where('intake_id', $req->intake_id)->get();
			$agentStudentListSendToClCount = 0;
			$totalAgentStudentSendToClCount = 0;


			if ($agentStudentList) {
				foreach ($agentStudentList as $item) {

					$as_list = model('AgentStudentList')::where([
						'id' => $item->id,
						'fo_status' => $fo_status_completed->id
					])->whereNull('cl_status')->first();

					if ($as_list) {
						$agentStudentListSendToClCount += 1;

						$as_list->cl_status = $cl_status_confirmed->id;
						$as_list->cl_accepted_at = $carbon::now();
						$as_list->save();
						
						act_log([
							'code'=>'agent_student_list',
							'model'=> $as_list,
							'action'=>'Update',
							'subject'=> 'List send from Confirmed List to Agent',
							'user'=>$auth_user,
						]);
	
						$agentStudentCount = model('AgentStudent')::where('list_id', $as_list->id)->where('finance_office_status', $fo_status_completed->id)->count();

						$totalAgentStudentSendToClCount += $agentStudentCount;
	
						try{
	
							$agent_users=model('User')::where([
								'active'=>1,
								'user_type'=>'agent',
								'institute_id'=>$as_list->agent_company_id
							])->get();
				
							\Notification::send(
								$agent_users,
								new \App\Notifications\AgentStudentListConfirmation(
									$as_list, $auth_user->name
								)
							);
	
							$mail_from='newsletter@samsglobal.co.uk';
							$subject="Student list confirmation notification";
	
							foreach($agent_users as $user){
	
								$mail_view=new \App\Mail\University\StudentListConfirmation($as_list);
					
								$html_body=$mail_view->with([
									'mail_to'=>$user->email
								])->render();
					
								try{

									$mail=new \App\Helpers\SendMailViaDbConfig($auth_uni, $subject);
				
									$mail->setBody(
										$html_body
									)->setRecipient(
										$user->email
									)->send();
				
								}catch(\Exception $ex){					
									return res_msg($ex->getMessage(), 403);					
								}
	
							}
	
						}catch (\Exception $ex){
							$ex->getMessage();
						}

					}

				}

				// return res_msg("Total $agentStudentListSendToClCount Agent Student List and $totalAgentStudentSendToClCount Students has been sent from confirmed list to agents successfully.");
				return res_msg("$agentStudentListSendToClCount agents successfully received their confirmed lists for $intake->name.");
					
			} else {
				return res_msg('There is no student list on this intake.');
			}

			

		}elseif($name=="assign_task_data_store"){

			$validator = Validator::make($req->all(), [
				'title' => 'required',
				'due_date' => 'required',
				'status_priority_id' => 'required',
				'user_id' => 'required',
			], [
				'title.required'=>'Please fill the title filed.',
				'due_date.required'=>'Please select the due date filed',
				'status_priority_id.required'=>'Please select the priority filed',
				'user_id.required'=>'Please select the responsible person',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$task = model('Task')::create([
				'title' => $req->title,
				'description' => $req->description,
				'due_date' => new Carbon($req->due_date),
				'status_priority_id' => $req->status_priority_id,
				'task_type' => $req->task_type,
				'created_by' => $auth_user->id,
				'created_at' => now(),
				'as_list_id' => $req->list_id,
			]);

			// $taskRemark = model('TaskRemark')::create([
			// 	'task_id' => $task->id,
			// 	// 'remarks' => $req->remarks,
			// 	// 'created_by' => $auth_user->id,
			// 	// 'created_at' => now(),
			// ]);

			model('TaskUser')::create([
				'task_id' => $task->id,
				'type' => 'responsible',
				'user_id' => $req->user_id,
				'created_by' => $auth_user->id,
				'created_at' => now(),
			]);

			model('TaskUser')::create([
				'task_id' => $task->id,
				'type' => 'creator',
				'user_id' => $auth_user->id,
				'created_by' => $auth_user->id,
				'created_at' => now(),
			]);

			if ($req->tagged_user_id) {
			
				foreach($req->tagged_user_id as $key => $value) {

					model('TaskUser')::create([
						'task_id' => $task->id,
						'type' => 'tagged',
						'user_id' => $value,
						'created_by' => $auth_user->id,
						'created_at' => now(),
					]);

				}
			}

			$as_list = model('AgentStudentList')::find($req->list_id);
			$user_ids = model('TaskUser')::where('task_id', $task->id)->where('type', '!=', 'creator')->pluck('user_id');
			$task_users = model('User')::whereIn('id', $user_ids)->get();

			Notification::send(
				$task_users,
				new \App\Notifications\TaskNotification(
					$as_list, $auth_user->name
				)
			);

			$mail_from='newsletter@samsglobal.co.uk';
			$subject="New task assign on student list ref " . $as_list->list_code;

			$status_msg = 'Pending';

			foreach($task_users as $user){

				$mail_view = new \App\Mail\University\TaskEmail($as_list, 0, $status_msg, $auth_user);
	
				$html_body = $mail_view->with([
					'mail_to'=>$user->email
				])->render();
	
				try{

					$mail=new \App\Helpers\SendMailViaDbConfig($auth_uni, $subject);

					$mail->setBody(
						$html_body
					)->setRecipient(
						$user->email
					)->send();

				}catch(\Exception $ex){					
					return res_msg($ex->getMessage(), 403);					
				}

			}

			return res_msg('Task inserted successfully!.');

		}elseif($name=="assign_task_data_update"){

			$validator = Validator::make($req->all(), [
				'status' => 'required',
				// 'remarks' => 'required',
			], [
				'status.required'=>'Please select the status filed',
				// 'remarks.required'=>'Please fill the remarks filed.',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$task = model('Task')::find($req->id);
			$task->update([
				'status' => $req->status,
				'finish_time' => $req->status == 2 ? now() : NULL,
			]);

			$as_list = model('AgentStudentList')::find($task->as_list_id);
			$user_ids = model('TaskUser')::where('task_id', $task->id)->where('user_id', '!=', $auth_user->id)->pluck('user_id');
			$task_users = model('User')::whereIn('id', $user_ids)->get();

			$status_msg = '';
			if ($req->status == 1) {
				$status_msg = 'Ongoing';
			} else if ($req->status == 2) {
				$status_msg = 'Completed';
			} else {
				$status_msg = 'Pending';
			}

			Notification::send(
				$task_users,
				new \App\Notifications\TaskNotification(
					$as_list, $auth_user->name, "Task {$status_msg} on Agent Student list ref {$as_list->list_code}"
				)
			);

			$mail_from='newsletter@samsglobal.co.uk';
			$subject="Task {$status_msg} on Agent Student list ref " . $as_list->list_code;

			
			$user_ids = model('TaskUser')::where('task_id', $task->id)->where('type', '!=', 'tagged')->pluck('user_id');
			$task_users = model('User')::whereIn('id', $user_ids)->get();

			if ($req->status == 2) {

				foreach($task_users as $user){
	
					$mail_view = new \App\Mail\University\TaskEmail($as_list, $req->status, $status_msg, $auth_user);
		
					$html_body = $mail_view->with([
						'mail_to'=>$user->email
					])->render();
		
					try{

						$mail=new \App\Helpers\SendMailViaDbConfig($auth_uni, $subject);
	
						$mail->setBody(
							$html_body
						)->setRecipient(
							$user->email
						)->send();
	
					}catch(\Exception $ex){					
						return res_msg($ex->getMessage(), 403);					
					}
	
				}

			}

			return res_msg('Task updated successfully!.');

		}elseif($name=="send_mail_to_marketing_suite_receivers"){			

			$marketingSuiteEmail = model('MarketingSuiteEmail')::with('receivers', 'receivers.agent_company', 'email_sections', 'intake', 'created_by')->where('id', $req->id)->first();
			if ($marketingSuiteEmail) {
				$marketingSuiteEmail->update([
					'sent_at' => now(),
				]);
			}

			$receivers = model('MarketingSuiteEmailReceiver')::where('ms_email_id', $req->id)->get();
			$email_sections = model('MarketingSuiteEmailSection')::where('ms_email_id', $req->id)->get();

			$mail_from = 'newsletter@samsglobal.co.uk';
			$subject = $marketingSuiteEmail->subject;

			foreach($receivers as $user){

				$mail_view = new \App\Mail\University\MarketingSuiteReceiver($marketingSuiteEmail, $email_sections, $auth_uni, $auth_user);
	
				$html_body = $mail_view->with([
					'mail_to'=>$user->email
				])->render();
	
				try{

					$mail=new \App\Helpers\SendMailViaDbConfig($auth_uni, $subject);

					$mail->setBody(
						$html_body
					)->setRecipient(
						$user->email
					)->send();

				}catch(\Exception $ex){					
					return res_msg($ex->getMessage(), 403);					
				}

			}

			return res_msg('Marketing suite email has been sent successfully!.');

		}elseif($name=="agent_student_submit_to_agent"){
			$cl_status_confirmed =get_status('cl_status_confirmed');
			$fo_status_completed =get_status('student_fo_status_completed');

			$as_list=model('AgentStudentList')::find($req->list_id);
			$as_list->cl_status = $cl_status_confirmed->id;
			$as_list->cl_accepted_at = $carbon::now();
			$as_list->save();
			
			act_log([
				'code'=>'agent_student_list',
				'model'=> $as_list,
				'action'=>'Update',
				'subject'=> 'List send from Confirmed List to Agent',
				'user'=>$auth_user,
			]);

			$agentStudentCount = model('AgentStudent')::where('list_id', $as_list->id)->where('finance_office_status', $fo_status_completed->id)->count();
			
			$uni_status_active=get_status('uni_agent_status_approved');
			if(cn($as_list, 'agent_company.uni_status_id', NULL) && $as_list->agent_company->uni_status_id==$uni_status_active->id){
				// info($as_list);
				try{

					$agent_users=model('User')::where([
						'active'=>1,
						'user_type'=>'agent',
						'institute_id'=> $as_list->agent_company_id
					])->get();
		
					\Notification::send(
						$agent_users,
						new \App\Notifications\AgentStudentListConfirmation(
							$as_list, $auth_user->name
						)
					);
	
					$mail_from='newsletter@samsglobal.co.uk';
					$subject="Student list confirmation notification";
	
	
					$mail_view=new \App\Mail\University\StudentListConfirmation($as_list);
					
					foreach($agent_users as $user){
			
						$html_body= (clone $mail_view)->with([
							'mail_to'=>$user->email
						])->render();
			
						try{
	
							$mail=new \App\Helpers\SendMailViaDbConfig($auth_uni, $subject);
		
							$mail->setBody(
								$html_body
							)->setRecipient(
								$user->email
							)->send();
		
						}catch(\Exception $ex){					
							return res_msg($ex->getMessage(), 403);					
						}
	
					}
	
				}catch (\Exception $ex){
					return res_msg($ex->getMessage(), 403);
				}

			}

			return res_msg($agentStudentCount.' Students from this list successfully send to the agent.');

		}elseif($name=="uni_student_bulk_import"){

			$validator = Validator::make($req->all(), [
				'file' => 'required|mimes:xlsx',
				'intake_id'=>'required|exists:uni_intakes,id'
			]);

			if($validator->fails()){
				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$intake=model('UniversityIntake')::find($req->intake_id);

			$bi_log=model('BatchImportLog')::create([
				'uni_id'=>$auth_uni->id,
				'model'=>'App\Models\BulkAgentStudent'
			]);

			$agent_ids=model('UniAgentCompany')::where([
				'uni_id'=>$auth_uni->id
			])->pluck('agent_company_id');

			$agents=model('AgentCompany')::whereIn(
				'id', $agent_ids->unique()
			)->select('id', 'agent_code')->get();

			$intakes=model('UniversityIntake')::where([
				'uni_id'=>$auth_uni->id
			])->select(
				'id', 'intake_month'
			)->get();

			$course_levels=model('CourseLevel')::select(
				'id', 'name'
			)->get();

			$bulk_import=new \App\Imports\UclanStudentBulkImport($intakes, $agents,	[
				'intake'=>$intake,
				'user'=>$auth_user,
				'bi_log'=>$bi_log,
				'course_levels'=>$course_levels
			]);

			$import_result=$bulk_import->queue($req->file);

			$status=get_status('uploaded_bulk_student');

			$intake->update([
				'bulk_verification_status_id'=>$status->id,
				'updated_by' => $auth_user->id,
				'updated_at' => $carbon->now(),
			]);

			$ba_student=new \App\Models\BulkAgentStudent;

			act_log([
				'code'=>'bulk_student_addition',
				'model'=>$ba_student,
				'action'=>'Add',
				'subject'=>'Imported Bulk agent student added successfully!',
				'user'=>$auth_user
			]);

			return res_msg('Student data uploaded successfully!.', 200, [
				'import_result'=>TRUE,
				'import_log_id'=>$bi_log->id
			]);

		}elseif($name=="remove_imported_bulk_student_data"){

			$v=validate_ajax([
				'bi_log_id'=>'nullable|exists:batch_import_logs,id',
				'intake_id'=>'required'
			]);

			if($v->error) return $v->msg;

			$intake=model('UniversityIntake')::where([
				'id'=>$req->intake_id,
				'uni_id'=>$auth_uni->id
			])->first();

			$bi_log=model('BatchImportLog')::find($req->bi_log_id);

			if(empty($intake)){
				return res_msg('Invalid intake argument', 403);
			}

			$upload_bulk_student=get_status('upload_bulk_student');
			$bulk_student_verified=get_status('bulk_student_verified');

			if($intake->bulk_verification_status_id==$bulk_student_verified->id){
				return res_msg('Sorry verified bulk student data can\'t be delete.', 403);
			}

			$qb=model('BulkAgentStudent')::where([
				'bulk_intake_id'=>$intake->id
			]);

			if($bi_log){
				$qb->where('import_log_id', $bi_log->id);
				$bi_log->delete();
			}

			$qb->delete();
			
			$intake->bulk_verification_status_id=$upload_bulk_student->id;
			$intake->save();

			return res_msg('Recent imported bulk student data removed successfully!.');

		}elseif($name=="intake_wise_bulk_agent_student_verify"){

			$v=Validator::make($req->all(), [
			'intake_id'=>'required|exists:uni_intakes,id',
			]);

			if($v->fails()){
				$errors=$v->errors()->all();
				return response(['msg'=>$errors[0]], 422);
			}
			
			$intake=model('UniversityIntake')::find($req->intake_id);
			$bulk_verfication_processing=get_status('bulk_verfication_processing');
			$intake->update([
				'bulk_verification_status_id'=>$bulk_verfication_processing->id
			]);

			\App\Jobs\VerifyUclanBulkStudents::dispatch($intake, $auth_user);
			
			return res_msg('Bulk student verification will take few minutes.', 201);

		} else if ($name == "store_territory_data") {
			
			$validator = Validator::make($req->all(),[
					'name' => 'required',
					'territory_manager_id' => 'required',
					// 'maps' => 'required|array',
					'maps.country_ids' => 'required|array',
				],
				[
					'maps.country_ids.required' => 'Please insert minimum one country from countries dropdown.'
				]
			);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$territory_exist = model('Territory')::where(['name' => $req->name, 'uni_id' => $auth_uni->id])->first();

			if ($territory_exist) {
				return res_msg('Territory name already exists', 403);
			}

			$territory = model('Territory')::create([
				'uni_id' => $auth_uni->id,
				'name' => $req->name,
				'territory_manager_id' => $req->territory_manager_id,
				'created_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			foreach ($req->maps['country_ids'] as $country_id) {

				$regionsCountry = model('RegionsCountry')::where('country_id', $country_id)->first();

				model('TerritoryMap')::create([
					'uni_id' => $auth_uni->id,
					'territory_id' => $territory->id,
					'region_id' => $regionsCountry ? $regionsCountry->region_id : NULL,
					'country_id' => $country_id,
					'created_by' => $auth_user->id,
					'created_at' => $carbon->now()
				]);
			}

			try{

				$mail_view=new \App\Mail\Uclan\TerritoryAssignmentNotification(
					$territory
				);

				$mail=new \App\Helpers\SendMailViaDbConfig($auth_uni, "Territory related notification");

				$mail->setBody(
					$mail_view->render()
				)->setRecipient(
					$mail_view->ttm->email
				)->send();
				
			}catch(\Exception $ex){

				info($ex->getMessage());
				
			}

			return res_msg('Territory created successfully!');

		} else if ($name == "update_territory_data") {
			
			$validator = Validator::make($req->all(),[
					'name' => 'required',
					'territory_manager_id' => 'required',
					'maps.country_ids' => 'required|array',
				],
				[
					'maps.country_ids.required' => 'Please insert minimum one country from countries dropdown.'
				]
			);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$territory = model('Territory')::find($req->id);

			$old_territory_manager_id=$territory->territory_manager_id;

			$territory->update([
				'name' => $req->name,
				'territory_manager_id' => $req->territory_manager_id,
				'updated_at' => $carbon->now()
			]);

			model('TerritoryMap')::where('territory_id', $req->id)->delete();

			foreach ($req->maps['country_ids'] as $country_id) {

				$regionsCountry = model('RegionsCountry')::where('country_id', $country_id)->first();

				model('TerritoryMap')::create([
					'uni_id' => $auth_uni->id,
					'territory_id' => $territory->id,
					'region_id' => $regionsCountry ? $regionsCountry->region_id : NULL,
					'country_id' => $country_id,
					'created_by' => $auth_user->id,
					'created_at' => $carbon->now()
				]);
			}

			try{

				if($old_territory_manager_id==$territory->territory_manager_id){
					$mail_view=new \App\Mail\Uclan\TerritoryAssignmentNotification(
						$territory, FALSE
					);
				}else{
					$mail_view=new \App\Mail\Uclan\TerritoryAssignmentNotification(
						$territory
					);
				}

				$mail=new \App\Helpers\SendMailViaDbConfig($auth_uni, "Territory related notification");

				$mail->setBody(
					$mail_view->render()
				)->setRecipient(
					$mail_view->ttm->email
				)->send();
				
			}catch(\Exception $ex){

				info($ex->getMessage());
				
			}

			return res_msg('Territory updated successfully!');

		} else if ($name == "delete_territory_data") {

			$territory = model('Territory')::find($req->id);
			$territory->delete();

			model('TerritoryMap')::where('territory_id', $req->id)->delete();

			return res_msg('Territory deleted successfully!');

		} else if ($name == "add_user_with_role") {

			$validator = Validator::make($req->all(), [
				'name' => 'required',
				'email' => 'required|email|unique:users',
				//'password' => 'required|min:8',
				'role_id' => 'required',
			], [
				'name.required' => 'Please fill the name filed',
				'email.required' => 'Please fill the email filed',
				'password.required' => 'Please fill the password filed',
				'role_id.required' => 'Please select role from role dropdown',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			/* Check single super admin */
			$is_role_super_admin=model('Role')::where([
				'role_code'=>'super_admin',
				'role_type'=>'global',
				'id'=>$req->role_id
			])->first();

			if($is_role_super_admin){

				$uni_user_ids=model('User')::where([
					'user_type'=>'university',
					'institute_id'=>$auth_uni->id
				])->pluck('id');

				$super_admin_exists=model('UserRole')::where([
					'role_id'=>$req->role_id
				])->whereIn(
					'user_id', $uni_user_ids
				)->exists();

				if($super_admin_exists){
					return res_msg('There can only have one super admin user.', 403);
				}

			}
			/* End of code Check single super admin */

			$user = model('User')::create([
				'name' => $req->name,
				'email' => $req->email,
				'password' => bcrypt(uniqid()),
				'user_type' => 'university',
				'institute_id' => $auth_uni->id,
				'active'=>0
			]);

			model('UserRole')::create([
				'user_id' => $user->id,
				'role_id' => $req->role_id,
				'created_at' => $carbon->now()
			]);

			$permissions = model('RolePermit')::where('role_id', $req->role_id)->get();

			foreach($permissions as $permission) {

				model('UserPermission')::create([
					'user_id' => $user->id,
					'permission_id' => $permission->permit_id,
				]);

			}

			try{

				do{

					$signup_token=(string) \Str::uuid();
					$token_exists=\DB::table('password_resets')->where([
						'token'=>$signup_token
					])->exists();

				}while($token_exists);				

				\DB::table('password_resets')->insert([
					'email'=>$user->email,
					'token'=>$signup_token,
					'created_at'=>now()->toDateTimeString()
				]);

				$mail_view=new \App\Mail\Uclan\UserSignUpToken($user, $signup_token);

				$mail=new \App\Helpers\SendMailViaDbConfig($auth_uni, "User account signup");

				$mail->setBody(
					$mail_view->render()
				)->setRecipient(
					$user->email
				)->send();

			}catch(\Exception $ex) {
				info($ex->getMessage());
			}
			
			act_log([
				'code'=>'user_type_university_user',
				'model'=> $user,
				'action'=>'Add',
				'subject'=> 'User created in university',
				'user'=>$auth_user,
			]);

			return res_msg('User created successfully!');

		}elseif($name=="delete_user"){

			$user=model('User')::find($req->id);

			if(empty($user)){
				return res_msg('Invalid user information.', 422);
			}

			$count_email=\DB::table('users')->where(
				'email', 'like', "%{$user->email}%"
			)->count();

			$user->update([
				'email'=>$user->email."_{$count_email}"
			]);
			
			$user->delete();

			return res_msg('Selected user information deleted successfully!.');

		}elseif($name=="reset_user_password"){

			$validator = Validator::make($req->all(), [
				'old_password'=>'required',
				'password'=>'required|string|min:8|max:30|								required_with:confirm_password|same:confirm_password',
				'confirm_password'=>'required|string|min:8|max:30',
			]);

			if($validator->fails()){
            
				$errors=$validator->errors()->all();
				return response(['msg'=>$errors[0]], 422);
	  
			}

			if (!\Hash::check($req->old_password, $auth_user->password)) {
				return res_msg('Old password do not matched', 403);
			}

			$auth_user->password = \Hash::make($req->password);
			$auth_user->update();

			/* $mail_view=new \App\Mail\University\AfterPasswordUpdateEmail($auth_uni, $user);
			
			$subject="Your password has been changed";

			$html_body=$mail_view->with([
					'time'=>now()->toDateTimeString()
			])->render();

			postmark_tsn_email($mail_from, $user->email, $subject, $html_body); */

			try{

				$mail_view=new \App\Mail\University\AfterPasswordUpdateEmail($auth_uni, $auth_user);
			
				$subject="Your password has been changed";
	
				$html_body=$mail_view->with([
						'time'=>now()->toDateTimeString()
				])->render();

				$mail=new \App\Helpers\SendMailViaDbConfig(
					$auth_uni, $subject
				);

				$mail->setBody(
					$html_body
				)->setRecipient(
					$auth_user->email
				)->send();

			}catch(\Exception $ex) {
				info($ex->getMessage());
			}

			return res_msg('Login password updated successfully!');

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

			$stu_req=model('StudentRequirement')::create([
				'uni_id'=>$auth_uni->id,
				'agent_company_id'=>cn($as_list, 'agent_company_id', NULL),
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

			$agent_users=model('User')::where([
				'active'=>1,
				'institute_id'=>cn($as_list, 'agent_company_id', NULL),
				'user_type'=>'agent'
			])->get();

			$list_hash_id = hash_ids($as_list->id);
			$intake_hash_id = hash_ids($as_list->intake_id);

			$query = "tab=one&uni_ref_no={$stu_req->agent_student->uni_ref_no}&
			id={$stu_req->agent_student->id}&
			list_id={$stu_req->agent_student->list_id}&
			action=requirement";

			$url="{$auth_uni->samspay_url_for_agent}/#/intake-wise-student-list/{$list_hash_id}/{$intake_hash_id}/query?".$query;

			\Notification::send(
				$agent_users,
				new \App\Notifications\AsReqNotification($stu_req, $url)
			);

			$student=model('AgentStudent')::find($req->student_id);

			act_log([
				'code'=>'activity_log_student_requirement',
				'model'=>$student,
				'action'=>'Add',
				'subject'=>'Added agent student requirement for '.$req->description,
				'user'=>$auth_user,
			]);

			return res_msg('Student requirement added successfully!.');

		}elseif($name=="update_stu_req_status"){

			$stu_req=model('StudentRequirement')::find($req->id);

			if(empty($stu_req)){
				return res_msg('Invalid student requirement information.', 403);
			} 

			if($req->completed==1){

				if($stu_req->need_to_upload){

					if(!$stu_req->aws_media_id){
						return res_msg('Need to provide required document to complete this requirement.', 403);
					}else{
						$stu_req->completed_at=now()->toDateTimeString();
					}

				}elseif(!$stu_req->information){
					return res_msg('Need to provide required information to complete this requirement.', 403);
				}else{
					$stu_req->completed_at=now()->toDateTimeString();
				}

			}else{
				$stu_req->completed_at=NULL;
			}

			$stu_req->save();

			if($stu_req->agent_student){				

				if($stu_req->completed_at){
					$act_log_msg="Agent's student requirement status updated to Completed";
				}else{
					$act_log_msg="Agent's student requirement status updated to Pending";
				}

				act_log([
					'code'=>'activity_log_student_requirement',
					'model'=>$stu_req->agent_student,
					'action'=>'Add',
					'subject'=>$act_log_msg,
					'user'=>$auth_user,
				]);

			}

			return res_msg(
				'Agent student requirement status updated successfully!.'
			);

		} else if($name=="save_student_list_request"){

			//info($req->all());
			//return res_msg('Working...', 403);

			$validator = Validator::make($req->all(), [
				//'visible_type' => 'required|string|in:user_type_agent,user_type_university',
				'message' => 'required|string',
				//'list_id' => 'required',
				//'attachment'=>'nullable|file',
				'attachments'=>'nullable|array',
				'attachments.*.file'=>'required|file|max:5000|mimes:png,jpg,pdf,xlsx,xls,doc,docx,csv,txt'
				//'req_type_id'=>'required'
			], [
				//'visible_type.required' => 'Please select user type.',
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

			$creator_type=get_status('user_type_university');
			//$visible_type=get_status($req->visible_type);

			if($req->req_type_id){
				$as_list_req_type=get_status((int) $req->req_type_id);
			}else{
				// $as_list_req_type=get_status('as_list_req_others');
				return res_msg('Please select communication type', 422);
			}

			if (empty($as_list_req_type->id)) {
				return res_msg('Please select communication type', 422);
			}

			/* if($req->attachment){
				$aws_media=upload_aws_media($req->attachment);
			}else{
				$aws_media=NULL;
			} */		

			$as_list_req=model('StudentListRequest')::create([
				'uni_id'=>$auth_uni->id,
				'agent_id'=>cn($as_list, 'agent_company_id', NULL),
				'list_id'=>$req->list_id,
				'creator_type_id'=>$creator_type->id,
				'creator_id'=>$auth_user->id,
				'student_id'=>$req->student_id,
				//'visible_type_id'=>$visible_type->id,
				'message'=>$req->message,
				'req_type_id'=> $as_list_req_type->id,
				//'attachment_id'=>cn($aws_media, 'id', NULL)
			]);

			$attachments = $req->attachments;

			if ($attachments) {
				foreach($attachments as $row){

					upload_aws_media($row['file'], [
						'model'=>get_class($as_list_req),
						'model_id'=>$as_list_req->id,
						'note'=>empty($row['remarks'])?NULL:$row['remarks']
					]);

				}
			}

			$agent_users_model =model('User')::where([
				'active'=>1,
				'institute_id'=>cn($as_list, 'agent_company_id', NULL),
				'user_type'=>'agent'
			]);

			$agent_users = (clone $agent_users_model)->get();
			$agent_users_ids = (clone $agent_users_model)->pluck('id');

			// $url = "{$auth_uni->samspay_url_for_agent}/#/communications/";
			// $list_hash_id = hash_ids($as_list->id);
        	// $intake_hash_id = hash_ids($as_list->intake_id);
			// $url="{$auth_uni->samspay_url_for_agent}/#/intake-wise-student-list/{$list_hash_id}/{$intake_hash_id}/one";

			$list_hash_id = hash_ids($as_list->id);
			$intake_hash_id = hash_ids($as_list->intake_id);

			$query = "";
			$url = "";
			$subject = "";

			if ($req->student_id) {
				$agent_student = model('AgentStudent')::find($req->student_id);
				$query = "tab=one&uni_ref_no={$agent_student->uni_ref_no}&id={$req->student_id}&list_request_id={$as_list_req->id}&list_id={$agent_student->list_id}&action=communication_request";
				
				$url="{$auth_uni->samspay_url_for_agent}/#/intake-wise-student-list/{$list_hash_id}/{$intake_hash_id}/query?".$query;
				$subject= "New Message Received for Student ID - {$as_list_req->student_id}";
			} else {
				$query = "list_request_id={$as_list_req->id}&list_id={$req->list_id}&action=communication_request";
				$url="{$auth_uni->samspay_url_for_agent}/#/communications/query?".$query;
				
				$subject= "New Message Received for List ID - {$as_list->list_code}";
			}


			\Notification::send(
				$agent_users,
				new \App\Notifications\StudentListRequest($as_list_req, $url)
			);

			/* $agent_users=model('User')::where([
				'active'=>1,
				'institute_id'=>$as_list->agent_company_id
			])->get();

			\Notification::send(
				$agent_users,
				new \App\Notifications\StudentListRequest($comment)
			); */

			$agentStudent = model('AgentStudent')::find($req->student_id);
			if ($agentStudent) {
				act_log([
					'code' => 'activity_log_communication',
					'model' => $agentStudent,
					'action' => 'Comment',
					'subject' => "'$req->message' Communication message added",
					'user' => $auth_user,
				]);
			}

			$agentStudentList = model('AgentStudentList')::find($req->list_id);
			if ($agentStudentList) {
				act_log([
					'code' => 'activity_log_communication',
					'model' => $agentStudentList,
					'action' => 'Comment',
					'subject' => "'$req->message' Communication message added",
					'user' => $auth_user,
				]);
			}

			
			act_log([
				'code' => 'activity_log_communication',
				'model' => $as_list_req,
				'action' => 'Comment',
				'subject' => "'$req->message' Communication message added",
				'user' => $auth_user,
			]);

			$agentCompany = model('AgentCompany')::find($as_list->agent_company_id);

			$agent_users_ids->push($agentCompany->account_manager_id);
			$agent_users_ids->push($as_list_req->creator_id);

			// info($agent_users_ids);

			// $users = model('User')::whereIn('id', [$agent_users_ids, $agentCompany->account_manager_id, $as_list_req->creator_id])->get();
			$users = model('User')::whereIn('id', $agent_users_ids)->get();

			$mail_view=new \App\Mail\Uclan\AsListCommunicationEmail($as_list_req, $auth_uni, $agentCompany, $url);

			$mail_from='newsletter@samsglobal.co.uk';
			// $subject= "Student List request from {$auth_uni->name} ";

			$html_body=$mail_view->with([
				'time'=>now()->toDateTimeString()
			])->render();

			foreach($users as $user) {

				try{

					$mail=new \App\Helpers\SendMailViaDbConfig($auth_uni, $subject);

					$mail->setBody(
						$html_body
					)->setRecipient(
						$user->email
					)->send();

				}catch(\Exception $ex){					
					return res_msg($ex->getMessage(), 403);					
				}
			}

			return res_msg('Communication message to agent submitted successfully.');

		} else if($name=="agent_student_submit_to_finance_office"){
			//statuses
			$io_status_completed = get_status('student_io_status_completed');
			$fo_status_completed = get_status('student_fo_status_completed');
			$cl_status_confirmed = get_status('cl_status_confirmed');

			$AgentStudentList = model('AgentStudentList')::with('without_commission_overwrite_students', 'agent_company')->find($req->list_id);
			$AgentStudentList->io_status = $io_status_completed->id;
			$AgentStudentList->io_accepted_at = $carbon::now();
			$AgentStudentList->io_review = 0;
			$AgentStudentList->save();

			model('AgentStudent')::where('list_id', $req->list_id)->update([
				'batch_checked' => 0
			]);

			$agentStudentCountTotalByList = model('AgentStudent')::where('list_id', $AgentStudentList->id)->count();

			$student_io_status_tagged_for_future = get_status('student_io_status_tagged_for_future');
			$agentStudentCountTotalByTaggedForFuture = model('AgentStudent')::where([
				'list_id' => $AgentStudentList->id,
				'io_status' => $student_io_status_tagged_for_future->id,
			])->count();

			// Set Student percentage with commission
			foreach($AgentStudentList->without_commission_overwrite_students as $student) {
				
				$uclan_comm=\App\Helpers\ProcessUclanCommission::init(
					$auth_uni, $AgentStudentList->agent_company
				);

				$uclan_comm->setAgentStudent($student);

				$ulcan_commission=$uclan_comm->getCommission();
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

			if ($agentStudentCountTotalByList == $agentStudentCountTotalByTaggedForFuture) {
				$AgentStudentList->fo_status = $fo_status_completed->id;
				$AgentStudentList->fo_accepted_at = $carbon::now();
				$AgentStudentList->cl_status = $cl_status_confirmed->id;
				$AgentStudentList->cl_accepted_at = $carbon::now();
				$AgentStudentList->save();
				
				act_log([
					'code'=>'agent_student_list',
					'model'=> $AgentStudentList,
					'action'=>'Update',
					'subject'=> 'List send from International Office to agent directly',
					'user'=>$auth_user,
				]);

				$uni_status_active=get_status('uni_agent_status_approved');
				if(cn($AgentStudentList, 'agent_company.uni_status_id', NULL) && $AgentStudentList->agent_company->uni_status_id==$uni_status_active->id){
					// info($as_list);
					try{

						$agent_users=model('User')::where([
							'active'=>1,
							'user_type'=>'agent',
							'institute_id'=> $AgentStudentList->agent_company_id
						])->get();
			
						\Notification::send(
							$agent_users,
							new \App\Notifications\AgentStudentListConfirmation(
								$AgentStudentList, $auth_user->name
							)
						);
		
						$mail_from='newsletter@samsglobal.co.uk';
						$subject="Student list confirmation notification";
		
		
						$mail_view=new \App\Mail\University\StudentListConfirmation($AgentStudentList);
						
						foreach($agent_users as $user){
				
							$html_body= (clone $mail_view)->with([
								'mail_to'=>$user->email
							])->render();
				
							try{
		
								$mail=new \App\Helpers\SendMailViaDbConfig($auth_uni, $subject);
			
								$mail->setBody(
									$html_body
								)->setRecipient(
									$user->email
								)->send();
			
							}catch(\Exception $ex){					
								return res_msg($ex->getMessage(), 403);					
							}
		
						}
		
					}catch (\Exception $ex){
						return res_msg($ex->getMessage(), 403);
					}

				}

				return res_msg($agentStudentCountTotalByList.' Students from this list successfully send to the agent.');
			} else {
				act_log([
					'code'=>'agent_student_list',
					'model'=> $AgentStudentList,
					'action'=>'Update',
					'subject'=> 'List send from International Office to Finance Office',
					'user'=>$auth_user,
				]);
				return res_msg($agentStudentCountTotalByList.' Students from this list successfully submitted to the Finance Office.');
			}

			// return res_msg($agentStudentCountTotalByList.' Students from this list successfully submitted to the Finance Office.');

		}elseif($name=="save_commission_config"){

			/* info($req->all());
			return res_msg('Working...', 403); */

			try{

				$process_comm=new \App\Helpers\ProcessUclanCommission($auth_uni);

				if($req->id){
					$process_comm->setId($req->id);
					$msg="Selected commission configuration updated successfully.";
				}else{
					$msg="New commission configuration added successfully.";
				}

				$process_comm->setCommConfigs($req);

				if($process_comm->saveUniComm($auth_user)){
					return res_msg($msg);
				}else{
					return res_msg('Request submission failed please try again later.', 403);
				}
				
			}catch(\Exception $ex){
				info($ex->getLine());
				return res_msg($ex->getMessage(), 403);
			}

		} elseif($name=="save_student_list_req_comment"){

			$v=Validator::make($req->all(), [
				'list_request_id'=>'required',
				'comment' => 'required',
				//'attachment'=>'nullable|file',
				'attachments'=>'nullable|array',
				'attachments.*.file'=>'required|file|max:5000|mimes:png,jpg,pdf,xlsx,xls,doc,docx,csv,txt'
			], [
				//'visible_type.required' => 'Please select user type.',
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

			/* if($req->attachment){
				$aws_media=upload_aws_media($req->attachment);
			}else{
				$aws_media=NULL;
			} */

			$comment=model('StudentListRequestComment')::create([
				'list_request_id'=>$req->list_request_id,
				'comment'=>$req->comment,
				//'attachment_id'=>cn($aws_media, 'id', NULL),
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

			$agent_users_model = model('User')::where([
				'active'=>1,
				'institute_id'=>cn($as_list_req, 'agent_student_list.agent_company_id', NULL),
				'user_type'=>'agent'
			]);

			$agent_users = (clone $agent_users_model)->get();
			$agent_users_ids = (clone $agent_users_model)->pluck('id');

			$as_list=model('AgentStudentList')::find($as_list_req->list_id);
			$list_hash_id = hash_ids($as_list->id);
			$intake_hash_id = hash_ids($as_list->intake_id);

			$query = "";
			$url = "";
			$subject = "";

			if ($as_list_req->student_id) {
				$agent_student = model('AgentStudent')::find($as_list_req->student_id);
				$query = "tab=one&uni_ref_no={$agent_student->uni_ref_no}&id={$as_list_req->student_id}&list_request_id={$as_list_req->id}&list_id={$agent_student->list_id}&action=communication_request";

				$url="{$auth_uni->samspay_url_for_agent}/#/intake-wise-student-list/{$list_hash_id}/{$intake_hash_id}/query?".$query;
				$subject= "New Message Received for Student ID - {$as_list_req->student_id}";
			} else {
				$query = "list_request_id={$as_list_req->id}&list_id={$req->list_id}&action=communication_request";
				$url="{$auth_uni->samspay_url_for_agent}/#/communications/query?".$query;
				$subject= "New Message Received for List ID - {$as_list->list_code}";
			}

			// $url = "{$auth_uni->samspay_url_for_agent}/#/communications/";

			\Notification::send(
				$agent_users,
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

			$agentCompany = model('AgentCompany')::find($agentStudentList->agent_company_id);

			$agent_users_ids->push($agentCompany->account_manager_id);
			$agent_users_ids->push($as_list_req->creator_id);

			$users = model('User')::whereIn('id', $agent_users_ids)->get();

			$mail_view=new \App\Mail\Uclan\AsListCommunicationReplyEmail($comment, $auth_uni, $agentCompany, $url);

			$mail_from='newsletter@samsglobal.co.uk';
			// $subject= "Student List request reply from {$auth_uni->name} ";

			$html_body=$mail_view->with([
				'time'=>now()->toDateTimeString()
			])->render();

			foreach($users as $user) {

				try{

					$mail=new \App\Helpers\SendMailViaDbConfig($auth_uni, $subject);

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

		} else if($name=="agent_student_submit_to_confirm_list"){

			$fo_status_completed = get_status('student_fo_status_completed');

			$as_list = model('AgentStudentList')::with('without_commission_overwrite_students', 'agent_company')->find($req->list_id);
			$as_list->fo_status = $fo_status_completed->id;
			$as_list->fo_accepted_at = $carbon::now();
			$as_list->save();

			// Set Student percentage with commission
			foreach($as_list->without_commission_overwrite_students as $student) {
	
				$uclan_comm=\App\Helpers\ProcessUclanCommission::init(
					$auth_uni, $as_list->agent_company
				);

				$uclan_comm->setAgentStudent($student);

				$ulcan_commission=$uclan_comm->getCommission();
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

			$agentStudentCount = model('AgentStudent')::where([
				'list_id'=>$as_list->id,
				'finance_office_status'=>$fo_status_completed->id
			])->count();
			
			act_log([
				'code'=>'agent_student_list',
				'model'=> $as_list,
				'action'=>'Update',
				'subject'=> 'List send from Finance Office to Confirmed List',
				'user'=>$auth_user,
			]);

			return res_msg($agentStudentCount.' Students from this list successfully submitted to the Confirm List.');

		} else if ($name == "agent_bank_account_active_inactive") {

			$bankAccountInformation = model('BankAccountInformation')::find($req->id);

			$bankAccountInformation->update([
				'active' => $req->active == 'true' ? 1: 0,
				'updated_at' => $carbon->now()
			]);

			return res_msg('Bank account active status updated successfully!');
		} else if ($name == "delete_agent_bank_account_information") {
			
			$bankAccountInformation = model('BankAccountInformation')::find($req->id);
			$bankAccountInformation->delete();

			return res_msg('Bank account deleted successfully!');

		} else if ($name == "update_agent_bank_account_information_is_primary") {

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
		} else if ($name == "add_agent_bank_account_information") {

			$validator = Validator::make($req->all(), [
				'bank_name' => 'required',
				'beneficiary_name' => 'required',
				'account_number' => 'required',
				'iban_number' => 'required',
				// 'sort_code' => 'required',
				'country_id' => 'required',
				// 'address' => 'required',
			], [
				'bank_name.required' => 'Please fill the bank name field',
				'beneficiary_name.required' => 'Please fill the beneficiary name field',
				'account_number.required' => 'Please fill the account number field',
				'iban_number.required' => 'Please fill the iban number field',
				// 'sort_code.required' => 'Please fill the sort code field',
				'country_id.required' => 'Please select the country from country dropdown field',
				// 'address.required' => 'Please fill the address field',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$bankAccountInformation = model('BankAccountInformation')::where('agent_company_id', $req->agent_company_id)->first();

			model('BankAccountInformation')::create([
				'agent_company_id' => $req->agent_company_id,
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
		} else if ($name == "update_agent_bank_account_information") {

			$validator = Validator::make($req->all(), [
				'bank_name' => 'required',
				'beneficiary_name' => 'required',
				'account_number' => 'required',
				'iban_number' => 'required',
				// 'sort_code' => 'required',
				'country_id' => 'required',
				// 'address' => 'required',
			], [
				'bank_name.required' => 'Please fill the bank name field',
				'beneficiary_name.required' => 'Please fill the beneficiary name field',
				'account_number.required' => 'Please fill the account number field',
				'iban_number.required' => 'Please fill the iban number field',
				// 'sort_code.required' => 'Please fill the sort code field',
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
		} else if ($name == "store_faculty_data") {
			
			$validator = Validator::make($req->all(),[
					'name' => 'required|unique:uni_faculties,name',
				]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$faculty = model('UniFaculty')::create([
				'uni_id' => $auth_uni->id,
				'name' => $req->name,
				'created_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			return res_msg('Faculty created successfully!');

		} else if ($name == "update_faculty_data") {
			
			$validator = Validator::make($req->all(),[
					'name' => 'required|unique:uni_faculties,name,'.$req->id,
				]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$faculty = model('UniFaculty')::find($req->id);

			$faculty->update([
				'name' => $req->name,
				'active' => $req->active == 'true' ? 1 : 0,
				'updated_by' => $auth_user->id,
				'updated_at' => $carbon->now()
			]);

			return res_msg('Faculty updated successfully!');

		} else if ($name == "update_faculty_active_status") {

			$UniFaculty = model('UniFaculty')::find($req->id);

			$UniFaculty->update([
				'active' => $req->active == 'true' ? 1 : 0,
				'updated_by' => $auth_user->id,
			]);

			return res_msg('Faculty active status updated successfully!');
			
		} else if ($name == "delete_faculty_data") {

			$faculty = model('UniFaculty')::find($req->id);
			$faculty->delete();

			return res_msg('Faculty deleted successfully!');

		} else if ($name == "store_course_data") {
			
			$validator = Validator::make($req->all(), [
				'faculty_id' => 'required',
				'name' => 'required|unique:uni_courses,name',
				'short_name' => 'required|unique:uni_courses,short_name',
				'course_type_id'=>'required'
			], [
				'faculty_id.required'=>'Please select school name.',
				'name.required'=>'Course name cannot be empty.',
				'short_name.required'=>'Course code cannot be empty.',
				'short_name.unique'=>'Course code must be unique.',
				'course_type_id.required'=>'Please select course type.'
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$uniCourse = model('UniCourse')::create([
				'uni_id' => $auth_uni->id,
				'course_type_id'=>$req->course_type_id,
				'faculty_id' => $req->faculty_id,
				'name' => $req->name,
				'short_name' => $req->short_name,
				'created_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			$course = model('UniCourse')::with('faculty', 'course_type', 'course_tuition_fees')->find($uniCourse->id);

			return res_msg('Course created successfully!', 201, [
				'course' => $course
			]);

		} else if ($name == "update_course_data") {
			
			$validator = Validator::make($req->all(), [
				'faculty_id' => 'required',
				'name' => 'required|unique:uni_courses,name,'.$req->id,
				'short_name' => 'required|unique:uni_courses,short_name,'.$req->id,
				'course_type_id'=>'required'
			], [
				'faculty_id.required'=>'Please select school name.',
				'name.required'=>'Course name cannot be empty.',
				'short_name.required'=>'Course code cannot be empty.',
				'short_name.unique'=>'Course code must be unique.',
				'course_type_id.required'=>'Please select course type.'
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$course = model('UniCourse')::with('faculty', 'course_type', 'course_tuition_fees')->find($req->id);

			$course->update([
				'uni_id'=>$auth_uni->id,
				'course_type_id'=>$req->course_type_id,
				'faculty_id'=>$req->faculty_id,
				'name'=>$req->name,
				'short_name' => $req->short_name,
				'updated_by' => $auth_user->id,
				'updated_at' => $carbon->now()
			]);

			return res_msg('Course updated successfully!', 201, [
				'course' => $course
			]);

		} else if ($name == "delete_course_data") {

			$course = model('UniCourse')::find($req->id);
			$course->delete();

			return res_msg('Course deleted successfully!');

		} else if ($name == "store_course_tuition_fee_data") {

			$validator = Validator::make($req->all(),[
					'course_id' => 'required',
					'session_start_date' => 'required',
					'session_end_date' => 'required',
					'tuition_fees' => 'required',
				]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			model('UniCourseTuitionFee')::create([
				'uni_id' => $auth_uni->id,
				'course_id' => $req->course_id,
				'session_start_date' => new Carbon($req->session_start_date),
				'session_end_date' => new Carbon($req->session_end_date),
				'tuition_fees' => $req->tuition_fees,
				'created_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			return res_msg('Course Tuition Fee created successfully!');

		} else if ($name == "store_course_tuition_fee_data_v2") {

			$validator = Validator::make($req->all(),[
				'faculty_id' => 'required',
				'name' => 'required',
				'short_name' => 'required',
				'course_type_id' => 'required',
				'course_tuition_fees' => 'required|array',
				'course_tuition_fees.*.tuition_fees' => 'required|numeric|gt:0',
				'course_tuition_fees.*.session_start_date' => 'required',
				'course_tuition_fees.*.session_end_date' => 'required',
			],
			[
				'faculty_id.required' => 'Faculty cannot be empty',
				'name.required' => 'Course name cannot be empty',
				'short_name.required' => 'Course code cannot be empty',
				'course_type_id.required' => 'Course type cannot be empty',
				'course_tuition_fees.*.tuition_fees.numeric' => 'Tuition fees only accept positive number',
				'course_tuition_fees.*.tuition_fees.gt' => 'Tuition fees must be greater than 0',
				'course_tuition_fees.*.session_start_date.required' => 'Session start date cannot be empty',
				'course_tuition_fees.*.session_end_date.required' => 'Session end date cannot be empty',
				'course_tuition_fees.*.tuition_fees.required' => 'Tuition fees cannot be empty',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			

			$course = model('UniCourse')::create([
				'uni_id' => $auth_uni->id,
				'course_type_id'=>$req->course_type_id,
				'faculty_id' => $req->faculty_id,
				'name' => $req->name,
				'short_name' => $req->short_name,
				'created_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			foreach($req->course_tuition_fees as $item) {

				model('UniCourseTuitionFee')::create([
					'uni_id' => $auth_uni->id,
					'course_id' => $course->id,
					'session_start_date' => new Carbon($item['session_start_date']),
					'session_end_date' => new Carbon($item['session_end_date']),
					'tuition_fees' => $item['tuition_fees'],
					'created_by' => $auth_user->id,
					'created_at' => $carbon->now()
				]);
			}

			return res_msg('Course Tuition Fee created successfully!');

		} else if ($name == "store_course_tuition_fee_data_v3") {

			$validator = Validator::make($req->all(),[
				'course_id' => 'required',
				'tuition_fees' => 'required|numeric|gt:0',
				'session_start_date' => 'required',
				'session_end_date' => 'required',
			],
			[
				'course_id.required' => 'Course cannot be empty',
				'tuition_fees.numeric' => 'Tuition fees only accept positive number',
				'tuition_fees.gt' => 'Tuition fees must be greater than 0',
				'session_start_date.required' => 'Session start date cannot be empty',
				'session_end_date.required' => 'Session end date cannot be empty',
				'tuition_fees.required' => 'Tuition fees cannot be empty',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}


			model('UniCourseTuitionFee')::create([
				'uni_id' => $auth_uni->id,
				'course_id' => $req->course_id,
				'session_start_date' => new Carbon($req->session_start_date),
				'session_end_date' => new Carbon($req->session_end_date),
				'tuition_fees' => $req->tuition_fees,
				'created_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			$course = model('UniCourse')::with('faculty', 'course_type', 'course_tuition_fees')->find($req->course_id);

			return res_msg('Course tuition fee created successfully!', 201, [
				'course' => $course
			]);

		} else if ($name == "update_course_tuition_fee_data") {
			
			$validator = Validator::make($req->all(),[
					'course_id' => 'required',
					'session_start_date' => 'required',
					'session_end_date' => 'required',
					'tuition_fees' => 'required',
				]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$UniCourseTuitionFee = model('UniCourseTuitionFee')::find($req->id);

			$UniCourseTuitionFee->update([
				'uni_id' => $auth_uni->id,
				'course_id' => $req->course_id,
				'session_start_date' => new Carbon($req->session_start_date),
				'session_end_date' => new Carbon($req->session_end_date),
				'tuition_fees' => $req->tuition_fees,
				'updated_by' => $auth_user->id,
				'updated_at' => $carbon->now()
			]);

			return res_msg('Course Tuition Fee updated successfully!');

		} else if ($name == "update_course_tuition_fee_data_v2") {
			
			$validator = Validator::make($req->all(),[
				'faculty_id' => 'required',
				'name' => 'required',
				'short_name' => 'required',
				'course_type_id' => 'required',
				'course_tuition_fees' => 'required|array',
				'course_tuition_fees.*.tuition_fees' => 'required|numeric|gt:0',
				'course_tuition_fees.*.session_start_date' => 'required',
				'course_tuition_fees.*.session_end_date' => 'required',
			],
			[
				'faculty_id.required' => 'Faculty cannot be empty',
				'name.required' => 'Course name cannot be empty',
				'short_name.required' => 'Course code cannot be empty',
				'course_type_id.required' => 'Course type cannot be empty',
				'course_tuition_fees.*.tuition_fees.numeric' => 'Tuition fees only accept positive number',
				'course_tuition_fees.*.tuition_fees.gt' => 'Tuition fees must be greater than 0',
				'course_tuition_fees.*.session_start_date.required' => 'Session start date cannot be empty',
				'course_tuition_fees.*.session_end_date.required' => 'Session end date cannot be empty',
				'course_tuition_fees.*.tuition_fees.required' => 'Tuition fees cannot be empty',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

		

			$course = model('UniCourse')::find($req->id);
			if ($course) {

				$course->update([
					'uni_id' => $auth_uni->id,
					'course_type_id'=>$req->course_type_id,
					'faculty_id' => $req->faculty_id,
					'name' => $req->name,
					'short_name' => $req->short_name,
					'updated_by' => $auth_user->id,
					'updated_at' => $carbon->now()
				]);

				model('UniCourseTuitionFee')::where([
					'uni_id' => $auth_uni->id,
					'course_id' => $course->id,
				])->delete();

				foreach($req->course_tuition_fees as $item) {

					model('UniCourseTuitionFee')::create([
						'uni_id' => $auth_uni->id,
						'course_id' => $course->id,
						'session_start_date' => new Carbon($item['session_start_date']),
						'session_end_date' => new Carbon($item['session_end_date']),
						'tuition_fees' => $item['tuition_fees'],
						'updated_by' => $auth_user->id,
						'updated_at' => $carbon->now()
					]);
				}

				return res_msg('Course Tuition Fee updated successfully!');
			}

		} else if ($name == "update_course_tuition_fee_data_v3") {
			


			$validator = Validator::make($req->all(),[
				'course_id' => 'required',
				'tuition_fees' => 'required|numeric|gt:0',
				'session_start_date' => 'required',
				'session_end_date' => 'required',
			],
			[
				'course_id.required' => 'Course cannot be empty',
				'tuition_fees.numeric' => 'Tuition fees only accept positive number',
				'tuition_fees.gt' => 'Tuition fees must be greater than 0',
				'session_start_date.required' => 'Session start date cannot be empty',
				'session_end_date.required' => 'Session end date cannot be empty',
				'tuition_fees.required' => 'Tuition fees cannot be empty',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$uniCourseTuitionFee = model('UniCourseTuitionFee')::find($req->id);
			if ($uniCourseTuitionFee) {

				$uniCourseTuitionFee->update([
					'session_start_date' => new Carbon($req->session_start_date),
					'session_end_date' => new Carbon($req->session_end_date),
					'tuition_fees' => $req->tuition_fees,
					'updated_by' => $auth_user->id,
					'updated_at' => $carbon->now()
				]);

				$course = model('UniCourse')::with('faculty', 'course_type', 'course_tuition_fees')->find($req->course_id);

				return res_msg('Course tuition fee updated successfully!', 201, [
					'course' => $course
				]);
			} else {
				
				return res_msg('Course tuition fee not found!');
			}

		} else if ($name == "delete_course_tuition_fee_data") {

			$uniCourse = model('UniCourse')::find($req->id);
			$uniCourse->delete();

			model('UniCourseTuitionFee')::where([
				'uni_id' => $auth_uni->id,
				'course_id' => $uniCourse->id,
			])->delete();

			return res_msg('Course Tuition Fee deleted successfully!');

		} else if ($name == "delete_tuition_fee_data") {

			$UniCourseTuitionFee = model('UniCourseTuitionFee')::find($req->id);
			$UniCourseTuitionFee->delete();

			return res_msg('Course tuition fee deleted successfully!');

		} elseif($name=="multiple_uni_agent_student_excel_file_import"){

			$validator = Validator::make($req->all(), [
				'file' => 'required|mimes:xlsx'
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}


			$file = $req->file('file');

			$uni_agent_student_import = new \App\Imports\UniUclanAgentStudentImport;

			$uni_agent_student_import->import($file);

			$imported_list = $uni_agent_student_import->getImportedRows();

			return res_msg('Agent student Excel file imported successfully!', 201, [
				'success' => true,
				'imported_list' => $imported_list,
			]);

		}elseif($name=="mulitiple_uni_agent_student_store"){

			//info($req->all());
			$validator = Validator::make($req->all(), [
				'agent_students'=> 'required|array',
				'agent_students.*.agent_banner_code' => 'required',
				'agent_students.*.uni_ref_no' => 'required',
				'agent_students.*.first_name' => 'required',
				'agent_students.*.last_name' => 'required',
				//'agent_students.*.dob' => 'required|date',
				//'agent_students.*.country_id' => 'required',
				//'agent_students.*.subject' => 'required',
				//'agent_students.*.course_level' => 'required',
				'agent_students.*.intake_month' => 'required',
				'agent_students.*.intake_year' => 'required',
				//'agent_students.*.intake_id' => 'required',
				//'agent_students.*.tuition_fee' => 'required',
				//'agent_students.*.funding_source' => 'required|string',
			], [
				'agent_students.*.agent_banner_code.required' => 'Please fill the banner code field.',
				'agent_students.*.uni_ref_no.required' => 'Please fill the uni ref no field.',
				'agent_students.*.first_name.required' => 'Please fill the first name field.',
				'agent_students.*.last_name.required' => 'Please fill the last name field.',
				//'agent_students.*.dob.required' => 'Please fill the dob field.',
				//'agent_students.*.country_id.required' => 'Please fill the country_id field.',
				//'agent_students.*.subject.required' => 'Please fill the subject field.',
				//'agent_students.*.course_level.required' => 'Please enter course_level number.',
				'agent_students.*.intake_month.required' => 'intake month Not match or empty.',
				'agent_students.*.intake_year.required' => 'intake year Not match or empty.',
				//'agent_students.*.tuition_fee.required' => 'Please fill the tuition_fee field.',
			]);

			if($validator->fails()){
				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$insert_data = [];
			$now=$carbon->now()->toDateTimeString();

			$status = model('Status')::where(
				'code', 'as_submission_submitted'
			)->first();

			$agents=$auth_uni->agent_companies()->get();
			$as_lists=model('AgentStudentList')::where([
				'intake_id' => $req->intake_id
			])->get();

			$act_logs=[];

			$as_list_ids = [];

			$intake=model('UniversityIntake')::find($req->intake_id);

			foreach($req->agent_students as $item){

				$intake_month=\Carbon\Carbon::createFromFormat(
					'Y-m-d',
					$item['intake_year'].'-'.$item['intake_month'].'-01'
				)->toDateTimeString();

				$agentCompany=$agents->where('agent_code', $item['agent_banner_code'])->first();

				$AgentStudentList=$as_lists->where(
					'intake_id', $req->intake_id,
				)->where(
					'agent_company_id', $agentCompany->id
				)->first();

				if($AgentStudentList){

					array_push($act_logs,
						act_log([
						'code'=>'agent_student_list',
						'model'=> $AgentStudentList,
						'action'=>'Update',
						'subject'=> 'Students added to the list',
						'user'=>$auth_user,
						], TRUE)
					);

				}else{
					$AgentStudentList = model('AgentStudentList')::firstOrCreate([
						'intake_id' => $req->intake_id,
						'agent_company_id' => $agentCompany->id,
					], [
						'list_code' => gen_agent_student_list_code($agentCompany->id, $req->intake_id),
						'added_by' => $auth_user->id,
						'created_at' => $now
					]);

					array_push($act_logs,
						act_log([
							'code'=> 'agent_student_list',
							'model'=> $AgentStudentList,
							'action'=>'Add',
							'subject'=> 'List has been created',
							'user'=>$auth_user,
						], TRUE)
					);

				}

				array_push($as_list_ids, $AgentStudentList->id);

				if ($AgentStudentList->submitted_at == NULL) {
					$agentStudent = model('AgentStudent')::where('list_id', $AgentStudentList->id);
					$agentStudent->delete();

					$AgentStudentList->update([
						'submitted_at' => $now
					]);
				}

				$funding_source=empty($item['funding_source'])?'Self Funded':$item['funding_source'];

				$student_info = model('AgentStudent')::create([
					'agent_code' => $item['agent_banner_code'],
					'uni_ref_no' => $item['uni_ref_no'],
					'first_name' => $item['first_name'],
					'last_name' => $item['last_name'],
					'dob' => empty($item['dob'])?NULL:new Carbon($item['dob']),
					'funding_source'=>$funding_source,
					'country_id' => empty($item['country_id'])?NULL:$item['country_id'],
					'subject' => empty($item['subject'])?NULL:$item['subject'],
					'course_level_id' => $item['course_level_id'],
					'tuition_fee' => empty($item['tuition_fee'])?0.00:$item['tuition_fee'],
					'domicile' => $item['domicile'],
					'intake_id' => $req->intake_id,
					'intake_month'=> $intake_month,
					//'intake_year' => $item['intake_year'],
					'submission_status_id' => $status->id,
					'added_by' => $auth_user->id,
					'agent_company_id' => $agentCompany->id,
					'list_id'=> $AgentStudentList->id,
					'created_at' => $now
				]);

				// $duplicate_agent_students=model('AgentStudent')::where([
				// 	'uni_ref_no'=>$student_info->uni_ref_no,
				// 	['agent_company_id', '!=', $agentCompany->id]
				// ])->whereMonth(
				// 	'intake_month', $item['intake_month']
				// )->whereYear(
				// 	'intake_month', $item['intake_year']
				// )->get();
				$duplicate_agent_students=model('AgentStudent')::where([
					'uni_ref_no'=>$student_info->uni_ref_no,
					'intake_id'=>$req->intake_id,
					['agent_company_id', '!=', $agentCompany->id]
				])->get();

				$agent_tagged_status=get_status('agent_tagged_status_dispute');

				foreach($duplicate_agent_students as $agent_student){

					\DB::table('as_duplicate_entries')->insert([
						[
							'uni_id'=>$auth_uni->id,
							'agent_company_id'=>$student_info->agent_company_id,
							'intake_id'=>$student_info->intake_id,
							'uni_ref_no'=>$student_info->uni_ref_no,
							'source_as_id'=>$student_info->id,
							'duplicate_as_id'=>$agent_student->id
						]/* , [
							'uni_id'=>$auth_uni->id,
							'agent_company_id'=>$agent_student->agent_company_id,
							'source_as_id'=>$agent_student->id,
							'duplicate_as_id'=>$student_info->id
						] */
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
								$auth_uni, 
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
							$auth_uni, 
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

			}

			//End of agent_students foreach

			model('ActivityLog')::insert($act_logs);

			$as_lists = model('AgentStudentList')::with('agent_students', 'agent_company')->whereIn('id', $as_list_ids)->get();

			foreach($as_lists as $as_list) {
				foreach($as_list->agent_students as $student) {
					
					$uclan_comm=\App\Helpers\ProcessUclanCommission::init(
						$auth_uni, $as_list->agent_company
					);

					$uclan_comm->setAgentStudent($student);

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
			}

			return res_msg('Student Lists Successfully Uploaded!');

		} else if($name=="update_student_batch_check_value"){

			$agentStudent = model('AgentStudent')::find($req->id);
			$agentStudent->batch_checked = $agentStudent->batch_checked == 1 ? 0 : 1;
			$agentStudent->save();

			return res_msg('Student batch checked value updated Successfully!');

		} else if($name=="update_all_student_batch_check_value"){
			
			$agentStudents=model('AgentStudent')::where([
				'list_id' => $req->list_id,
			])->whereNotNull('agent_tagged_status')
			->whereNotNull('student_enrollment_status');

			if ($req->country_id) {
				$agentStudents->where('country_id', $req->country_id);
			}

			if ($req->intake_id) {
				$agentStudents->where('intake_id', $req->intake_id);
			}

			if ($req->course_level_id) {
				$agentStudents->where('course_level_id', $req->course_level_id);
			}

			if ($req->submission_status_id) {
				$agentStudents->where('submission_status_id', $req->submission_status_id);
			}

			if ($req->uni_ref_no) {
				$agentStudents->where('uni_ref_no', $req->uni_ref_no);
			}

			if ($req->funding_source) {
				$agentStudents->where('funding_source', $req->funding_source);
			}

			if ($req->first_name) {
				$agentStudents->where('first_name', 'like', "{$req->first_name}%")
					->orwhere('last_name', 'like', "{$req->first_name}%");
			}

			if ($req->last_name) {
				$agentStudents->where('last_name', 'like', "{$req->last_name}%");
			}
			
			$agent_tagged_status = get_status('agent_tagged_status_confirmed');
			$agent_not_tagged_status = get_status('agent_tagged_status_not_tagged');

			if ($req->status == 'tagged') {
				$agentStudents->where('agent_tagged_status', $agent_tagged_status->id);
			}

			if ($req->status == 'not_tagged') {
				$agentStudents->where('agent_tagged_status', $agent_not_tagged_status->id);
			}

			if ($req->verification_status == 'verified') {
				$agentStudents->whereNotNull('verified_at');
			}

			if ($req->verification_status == 'unverified') {
				$agentStudents->whereNull('verified_at');
			}

			if ($req->batch_all == 'true') {
	
				$agentStudents->update([
					'batch_checked' => 1
				]);

				return res_msg('Student batch checked value updated Successfully!');

			} else {

				$agentStudents->update([
					'batch_checked' => 0
				]);

				return res_msg('Student batch unchecked value updated Successfully!');
			}

		} else if($name=="update_all_student_batch_check_value_for_finance_office"){

			$io_status_completed = model('Status')::where('code', 'student_io_status_completed')->first();

			$agentStudents=model('AgentStudent')::where([
				'list_id' => $req->list_id,
				'io_status' => $io_status_completed->id
			])->whereNotNull('payment_status');

			if ($req->country_id) {
				$agentStudents->where('country_id', $req->country_id);
			}

			if ($req->intake_id) {
				$agentStudents->where('intake_id', $req->intake_id);
			}

			if ($req->course_level_id) {
				$agentStudents->where('course_level_id', $req->course_level_id);
			}

			if ($req->submission_status_id) {
				$agentStudents->where('submission_status_id', $req->submission_status_id);
			}

			if ($req->payment_status) {
				$agentStudents->where('payment_status', $req->payment_status);
			}

			if ($req->finance_office_status) {
				$agentStudents->where('finance_office_status', $req->finance_office_status);
			}

			if ($req->uni_ref_no) {
				$agentStudents->where('uni_ref_no', $req->uni_ref_no);
			}

			if ($req->funding_source) {
				$agentStudents->where('funding_source', $req->funding_source);
			}

			if ($req->verification_status == 'verified') {
				$agentStudents->whereNotNull('verified_at');
			}

			if ($req->verification_status == 'unverified') {
				$agentStudents->whereNull('verified_at');
			}

			if ($req->first_name) {
				$agentStudents->where('first_name', 'like', "{$req->first_name}%")
					->orwhere('last_name', 'like', "{$req->first_name}%");
			}

			if ($req->last_name) {
				$agentStudents->where('last_name', 'like', "{$req->last_name}%");
			}


			if ($req->batch_all == 'true') {
				$agentStudents->update([
					'batch_checked' => 1
				]);

				return res_msg('Student batch checked value updated Successfully!');

			} else {
				$agentStudents->update([
					'batch_checked' => 0
				]);

				return res_msg('Student batch unchecked value updated Successfully!');
			}

		} else if($name=="check_students_agent_tagged_and_enrolled_status_approved"){

			$agent_tagged_status_dispute = get_status('agent_tagged_status_dispute');
			$agent_tagged_status_not_tagged = get_status('agent_tagged_status_not_tagged');

			$student_enroll_status_enrolled = get_status('student_enroll_status_enrolled');
			$student_enroll_status_started_online = get_status('student_enroll_status_started_online');


			$agentStudent = model('AgentStudent')::where([
				'list_id' => $req->list_id,
				'batch_checked' => 1
			])->whereIn('agent_tagged_status', [$agent_tagged_status_dispute->id, $agent_tagged_status_not_tagged->id])
			->exists();

			if ($agentStudent) {
				return res_msg('You make sure all student agent status and student status as green mark before approved io status!', 200, [
					'data'=> TRUE,
				]);
			}

			$agentStudent = model('AgentStudent')::where([
				'list_id' => $req->list_id,
				'batch_checked' => 1
			])->whereNotIn('student_enrollment_status', [$student_enroll_status_enrolled->id, $student_enroll_status_started_online->id])
			->exists();

			if ($agentStudent) {
				return res_msg('You make sure all student agent status and student status as green mark before approved io status!', 200, [
					'data'=> TRUE,
				]);
			}


			return res_msg('Data Not found.', 200, [
				'data'=> FALSE,
			]);

		} else if($name=="check_students_payment_status_approved"){

			$student_payment_status_above_50_percent = get_status('student_payment_status_above_50_percent');
			$student_payment_status_full_paid = get_status('student_payment_status_full_paid');

			$agentStudent = model('AgentStudent')::where([
				'list_id' => $req->list_id,
				'batch_checked' => 1
			])->whereNotIn('payment_status', [$student_payment_status_above_50_percent->id, $student_payment_status_full_paid->id])
			->exists();

			if ($agentStudent) {
				return res_msg('You make sure all student payment status as Full Payment or >= 50% Payment before approved fo status!', 200, [
					'data'=> TRUE,
				]);
			}

			return res_msg('Data Not found.', 200, [
				'data'=> FALSE,
			]);

		} else if($name=="update_selected_student_io_status"){

			$agentStudents = model('AgentStudent')::where([
				'list_id' => $req->list_id,
				'batch_checked' => 1
			])->get();

			foreach($agentStudents as $student) {

				$data = model('AgentStudent')::find($student->id);
				$data->io_status = $req->io_status;
				$data->batch_checked = 0;
				$data->update();

				$subject = '';
				$status = model('Status')::find($req->io_status);
				if ($req->swal_input) {
					$subject = "International Office updated on Uni Ref No: $req->uni_ref_no IO Status to $status->name with remarks: $req->swal_input";
				} else {
					$subject = "International Office updated on Uni Ref No: $req->uni_ref_no IO Status to $status->name";
				}

				act_log([
					'code'=>'student_io_status_update',
					'model'=>$data,
					'action'=>'Update',
					'value'=> $req->code,
					'subject'=> $subject,
					'user'=>$auth_user,
				]);

				model('StatusRemarks')::updateOrCreate([
					'agent_student_id' => $student->id,
					'remarks_type' => 'io_status',
					'stages' => 'IO',
				],[
					'agent_student_list_id' => $req->list_id,
					'status_id' => $req->io_status,
					'remarks' => $req->swal_input,
					'added_by' => $auth_user->id,
					'added_at' => $carbon->now(),
				]);
			}

			return res_msg('Selected Students IO status update Successfully!');

		} else if($name=="update_selected_student_fo_status"){

			$agentStudents = model('AgentStudent')::where([
				'list_id' => $req->list_id,
				'batch_checked' => 1
			])->get();

			foreach($agentStudents as $student) {

				$data = model('AgentStudent')::find($student->id);
				$data->finance_office_status = $req->fo_status;
				$data->batch_checked = 0;
				$data->update();

				$subject = '';
				$status = model('Status')::find($req->fo_status);
				if ($req->swal_input) {
					$subject = "Finance Office updated on Uni Ref No: $req->uni_ref_no FO Status to $status->name with remarks: $req->swal_input";
				} else {
					$subject = "Finance Office updated on Uni Ref No: $req->uni_ref_no FO Status to $status->name";
				}

				act_log([
					'code'=>'student_fo_status_update',
					'model'=>$data,
					'action'=>'Update',
					'value'=> $req->code,
					'subject'=> $subject,
					'user'=>$auth_user,
				]);

				model('StatusRemarks')::updateOrCreate([
					'agent_student_id' => $student->id,
					'remarks_type' => 'fo_status',
					'stages' => 'IO',
				],[
					'agent_student_list_id' => $req->list_id,
					'status_id' => $req->fo_status,
					'remarks' => $req->swal_input,
					'added_by' => $auth_user->id,
					'added_at' => $carbon->now(),
				]);
			}

			return res_msg('Selected Students FO status update Successfully!');

		} else if($name=="update_agent_student_list_po_number"){

			$agentStudentList = model('AgentStudentList')::find($req->list_id);
			$agentStudentList->po_number = $req->po_number;
			$agentStudentList->po_added_by = $auth_user->id;
			$agentStudentList->po_added_at = $carbon->now();
			$agentStudentList->save();

			return res_msg('PO number has been saved Successfully!');

		} else if($name == "agent_student_agent_tagged_from_dispute_list"){

			$agent_tagged_dr_status = get_status('student_io_status_tagged_dr');
			$agent_not_tagged_status = get_status('agent_tagged_status_not_tagged');
			$io_status_declined = get_status('student_io_status_declined');
			
			$institute_ids = [];
			$not_tagged_student_ids = [];
			
			foreach($req->group_students as $item) {
				$student = model('AgentStudent')::with('agent_company')->where('id', $item['id'])->first();
			
				array_push($institute_ids, $student->agent_company_id);
				
				if ($student->id != $req->id) {
					array_push($not_tagged_student_ids, $student->id);
			
					if ($student) {
						$student->agent_tagged_status = $agent_not_tagged_status->id;
						$student->io_status = $io_status_declined->id;
						$student->save();
					}
				
					$rejctedAgentStudent = model('AgentStudent')::with('list_info', 'intake')->find($item['id']);
			
					$subject = "To resolve dispute this student rejected from intake {$rejctedAgentStudent->intake->name} and list code {$rejctedAgentStudent->list_info->list_code}";
					
					act_log([
						'code'=>'agent_student_status_update',
						'model'=>$rejctedAgentStudent,
						'action'=>'Dispute',
						'subject'=> $subject,
						'user'=>$auth_user,
					]);
				}
			}
			
			$agentStudent = model('AgentStudent')::with('agent_company')->find($req->id);
			$agentStudent->duplicate_exists = 0;
			$agentStudent->agent_tagged_status = $agent_tagged_dr_status->id;
			$agentStudent->update();
			
			$notTaggedStudent = model('AgentStudent')::with('agent_company')->whereIn('id', $not_tagged_student_ids)->first();
			
			model('AsDuplicateEntry')::where([
				'uni_ref_no' => $agentStudent->uni_ref_no,
				'intake_id' => $agentStudent->intake_id,
				// 'duplicate_as_id' => $req->id,
			])
			->update([
				'resolved_as_id' => $req->id,
				'resolved_by_id' => $auth_user->id,
				'dispute_resolved_at' => now(),
				'updated_at' => now()
			]);
			
			act_log([
				'code'=>'agent_student_status_update',
				'model'=>$agentStudent,
				'action'=>'Dispute',
				'subject'=> 'Agent student tagged from dispute list',
				'user'=>$auth_user,
			]);
			
			foreach($req->group_students as $item) {
				model('StatusRemarks')::updateOrCreate([
					'agent_student_id' => $item['id'],
					'remarks_type' => 'agent',
					'stages' => 'IO',
				],[
					'agent_student_list_id' => $req->list_id,
					'status_id' => $agent_tagged_dr_status->id,
					'remarks' => $req->swal_input,
					'added_by' => $auth_user->id,
					'added_at' => $carbon->now(),
				]);
			}
			
			
			$agent_users_model =model('User')::where([
				'active'=>1,
				// 'institute_id'=>cn($as_list, 'agent_company_id', NULL),
				'user_type'=>'agent'
			])->whereIn('institute_id', $institute_ids);
			// ])->whereIn('institute_id', [$agentStudent->agent_company->id, $notTaggedStudent->agent_company->id]);
			
			$agent_users_ids = $agent_users_model->pluck('id');
			
			$agent_users_ids->push($agentStudent->agent_company->account_manager_id);
			$agent_users_ids->push($notTaggedStudent->agent_company->account_manager_id);
			
			$users = model('User')::whereIn('id', $agent_users_ids)->get();
			
			$mail_view=new \App\Mail\Uclan\DisputeResolveEmail($auth_uni, $agentStudent, $notTaggedStudent);
			
			// $mail_from='newsletter@samsglobal.co.uk';
			$subject= "Dispute Resolve of student ID {$agentStudent->uni_ref_no}";
			
			$html_body=$mail_view->with([
				'time'=>now()->toDateTimeString()
			])->render();
			
			foreach($users as $user) {
			
				try{
			
					$mail=new \App\Helpers\SendMailViaDbConfig($auth_uni, $subject);
			
					$mail->setBody(
						$html_body
					)->setRecipient(
						$user->email
					)->send();
			
				}catch(\Exception $ex){					
					return res_msg($ex->getMessage(), 403);					
				}
			}
			
			return res_msg('Student Tagged Successfully!');

		}elseif($name=="remove_and_reupload_bulk_v_data"){

			$v=validate_ajax([
				'bi_log_id'=>'nullable|exists:batch_import_logs,id',
				'intake_id'=>'required'
			]);

			if($v->error) return $v->msg;

			$intake=model('UniversityIntake')::where([
				'id'=>$req->intake_id,
				'uni_id'=>$auth_uni->id
			])->first();

			$bi_log=model('BatchImportLog')::find($req->bi_log_id);

			if(empty($intake)){
				return res_msg('Invalid intake argument', 403);
			}

			$upload_bulk_student=get_status('upload_bulk_student');
			$bulk_student_verified=get_status('bulk_student_verified');

			/* if($intake->bulk_verification_status_id==$bulk_student_verified->id){
				return res_msg('Sorry verified bulk student data can\'t be delete.', 403);
			} */

			$qb=model('BulkAgentStudent')::where([
				'bulk_intake_id'=>$intake->id
			]);

			if($bi_log){
				$qb->where('import_log_id', $bi_log->id);
				$bi_log->delete();
			}

			$qb->delete();
			
			$intake->bulk_verification_status_id=$upload_bulk_student->id;
			$intake->save();

			return res_msg('Recent imported bulk student data removed successfully!.');

		}elseif($name=="mulitiple_agent_file_upload"){

			$validator = Validator::make($req->all(), [
				'file' => 'required|mimes:xlsx',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$file = $req->file('file');

			// Excel::import(new AgentCompaniesImport, $file);
			$agentCompanies = new \App\Imports\AgentCompaniesImport;

			$agentCompanies->import($file);

			// info($agentCompanies->getImportedRows());

			return res_msg('Excel file imported successfully!', 201, [
				'imported_list' => $agentCompanies->getImportedRows(),
			]);

		}elseif($name=="add_agency"){

			$validator = Validator::make($req->all(), [
				'agents' => 'required|array',
				//'agents.*.country_id' => 'required',
				'agents.*.agent_code' => 'required',
				//'agents.*.name' => 'required',
				//'agents.*.email' => 'required|email|unique:users,email',
				//'agents.*.email' => 'required|email|unique:agent_companies,email',
				//'agents.*.contact_person' => 'required',
				//'agents.*.contact_number' => 'required|numeric',
				//'agents.*.contact_email' => 'required|email',
			], [
				'agents.*.country_id.required' => 'Please select country from dropdown.',
				// 'agents.*.territory_id.required' => 'Please select territory from dropdown.',
				'agents.*.agent_code.required' => 'Please fill the agent banner field.',
				'agents.*.name.required' => 'Please fill the name field.',
				'agents.*.email.required' => 'Please fill the email field.',
				// 'agents.*.agreement_expiry.required' => 'Please fill the agreement expiry date.',
				//'agents.*.agent_mobile.required' => 'Please fill the agent mobile field.',
				'agents.*.contact_person.required' => 'Please fill the contact person field.',
				'agents.*.contact_number.required' => 'Please fill the contact number field.',
				//'agents.*.agent_mobile.numeric' => 'Please enter valid phone number.',
				'agents.*.contact_number.numeric' => 'Please enter valid phone number.',
				'agents.*.contact_email.required' => 'Please enter key contact email address.',
				'agents.*.contact_email.email' => 'Please enter key a valid contact email address.',
				'agents.*.email.unique'=>'Found duplicate email address in submitted form.'
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}
			
			$agent_company_ids = [];

			$total_rows_save = 0;
			foreach ($req->agents as $agent) {

				/* $agent_email_match = model('AgentCompany')::where('email', $agent['email'])->first(); */
					
				//if(empty($agent_email_match)){
					++$total_rows_save;
					// $country = model('Country')::find($agent['country_id']);
					$regionalCountry = model('RegionsCountry')::where([
						'country_id' => $agent['country_id'],
						'uni_id' => $auth_uni->id,
					])->first();

					$supervisor ='';
					if($regionalCountry){
						$supervisor = model('RegionalSupervisorSetting')::where('region_id', $regionalCountry->region_id)->first();
					}

					$status = model('Status')::where('code', 'uni_agent_status_pending')->first();

					$agentAccountManager = model('AgentAccountManager')::where('uni_id', $auth_uni->id)->first();

					$regionalCountry = model('RegionsCountry')::where('country_id', $agent['country_id'])->first();

					if(empty($agent['agreement_expiry'])){
						$agreement_expiry=NULL;
					}else{
						$agreement_expiry=parse_excel_date($agent['agreement_expiry']);
					}

					$agent_company = model('AgentCompany')::create([
						'country_id' => $agent['country_id'],
						'territory_id' => $agent['territory_id'],
						'region_id' => !empty($regionalCountry) ? $regionalCountry->region_id : NULL,
						'supervisor_id' => $supervisor ? $supervisor->id : NULL,
						'account_manager_id' => $agentAccountManager ? $agentAccountManager->id : NULL,
						'name' => empty($agent['name'])?NULL:$agent['name'],
						'email' => empty($agent['email'])?NULL:$agent['email'],
						// 'agent_mobile_country_id' => $country->calling_code,
						'agreement_expiry'=>$agreement_expiry,
						'agent_mobile_country_id'=>empty($agent['country_id'])?NULL:$agent['country_id'],
						//'agent_mobile' => $agent['agent_mobile'],
						'contact_person' => empty($agent['contact_person'])?NULL:$agent['contact_person'],
						'contact_number_country_id' =>empty($agent['country_id'])?NULL:$agent['country_id'],
						'contact_email' => empty($agent['contact_email'])?NULL:$agent['contact_email'],
						'contact_number' =>empty($agent['contact_number'])?NULL:$agent['contact_number'],
						'uni_status_id' => $status->id,
						'created_at' => $carbon->now()
					]);

					model('AgentOffice')::create([
						'agent_company_id' => $agent_company->id,
						'country_id' => empty($agent['country_id'])?NULL:$agent['country_id'],
						'added_by' => $auth_user->id,
						'created_at' => $carbon->now()
					]);

					if(empty($agent['agent_code'])){
						$agent_company->agent_code = gen_agent_code($auth_uni->id, $agent_company->id);
					}else{

						$agent_code_exists=model('AgentCompany')::where('agent_code', $agent['agent_code'])->exists();

						if($agent_code_exists){
							$agent_company->agent_code = gen_agent_code($auth_uni->id, $agent_company->id);
						}else $agent_company->agent_code=$agent['agent_code'];

					}
					
					$agent_company->save();
					array_push($agent_company_ids, $agent_company->id);
				//}
			}
			
			$auth_uni->agent_companies()->attach($agent_company_ids);

			/* act_log([
				'code'=>'agent_added',
				'model'=>$agent_company,
				'action'=>'Add',
				'subject'=> $total_rows_save.' Agents added successfully!.',
				'user'=>$auth_user,
			]); */

			return res_msg($total_rows_save.' Agents added successfully!');

		}elseif($name == "io_student_status_update"){
			$validator = Validator::make($req->all(), [
				'id' => 'required',
				'io_status' => 'required',
				'code' => 'required',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$data = model('AgentStudent')::find($req->id);
			$data->io_status=$req->io_status;
			$data->update();

			$subject = '';
			$status = model('Status')::find($req->io_status);
			if ($req->swal_input) {
				$subject = "International Office updated on Uni Ref No: $req->uni_ref_no IO Status to $status->name with remarks: $req->swal_input";
			} else {
				$subject = "International Office updated on Uni Ref No: $req->uni_ref_no IO Status to $status->name";
			}

			act_log([
				'code'=>'student_io_status_update',
				'model'=>$data,
				'action'=>'Update',
				'value'=> $req->code,
				'subject'=> $subject,
				'user'=>$auth_user,
			]);

			model('StatusRemarks')::updateOrCreate([
				'agent_student_id' => $req->id,
				'remarks_type' => 'io_status',
				'stages' => 'IO',
			],[
				'agent_student_list_id' => $req->list_id,
				'status_id' => $req->io_status,
				'remarks' => $req->swal_input,
				'added_by' => $auth_user->id,
				'added_at' => $carbon->now(),
			]);

			return res_msg('Agent status update Successfully!');

		} else if ($name == "add_role_permit") {

			$validator = Validator::make($req->all(), [
				// 'permit_id' => 'required',
				// 'role_id' => 'required',
				'role_name' => 'required',
				'role_code' => 'required',
				'user_type_id' => 'required',
				'permit_ids' => 'required|array',
			], [
				'role_name.required' => 'Please fill the role name field',
				'role_code.required' => 'Please fill the role code field',
				'user_type_id.required' => 'Please select user type from user type dropdown',
				'permit_ids.required' => 'Please select permit from permit dropdown',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			DB::beginTransaction();

			$role_code=\Illuminate\Support\Str::snake($req->role_name);

			$role_code_exists=model('Role')::where([
				'role_type'=>'global',
				'role_code'=>$role_code
			])->exists();

			if($role_code_exists){
				return res_msg('This role already exists', 403);
			}

			try {
				$role = model('Role')::create([
					'user_type_id'=>$req->user_type_id,
					'role_name'=>$req->role_name,
					'role_code'=>$role_code,
					// 'added_by' => $auth_user->id,
					'created_at' => $carbon->now()
				]);
	
				foreach ($req->permit_ids as $permit_id) {
					model('RolePermit')::create([
						'permit_id' => $permit_id,
						'role_id' => $role->id,
						// 'added_by' => $auth_user->id,
						'created_at' => $carbon->now()
					]);
				}

				DB::commit();

			} catch (\Throwable $th) {
				DB::rollback();
				throw $th;
			}
			

			return res_msg('Role permit created successfully!');

		}elseif($name=="add_edit_role"){

			$validator = Validator::make($req->all(), [
				'role_name' => 'required',
				'permit_ids' => 'required|array',
			], [
				'role_name.required' => 'Please fill the role name field',
				'permit_ids.required' => 'Please select permit from permit dropdown',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$global_role_exists=model('Role')::where([
				'role_type'=>'global',
				'role_name'=>$req->role_name
			])->exists();

			if($global_role_exists){
				return res_msg('This role already exists', 403);
			}

			if($req->id){
				$role=model('Role')::find($req->id);
				$role->created_at=$carbon->now();
				model('RolePermit')::where('role_id', $req->id)->delete();
				$msg="Access role updated successfully!.";
			}else{

				$role=new \App\Models\Role;
				//$role->added_by=$auth_user->id;
				$role->updated_at=$carbon->now();
				$msg="Access role created successfully!.";

			}
			
			$role->fill($req->only(
				'role_name'
			));

			$role->user_type_id = get_status('user_type_university')->id;
			$role->uni_id = $auth_uni->id;
			$role->role_code = $req->role_code;
			$role->save();

			if (empty($req->role_code)) {
				$role->role_code = 'uni_role_'.$role->id;
				$role->save();
			}

			$role_permit_data=[];

			foreach($req->permit_ids as $permit_id){

				array_push($role_permit_data, [
					'permit_id' => $permit_id,
					'role_id' => $role->id,
					'created_at' => $carbon->now()
				]);

			}

			model('RolePermit')::insert($role_permit_data);

			return res_msg($msg);

		}elseif($name=="clear_all_gateway_data"){


			if(!$req->password || !\Hash::check($req->password, $auth_user->password)){

				return res_msg('Invalid password, Please insert correct login password.', 403);

			}

			$is_super_or_system_admin=\DB::table('user_roles')->join(
				'roles', 'user_roles.role_id', '=', 'roles.id'
			)->where([
				'user_roles.user_id'=>$auth_user->id
			])->whereIn(
				'roles.role_code', ['super_admin', 'system_admin']
			)->exists();

			if($is_super_or_system_admin){

				$tables_to_clear=[
					'activity_logs',
					'agent_account_managers',
					'agent_account_manager_countries',
					'agent_agreement_histories',
					'agent_banks',
					'agent_companies',
					'agent_company_profiles',
					'agent_invitations',
					'agent_offices',
					'agent_remarks',
					'agent_students',
					'agent_student_lists',
					'agent_student_list_visitors',
					'as_duplicate_entries',
					'bank_account_informations',
					'batch_import_logs',
					'bulk_agent_students',
					'invoices',
					'invoice_details',
					'invoice_statuses',
					'marketing_suite_email_logs',
					'marketing_suite_email_receivers',
					'notifications',
					'password_resets',
					'problem_areas',
					'recruitment_markets',
					'status_remarks',
					'student_list_requests',
					'student_list_request_comments',
					'student_remarks',
					'student_requirements',
					'tasks',
					'task_remarks',
					'task_users',
					'ticketings',
					'ticketing_tags',
					't_tags',
					'uni_agent_company',
					'uni_dashboard_default_intakes',
					'uni_intakes'
				];

				foreach($tables_to_clear as $table){
					\DB::table($table)->truncate();
				}

				return res_msg('All existing data has been cleared successfully!');

			}else{

				return res_msg('You are not authorized to perform this action.', 403);

			}

		}elseif($name=="reset_all_gateway_data"){

			if(!$req->password || !\Hash::check($req->password, $auth_user->password)){

				return res_msg('Invalid password, Please insert correct login password.', 403);

			}

			$is_super_or_system_admin=\DB::table('user_roles')->join(
				'roles', 'user_roles.role_id', '=', 'roles.id'
			)->where([
				'user_roles.user_id'=>$auth_user->id
			])->whereIn(
				'roles.role_code', ['super_admin', 'system_admin']
			)->exists();

			if($is_super_or_system_admin){

				$path="private/reset_data_for_company_{$auth_uni->id}.sql";

				$sql_file_exists=\Storage::disk('local')->exists($path);

				if($sql_file_exists){

					$sql=\Storage::disk('local')->get($path);
					\DB::unprepared($sql);
					return res_msg('Dummy data has been imported successfully!');

				}else{
					return res_msg('Found no default data to reset.', 403);
				}				

			}else{

				return res_msg('You are not authorized to perform this action.', 403);

			}

		} else if ($name == "add_university_intake") {

			$validator = Validator::make($req->all(), [
				'name' => 'required',
				'start_date' => 'required',
				'end_date' => 'required',
				'status' => 'required',
				'year' => 'required',
				'month' => 'required',
				'academic_year_id' => 'required',
			], [
				'name.required' => 'Please fill the name field.',
				'start_date.required' => 'Please select end date from date picker',
				'end_date.required' => 'Please select end date from date picker',
				'status.required' => 'Please select status',
				'year.required' => 'Please select year',
				'month.required' => 'Please select month',
				'academic_year_id.required' => 'Please select academic year',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$bv_status = model('Status')::where(['active' => 1, 'code' => 'upload_bulk_student'])->first();

			$customIntakeMonth = strtotime($req->month.'/20/'.$req->year);

			$university_intake = model('UniversityIntake')::create([
				'uni_id' => $auth_user->institute_id,
				'name' => $req->name,
				'status' => $req->status ? $req->status : 1,
				'bulk_verification_status_id' => $bv_status->id,
				'intake_month' => new Carbon($customIntakeMonth),
				'start_date' => new Carbon($req->start_date),
				'end_date' => new Carbon($req->end_date),
				'academic_year_id' => $req->academic_year_id,
				'created_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			act_log([
				'code'=>'uni_intake',
				'model'=>$university_intake,
				'action'=>'Add',
				'subject'=> "University intake created successfully",
				'user'=>$auth_user,
			]);

			return res_msg('University intake created successfully!');
		} else if ($name == "update_university_intake") {

			$validator = Validator::make($req->all(), [
				'name' => 'required',
				'start_date' => 'required',
				'end_date' => 'required',
				'status' => 'required',
				'year' => 'required',
				'month' => 'required',
				'academic_year_id' => 'required',
			], [
				'name.required' => 'Please fill the name field.',
				'start_date.required' => 'Please select end date from date picker',
				'end_date.required' => 'Please select end date from date picker',
				'status.required' => 'Please select status',
				'year.required' => 'Please select year',
				'month.required' => 'Please select month',
				'academic_year_id.required' => 'Please select academic year',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}
			
			$UniversityIntake = model('UniversityIntake')::find($req->id);

			$customIntakeMonth = strtotime($req->month.'/20/'.$req->year);
			
			$UniversityIntake->update([
				'uni_id' => $auth_user->institute_id,
				'name' => $req->name,
				'status' => $req->status,
				'intake_month' => new Carbon($customIntakeMonth),
				'start_date' => new Carbon($req->start_date),
				'end_date' => new Carbon($req->end_date),
				'academic_year_id' => $req->academic_year_id,
				'created_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			act_log([
				'code'=>'uni_intake',
				'model'=>$UniversityIntake,
				'action'=>'Update',
				'subject'=> "University intake updated successfully",
				'user'=>$auth_user,
			]);

			return res_msg('University intake updated successfully!');
		} else if ($name == "delete_intake_data") {
			$list = model('UniversityIntake')::find($req->id)->delete();

			return res_msg('University intake data deleted successfully', 200, [
				'list' => $list
			]);
		}
		//  else if ($name == "intake_wise_bulk_agent_student_verify") {

		// 	$validator = Validator::make($req->all(), [
	    //         'intake_id' => 'required|exists:uni_intakes,id',
	    //     ]);

	    //     if ($validator->fails()) {

	    //         $errors = $validator->errors()->all();
	    //         return response(['msg' => $errors[0]], 422);
	    //     }
			
		// 	$agent_students = model('AgentStudent')::where([
		// 		'intake_id' => $req->intake_id,
		// 	])
		// 	->select('id', 'uni_ref_no', 'intake_id')
		// 	->get();

		// 	$bulkAgentStudent = model('BulkAgentStudent')::where([
		// 		'intake_id' => $req->intake_id,
		// 		'uni_id' => $auth_user->institute_id,
		// 	])
		// 	->whereNull('verified_at')
		// 	->get();

		// 	foreach($bulkAgentStudent as $bulk_student) {
		// 		$student_exist = $agent_students->where(
		// 			'intake_id', $bulk_student->intake_id
		// 		)->where('uni_ref_no', $bulk_student->uni_ref_no)
		// 		->first();

		// 		if ($student_exist) {
		// 			$student_exist->update([
		// 				'verified_at' => $carbon->now()
		// 			]);

		// 			\DB::table('bulk_agent_students')->where('id', $bulk_student->id)->update([
		// 				'duplicate_student_id' => $student_exist->id,
		// 				'verified_at' => $carbon->now()
		// 			]);
		// 		}

		// 	}
			
		// 	$universityIntake = model('UniversityIntake')::find($req->intake_id);
		// 	$status = model('Status')::where(['active' => 1, 'code' => 'bulk_student_verified'])->first();

		// 	$universityIntake->update([
		// 		// 'bulk_verification_status_id' => $req->status_id,
		// 		'bulk_verification_status_id' => $status->id,
		// 		'updated_by' => $auth_user->id,
		// 		'updated_at' => $carbon->now()
		// 	]);

		// 	act_log([
		// 		'code'=>'act_log_bulk_as_verified',
		// 		'model'=>$universityIntake,
		// 		'action'=>'Update',
		// 		'subject'=>"Intake bulk student verified",
		// 		'user'=>$auth_user
		// 	]);
			
		// 	return res_msg('Bulk agent student verfication done successfully!', 201);

		// }
		 elseif($name=="intake_email"){

			$intake_info=model('UniversityIntake')::find($req->intake_id);
			
			if(empty($intake_info)){
				return res_msg('Found no intake info.', 403);
			}
			

			$batchmail_api_token=config('postmark.server_api_token', NULL);
			$message_stream=config('postmark.message_stream', NULL);

			if(empty($message_stream)){
				return res_msg('Batch email message stream id is missing.', 403);
			}

			if(empty($batchmail_api_token)){
			  return res_msg('Batch email api credential is missing.', 403);
			}else{
			  $postmark_client=new \App\Helpers\Postmark\PostmarkClient($batchmail_api_token);
			}

			$uni=$auth_user->university;
			if(empty($uni)){
				return response(['msg' => 'Found no associated university.'], 403);
			}
			
			$mail_view=new \App\Mail\University\InkateEmail($uni, $intake_info, $auth_user);

			$mail_from='newsletter@samsglobal.co.uk';
			$subject= $mail_view->subject;
			$date_time=now()->toDateTimeString();
	  
			$test_email = config('postmark.batch_test_email');

			$agent_active_status = get_status('uni_agent_status_approved');
			$qb=model('AgentCompany')::where('uni_status_id', $agent_active_status->id);
			$qb->select('id', 'name', 'email');

			$mail_array=[];

			$marketingSuiteEmail = model('MarketingSuiteEmail')::where([
				'uni_id' => $auth_uni->id,
				'email_code' => 'intake_invitation',
				'type' => 'university',
				'email_type' => 'template',
			])->first();

			foreach($qb->cursor() as $key=>$row){
	  
				if($test_email===FALSE){
					$to_name=$row->name;
				  	$to_email=$row->email;
				}else{
				  	if($key > 1) continue;
				  	$to_name=$test_email;
				  	$to_email=$test_email;
	  
				}
	  
				$html_body=$mail_view->with([
				  'to_email'=>$to_email
				])->render();
	  
				array_push($mail_array, [
				  'To'=>$to_email,
				  'Subject'=>$subject,
				  'HtmlBody'=>$html_body,
				  'From'=>$mail_from,
				  'MessageStream'=>$message_stream
				]);
				
			
				$marketingSuiteEmail->update([
					'total_mail_sent' => $marketingSuiteEmail->total_mail_sent + 1
				]);
	  
			}

			$marketingSuiteEmail->update([
				'sent_at' => now()
			]);

			$collect_mail_array=collect($mail_array);

			foreach($collect_mail_array->chunk(400) as $chunk){
			  $postmark_client->sendEmailBatch($chunk->toArray());
			}

			act_log([
				'code'=>'uni_intake_batch_notification',
				'model'=>$auth_uni,
				'action'=>'General',
				'subject'=> $auth_user->name.' '.count($mail_array)." sent intake emails to agents",
				'user'=>$auth_user,
			]);

			return res_msg("Intake invitation sent to " .count($mail_array)." agents.");
		} else if($name=="update_advance_search_all_student_batch_check_value"){
			
			$qb=model('AgentStudent')::whereNotNull('agent_tagged_status')
			->whereNotNull('student_enrollment_status')->whereHas('intake')->whereNotNull('list_id');

			if ($req->country_id) {
				$qb->where('country_id', $req->country_id);
			}

			if ($req->intake_id) {
				$qb->where('intake_id', $req->intake_id);
			}

			if ($req->agency_name) {
				$agentCompany = model('AgentCompany')::where('name', 'like', "%$req->agency_name%")
				->orWhere('agent_code', $req->agency_name)->first();
				if ($agentCompany) {
					$qb->where('agent_company_id', $agentCompany->id);
				}
			}

			if ($req->list_code) {
				$agentStudentList = model('AgentStudentList')::where('list_code', $req->list_code)->first();
				if ($agentStudentList) {
					$qb->where('list_id', $agentStudentList->id);
				}
			}

			if ($req->course_level_id) {
				$qb->where('course_level_id', $req->course_level_id);
			}
			
			if ($req->agent_company_id) {
				$qb->where('agent_company_id', $req->agent_company_id);
			}

			if ($req->submission_status_id) {
				$qb->where('submission_status_id', $req->submission_status_id);
			}

			if ($req->agent_tagged_status) {
				$qb->where('agent_tagged_status', $req->agent_tagged_status);
			}

			if ($req->student_enrollment_status) {
				$qb->where('student_enrollment_status', $req->student_enrollment_status);
			}

			if ($req->io_status) {
				$qb->where('io_status', $req->io_status);
			}

			if ($req->uni_ref_no) {
				$qb->where('uni_ref_no', $req->uni_ref_no);
			}

			if ($req->funding_source) {
				$qb->where('funding_source', $req->funding_source);
			}

			if ($req->first_name) {
				$qb->where('first_name', 'like', "{$req->first_name}%")
					->orwhere('last_name', 'like', "{$req->first_name}%");
			}

			if ($req->last_name) {
				$qb->where('last_name', 'like', "{$req->last_name}%");
			}

			$agent_tagged_status = get_status('agent_tagged_status_confirmed');
			$agent_not_tagged_status = get_status('agent_tagged_status_not_tagged');

			if ($req->status == 'tagged') {
				$qb->where('agent_tagged_status', $agent_tagged_status->id);
			}

			if ($req->status == 'not_tagged') {
				$qb->where('agent_tagged_status', $agent_not_tagged_status->id);
			}

			if ($req->status == 'verified') {
				$qb->whereNotNull('verified_at');
			}

			if ($req->status == 'unverified') {
				$qb->whereNull('verified_at');
			}

			if ($req->verification_status == 'verified') {
				$qb->whereNotNull('verified_at');
			}

			if ($req->verification_status == 'unverified') {
				$qb->whereNull('verified_at');
			}

			if ($req->status == 'student_name') {
				$qb->orderBy('first_name', 'ASC');
			}

			if ($req->status == 'course_name') {
				$qb->orderBy('subject', 'ASC');
			}

			if ($req->status == 'student_name_desc') {
				$qb->orderBy('first_name', 'DESC');
			}

			if ($req->status == 'course_name_desc') {
				$qb->orderBy('subject', 'DESC');
			}

			if ($req->batch_all == 'true') {
	
				$qb->update([
					'batch_checked' => 1
				]);

				return res_msg('Student batch checked value updated Successfully!');

			} else {

				$qb->update([
					'batch_checked' => 0
				]);

				return res_msg('Student batch unchecked value updated Successfully!');
			}

		} else if($name=="advance_search_check_students_agent_tagged_and_enrolled_status_approved"){

			$agent_tagged_status_dispute = get_status('agent_tagged_status_dispute');
			$agent_tagged_status_not_tagged = get_status('agent_tagged_status_not_tagged');

			$student_enroll_status_enrolled = get_status('student_enroll_status_enrolled');
			$student_enroll_status_started_online = get_status('student_enroll_status_started_online');


			$agentStudent = model('AgentStudent')::where([
				'batch_checked' => 1
			])->whereIn('agent_tagged_status', [$agent_tagged_status_dispute->id, $agent_tagged_status_not_tagged->id])
			->exists();

			if ($agentStudent) {
				return res_msg('You make sure all student agent status and student status as green mark before approved io status!', 200, [
					'data'=> TRUE,
				]);
			}

			$agentStudent = model('AgentStudent')::where([
				'batch_checked' => 1
			])->whereNotIn('student_enrollment_status', [$student_enroll_status_enrolled->id, $student_enroll_status_started_online->id])
			->exists();

			if ($agentStudent) {
				return res_msg('You make sure all student agent status and student status as green mark before approved io status!', 200, [
					'data'=> TRUE,
				]);
			}


			return res_msg('Data Not found.', 200, [
				'data'=> FALSE,
			]);

		} else if($name=="update_advance_search_selected_student_io_status"){

			$agentStudents = model('AgentStudent')::where([
				'batch_checked' => 1
			]);

			$agentStudentCount = (clone $agentStudents)->count();
			$agentStudentsData = (clone $agentStudents)->get();

			foreach($agentStudentsData as $student) {

				$data = model('AgentStudent')::find($student->id);
				$data->io_status = $req->io_status;
				$data->batch_checked = 0;
				$data->update();

				$subject = '';
				$status = model('Status')::find($req->io_status);
				if ($req->swal_input) {
					$subject = "International Office updated on Uni Ref No: $req->uni_ref_no IO Status to $status->name with remarks: $req->swal_input";
				} else {
					$subject = "International Office updated on Uni Ref No: $req->uni_ref_no IO Status to $status->name";
				}

				act_log([
					'code'=>'student_io_status_update',
					'model'=>$data,
					'action'=>'Update',
					'value'=> $req->code,
					'subject'=> $subject,
					'user'=>$auth_user,
				]);

				model('StatusRemarks')::updateOrCreate([
					'agent_student_id' => $student->id,
					'remarks_type' => 'io_status',
					'stages' => 'IO',
				],[
					'agent_student_list_id' => $req->list_id,
					'status_id' => $req->io_status,
					'remarks' => $req->swal_input,
					'added_by' => $auth_user->id,
					'added_at' => $carbon->now(),
				]);
			}

			return res_msg("Selected $agentStudentCount Students IO status update Successfully!");

		} else if($name == "io_student_agent_tagged_status_update"){
			$validator = Validator::make($req->all(), [
				'id' => 'required',
				'agent_tagged_status' => 'required',
				'code' => 'required',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$agent_tagged_status_dispute = get_status('agent_tagged_status_dispute');
			$student_io_status_tagged_dr = get_status('student_io_status_tagged_dr');
			$agent_tagged_status_confirmed = get_status('agent_tagged_status_confirmed');

			$data = model('AgentStudent')::find($req->id);
			$data->agent_tagged_status = $req->agent_tagged_status;

			if ($agent_tagged_status_dispute->id == $req->agent_tagged_status) {
				$data->dispute_status = 1;
			}

			if ($student_io_status_tagged_dr->id == $req->agent_tagged_status) {
				if ($data->dispute_status > 0) {
					$data->dispute_status = 11;
				}
			}

			if ($agent_tagged_status_confirmed->id == $req->agent_tagged_status) {
				$agentStudentList=model('AgentStudentList')::where(
					'id', $req->list_id
				)->first();
	
				$agentStudentsCount = model('AgentStudent')::where([
						'agent_company_id' => $agentStudentList ? $agentStudentList->agent_company_id : NULL,
						'list_id' => $req->list_id,
						['commission_serial', '!=', 0],
					])->count();

				$data->commission_serial = $agentStudentsCount + 1;
			}

			$data->update();

			$subject = '';
			$status = model('Status')::find($req->agent_tagged_status);
			if ($req->swal_input) {
				$subject = "International Office updated on Uni Ref No: $req->uni_ref_no Agent Status to $status->name with remarks: $req->swal_input";
			} else {
				$subject = "International Office updated on Uni Ref No: $req->uni_ref_no Agent Status to $status->name";
			}

			act_log([
				'code'=>'agent_student_status_update',
				'model'=>$data,
				'action'=>'Update',
				'value'=> $req->code,
				// 'subject'=> 'Agent student status updated.',
				'subject'=> $subject,
				'user'=>$auth_user,
			]);

			model('StatusRemarks')::updateOrCreate([
				'agent_student_id' => $req->id,
				'remarks_type' => 'agent',
				'stages' => 'IO',
			],[
				'agent_student_list_id' => $req->list_id,
				'status_id' => $req->agent_tagged_status,
				'remarks' => $req->swal_input,
				'added_by' => $auth_user->id,
				'added_at' => $carbon->now(),
			]);

			return res_msg('Agent status updated Successfully!');

		} else if ($name == "enroll_student_status_update"){
			$validator = Validator::make($req->all(), [
				'id' => 'required',
				'student_enrollment_status' => 'required',
				'code' => 'required',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			// $started_online_status = get_status('student_enroll_status_enrolled');

			$data = model('AgentStudent')::find($req->id);
			$data->student_enrollment_status = $req->student_enrollment_status;
			if($req->code == "student_enroll_status_enrolled" || $req->code == "student_enroll_status_started_online"){
				// if (empty($req->swal_input)) {
				// 	return response(['msg' => 'student enrollment status date required'], 422);
				// }
				if (!empty($req->swal_input)) {
					// $data->student_date = $carbon->createFromFormat('Y-m-d', $req->swal_input);

					model('StatusRemarks')::updateOrCreate([
						'agent_student_id' => $req->id,
						'remarks_type' => 'student',
						'stages' => 'IO',
					],[
						'agent_student_list_id' => $req->list_id,
						'status_id' => $req->student_enrollment_status,
						'remarks_date' => new Carbon ($req->swal_input),
						'remarks' => NULL,
						'status_id' => $req->student_enrollment_status,
						'added_by' => $auth_user->id,
						'added_at' => $carbon->now(),
					]);
				}
				
			}else{
				// $data->student_reason = $req->swal_input;
				model('StatusRemarks')::updateOrCreate([
					'agent_student_id' => $req->id,
					'remarks_type' => 'student',
					'stages' => 'IO',
				],[
					'agent_student_list_id' => $req->list_id,
					'status_id' => $req->student_enrollment_status,
					'remarks' => $req->swal_input,
					'remarks_date' => NULL,
					'status_id' => $req->student_enrollment_status,
					'added_by' => $auth_user->id,
					'added_at' => $carbon->now(),
				]);
			}

			$data->update();

			$subject = '';
			$status = model('Status')::find($req->student_enrollment_status);
			if ($req->swal_input) {
				$subject = "International Office updated on Uni Ref No: $req->uni_ref_no Student Status to $status->name with remarks: $req->swal_input";
			} else {
				$subject = "International Office updated on Uni Ref No: $req->uni_ref_no Student Status to $status->name";
			}

			act_log([
				'code'=>'student_enroll_status_update',
				'model'=>$data,
				'action'=>'Update',
				'value'=> $req->code,
				'subject'=> $subject,
				'user'=>$auth_user,
			]);

			return res_msg('Agent status update Successfully!');
		}
		// else if ($name == "course_tuition_fee_data_insert_query") {

		// 	$courses = model('UniCourse')::get();

		// 	foreach ($courses as $course) {
				
		// 		model('UniCourseTuitionFee')::create([
		// 			'uni_id' => 1,
		// 			'course_id' => $course->id,
		// 			'session_start_date' => new Carbon('2021-08-01'),
		// 			'session_end_date' => new Carbon('2022-07-31'),
		// 			'tuition_fees' => 0,
		// 			'created_by' => 1,
		// 			'created_at' => $carbon->now()
		// 		]);
		// 	}


		// 	return res_msg('Course Tuition Fee updated successfully!');

		// }

		return response(['msg' => 'Name argument not specified.'], 403);

	}
}
