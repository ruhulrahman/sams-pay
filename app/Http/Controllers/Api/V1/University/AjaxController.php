<?php

namespace App\Http\Controllers\Api\V1\University;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\AgentCompaniesImport;
use App\Imports\UniAgentStudentImport;
use App\Imports\BulkAgentStudentImport;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;
use phpDocumentor\Reflection\Types\Null_;
use Illuminate\Support\Facades\Notification;
use stdClass;

use function PHPUnit\Framework\isEmpty;

class AjaxController extends Controller{
	
	public function get(Request $req, $name){

		$auth_user = $req->user();
		// $auth_user->user_permissions = $auth_user->user_permissions;
		$auth_uni = $auth_user->university;
		$carbon = new Carbon;
		$default_per_page = 50;

		if ($name == "auth_user_info") {
			$user = model('User')::with('user_permissions.permission', 'university')->find($auth_user->id);
			$permissions = \DB::table('users')->join(
				'user_roles', 'users.id', '=', 'user_roles.user_id'
			)->join(
				'role_permits', 'user_roles.role_id', '=', 'role_permits.role_id'
			)->join(
				'permits', 'role_permits.permit_id', '=', 'permits.id'
			)->where([
				'users.id'=>$user->id,
				'permits.active' => 1,
			])->select('permits.permit_code as permit_code')->pluck('permit_code');


			return res_msg('Authenticated user information', 200, [
				'auth_user' => $user,
				'permission_disable' => config('permission.disable_role_permission'),
				'countries' => model('Country')::select('id', 'name', 'iso_3166_2')->get(),
				'permissions' => $permissions,
			]);

		} else if ($name == "get_region_countries_list") {

			return res_msg('Region Country data list', 200, [
				'regionCountryList' => model('RegionsCountry')::with('country')->get()
			]);
		} else if ($name == "get_region_list") {

			return res_msg('Region data list', 200, [
				'regionList' => model('Region')::with('region_countries.country', 'supervisor.user')
												->where('uni_id', $auth_uni->id)
												->orderBy('id', 'desc')
												->get()
			]);
		} else if ($name == "delete_region_data") {
			$RegionalSupervisorSetting = model('RegionalSupervisorSetting')::find($req->supervisor['id']);
			$RegionalSupervisorSetting->delete();

			$RegionalSupervisorSetting = model('RegionsCountry')::where('region_id', $req->id);
			$RegionalSupervisorSetting->delete();

			$region = model('Region')::find($req->id);
			$region->delete();

			$agent_ids = model('UniAgentCompany')::where([
				'uni_id' => $auth_uni->id
			])->pluck('agent_company_id');

			model('AgentCompany')::where([
				'region_id' => $req->id
			])->whereIn('id', $agent_ids)->update([
				'region_id' => NULL
			]);

			return res_msg('Region data deleted successfully');

		} else if ($name == "get_regional_supervisor_list") {

			return res_msg('Region data list', 200, [
				'regionSupervisorList' => model('RegionalSupervisorSetting')::with(['region', 'user'])->get()
			]);
		} else if ($name == "delete_region_supervisor_data") {
			$list = model('RegionalSuperVisorSetting')::find($req->id)->delete();

			return res_msg('Regional superVisor setting data deleted successfully', 200, [
				'list' => $list
			]);
		} else if ($name == "get_region_dropdown_list") {

			return res_msg('Region data list', 200, [
				'regionList' => model('Region')::with('region_countries')->get()
			]);
		} else if ($name == "get_uni_users_list") {

			return res_msg('University users data list', 200, [
				'usersList' => model('User')::where([
					'active'=> 1,
					'user_type'=>'university',
					'institute_id'=>$auth_uni->id
				])->select('id', 'name')->orderBy('name')->get()
			]);

		} else if ($name == "get_agency_list") {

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
			)->orderBy(
	            'id', 'DESC'
	        );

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

		} else if ($name == "get_university_list") {
			$list = model('University')::all();

			return res_msg('University data list', 200, [
				'list' => $list
			]);
		} else if ($name == "get_course_level_with_uni_course_list") {
			$list = model('CourseLevel')::where('status', 1)->get();

			$mapped_course_level = model('UniCourseLevel')::where('university_id', $auth_uni->id)->pluck('course_level_id');
			
			foreach ($list as $row) {
				if ($mapped_course_level->contains($row->id)) {
					$row->mapped_with_uni = TRUE;
				} else {
					$row->mapped_with_uni = FALSE;
				}
			}

			return res_msg('Course level data list', 200, [
				'list' => $list
			]);
		} else if ($name == "get_university_course_level_list") {
			$list = model('UniCourseLevel')::with('university', 'course_level')->get();

			return res_msg('University course level data list', 200, [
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

		} else if($name=="get_intake_list"){
			$intake_status_published = get_status('intake_status_published');
			$intake_status_draft = get_status('intake_status_draft');

			$list=model('UniversityIntake')::where([
				'uni_id'=>$auth_uni->id,
				// 'status' => $intake_status_published->id
			])->where('status', '!=', $intake_status_draft->id)->orderBy(
				'intake_month', 'DESC'
			)->get();

			return res_msg('University intake data list', 200, [
				'list' => $list
			]);

		} else if ($name == "delete_intake_data") {
			$list = model('UniversityIntake')::find($req->id)->delete();

			return res_msg('University intake data deleted successfully', 200, [
				'list' => $list
			]);
		} else if ($name == "get_intake_status_list") {
			$list = model('IntakeStatus')::orderBy('id', 'DESC')->get();

			return res_msg('Intake status data list', 200, [
				'list' => $list
			]);
		} else if ($name == "delete_intake_status_data") {
			$list = model('IntakeStatus')::find($req->id)->delete();

			return res_msg('Intake status data deleted successfully', 200, [
				'list' => $list
			]);
		} else if ($name == "get_invoice_status_list") {
			$list = model('InvoiceStatus')::all();

			return res_msg('Invoice status data list', 200, [
				'list' => $list
			]);
		} else if ($name == "delete_invoice_status_data") {
			$list = model('InvoiceStatus')::find($req->id)->delete();

			return res_msg('Invoice status data deleted successfully', 200, [
				'list' => $list
			]);
		} else if ($name == "get_student_status_list") {
			$list = model('StudentStatus')::all();

			return res_msg('Student status data list', 200, [
				'list' => $list
			]);
		} else if ($name == "delete_student_status_data") {
			$list = model('StudentStatus')::find($req->id)->delete();

			return res_msg('Student status data deleted successfully', 200, [
				'list' => $list
			]);
		} else if ($name == "get_agent_status_list") {
			$list = model('AgentStatus')::all();

			return res_msg('Agent status data list', 200, [
				'list' => $list
			]);
		} else if ($name == "delete_agent_status_data") {
			$list = model('AgentStatus')::find($req->id)->delete();

			return res_msg('Agent status data deleted successfully', 200, [
				'list' => $list
			]);
		} else if($name == "gateway_all_applications"){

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
	        )->orderBy(
	            'intake_month', 'DESC'
	        );

	        $intake_count=(clone $qb)->count();
	        $intakes=$qb->skip($skip)->take($per_page)->get();

			$as_submitted_status=get_status('as_submission_submitted');

	        $result=[];

	        foreach($intakes as $row){

				$related_agents = model('AgentStudentList')::where(['intake_id' => $row->id])->count();

				$related_students = model('AgentStudent')::where([
					'intake_id' => $row->id,
					'submission_status_id'=>$as_submitted_status->id
				])->count();

				$verified_bulk_student = model('AgentStudent')::where([
					'intake_id' => $row->id,
					'submission_status_id' => $as_submitted_status->id,
				])->whereNotNull('verified_at')->count();

				$unverified_bulk_student = model('AgentStudent')::where([
					'intake_id' => $row->id,
					'submission_status_id' => $as_submitted_status->id,
				])->whereNull('verified_at')->count();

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
	                'verified_bulk_student'=> $verified_bulk_student,
	                'unverified_bulk_student'=> $unverified_bulk_student,
	                // 'related_agents'=> cn($row, 'university.agent_companies', NULL),
					'intake_status'=>$row->intake_status,
					'verification_status'=>$row->verification_status,
	                'related_agents'=> $related_agents,
	                'related_students'=> $related_students,
					'verified_at'=>act_logs(
						$row, 'act_log_bulk_as_verified'
					)->first()
	            ]);

	        }

	        return laravel_paginate_array(
	            $intake_count,
	            $per_page,
	            $current_page,
	            $result
	        );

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

	        $qb=model('AgentStudentList')::with(
				'agent_company', 
				'agent_company.country', 
				'agent_company.assigned_account_manager'
				)->where(
	            'intake_id', $intake->id
	        )->orderBy(
	            'id', 'DESC'
	        );
			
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
	        $qbd=$qb->skip($skip)->take($per_page)->get();

	        $result=[];

			$as_submitted_status=get_status('as_submission_submitted');

			$io_approved_status=get_status('student_io_status_completed');
			$dispute_status=get_status('agent_tagged_status_dispute');
			$fo_approved_status=get_status('student_fo_status_completed');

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

				$students=(clone $sqb)->first();

				$studentCount=(clone $sqb)->count();

				$projected_comm=(clone $sqb)->sum('commission');

				$verifiedStudents = model('BulkAgentStudent')::where([
					'agent_company_id' => $row->agent_company_id,
					'intake_id' => $req->intake_id
				])->WhereNotNull('verified_at')->get();
				
				$verifiedStudentsCount=$verifiedStudents->count();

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

				$tmp=$row->toArray();
				$tmp['student_img']=default_avatar();
				$tmp['agent_name']=@$row->agent_company->name;
				$tmp['agent_code']=@$row->agent_company->agent_code;
				$tmp['agent_flag_url'] = flag_url($agent_country_code);
				$tmp['list_id']=$row->id;
				$tmp['list_code']=$row->list_code;
				$tmp['submission_date']= empty($students->created_at)?NULL:$students->created_at;
				$tmp['dispute_icon']=1;
				$tmp['student_total'] = $studentCount;
				$tmp['verified_students'] = $verifiedStudentsCount;
				$tmp['unverified_students'] = ($studentCount - $verifiedStudentsCount);
				$tmp['student_total_confirmed']=1;
				$tmp['student_total_partially_paid']=1;
				$tmp['student_total_dispute']=1;
				$tmp['student_fees']=number_format(1000000);
				$tmp['student_commission']=number_format(10000);
				$tmp['accepted_by_name']= 'Not Specified';
				$tmp['accepted_user_image']=default_avatar();
				$tmp['accepted_date'] = empty($students->created_at)?NULL:$students->created_at;
				$tmp['io_status'] = $row->io_status;
				$tmp['fo_status'] = $row->fo_status;
				$tmp['cl_status'] = $row->cl_status;
				$tmp['total_io_approved'] = (int) $total_io_approved;
				$tmp['total_dispute'] = (int) $total_dispute;
				$tmp['total_fo_approved'] = (int) $total_fo_approved;
				$tmp['total_cl_approved'] = (int) $total_cl_approved;
				$tmp['total_task_count'] = (int) $total_task_count;
				$tmp['total_communication_count'] = (int) $total_communication_count;
				$tmp['projected_comm'] = (int) $projected_comm;
				array_push($result, $tmp);

			}

			return laravel_paginate_array(
					$total_row,
					$per_page,
					$current_page,
					$result
			);

		} elseif($name == 'get_university_commission_type'){

			$list = model('UniCommissionType')::get();

			return res_msg('University commission type', 200, [
				'list' => $list
			]);
		} elseif($name=="get_statuses_with_groups"){

			return res_msg('Statuses and status group list', 200, [
				'status_groups'=>model('StatusGroup')::with('statuses')->get(),
				'statuses'=>model('Status')::with('group')->orderBy('serial', 'asc')->get()
			]);

		} else if ($name == "get_flat_commission") {
			

			$university_commission=model('UniCommissionSetting')::where('commission_type_id',$auth_uni->commission_type_id)->where('uni_id',$auth_uni->id)->orderBy('id', 'DESC')->get();

			
	        $result=[];

	        foreach($university_commission as $row){

				$commission=$row->toArray();
				$commission['intake_name']= @$row->intake->name;
				$commission['level_name']= 'test';
				$commission['percentage']= $row->percentage;
				$commission['progression_percentage']= $row->progression_percentage;
				$commission['flat_percentage']= $row->flat_percentage == 1 ? 'true' : 'false';
	            array_push($result, $commission);

	        }
			return res_msg('University commission type', 200, [
				'list' => $result
			]);
		} else if ($name == "get_bulk_agent_student_list") {
			
			/*Pagination insilization code*/
			$per_page = $default_per_page;
			$current_page = 1;

			if(request()->query('page')) $current_page=(int) request()->query('page');

			if($current_page > 1) $skip=$per_page*($current_page-1);
			else $skip=0;
			/*End of Pagination insilization code*/

			//$agentStudentList = model('AgentStudentList')::find($req->list_id);

			$qb=model('BulkAgentStudent')::with(
				'intake', 'university', 'added_by'
			)->where([
				'bulk_intake_id'=>$req->intake_id
			])->orderBy('id', 'DESC');
			
			$list_count=(clone $qb)->count();
			$list = $qb->skip($skip)->take($per_page)->get();

			return laravel_paginate_array($list_count, $per_page, $current_page, $list);

		} else if ($name == "get_verified_bulk_agent_student_list") {
			
	        /*Pagination insilization code*/
	        $per_page = $default_per_page;
	        $current_page = 1;

	        if(request()->query('page')) $current_page=(int) request()->query('page');

	        if($current_page > 1) $skip=$per_page*($current_page-1);
	        else $skip=0;
	        /*End of Pagination insilization code*/

			$agentStudentList = model('AgentStudentList')::find($req->list_id);

			//info($agentStudentList);

			$as_submitted_status=get_status('as_submission_submitted');

			$qb = model('AgentStudent')::with(
				'intake', 'added_by', 'country','course_level_data', 'submission_status'
			)->where([
				'intake_id'=>$agentStudentList->intake_id,
				'submission_status_id'=>$as_submitted_status->id
			])->whereNotNull('verified_at')->orderBy('id', 'DESC');
			
			$list_count=(clone $qb)->count();
			$list = $qb->skip($skip)->take($per_page)->get();

			foreach($list as $student){

				$country_code=NULL;

				if(cn($student, 'country.iso_3166_2', NULL)){
					$country_code=$student->country->iso_3166_2;
				}

				$student->flag_url=flag_url($country_code);
				
			}

			return laravel_paginate_array($list_count, $per_page, $current_page, $list);
		} else if ($name == "get_unverified_bulk_agent_student_list") {
			
	        /*Pagination insilization code*/
	        $per_page = $default_per_page;
	        $current_page = 1;

	        if(request()->query('page')) $current_page=(int) request()->query('page');

	        if($current_page > 1) $skip=$per_page*($current_page-1);
	        else $skip=0;
	        /*End of Pagination insilization code*/

			$agentStudentList = model('AgentStudentList')::find($req->list_id);
			$as_submitted_status=get_status('as_submission_submitted');

			$qb = model('AgentStudent')::with(
				'intake', 'added_by', 'country','course_level_data', 'submission_status'
			)->where([
				'intake_id'=>$agentStudentList->intake_id,
				'submission_status_id'=>$as_submitted_status->id
			])->whereNull('verified_at')->orderBy('id', 'DESC');
			
			$list_count=(clone $qb)->count();
			$list = $qb->skip($skip)->take($per_page)->get();

			foreach($list as $student){

				$country_code=NULL;

				if(cn($student, 'country.iso_3166_2', NULL)){
					$country_code=$student->country->iso_3166_2;
				}

				$student->flag_url=flag_url($country_code);
				
			}

			return laravel_paginate_array($list_count, $per_page, $current_page, $list);
		} else if ($name == "get_email_settings_data") {

			$emailSetting = model('EmailSetting')::with('added_by', 'updated_by')->where('uni_id', $auth_user->institute_id)->first();

			return res_msg('Email Setting data', 200, [
				'email_settings' => $emailSetting
			]);
		} else if ($name == "get_university_data_by_auth_user") {
			$university = model('University')::with('added_by', 'updated_by')->where('id', $auth_user->institute_id)->first();

			return res_msg('University data by auth user', 200, [
				'university' => $university
			]);
		} else if ($name == "get_bulk_student_verification_status_list") {
			$bv_status = model('Status')::where(['active' => 1, 'status_group_id' => 4])->get();

			return res_msg('Bulk student verification status list', 200, [
				'bv_status' => $bv_status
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

		}  else if ($name == "get_country_list") {
			$country = model('Country')::all();

			return res_msg('Country list', 200, [
				'country' => $country
			]);
		}  else if ($name == "get_agency_list_count") {

			$status_inactive = get_status('uni_agent_status_inactive');
			$status_suspended = get_status('uni_agent_status_suspended');
			$status_active = get_status('uni_agent_status_approved');
			
	        $total_row = $auth_uni->agent_companies()->count();

			$signed_up_count = $auth_uni->agent_companies()
										->whereNotNull('signed_up_at')
										->where('uni_status_id', $status_active->id)
										->count();

			$inactive_count = $auth_uni->agent_companies()->whereIn(
				'uni_status_id', [$status_inactive->id, $status_suspended->id]
			)->count();

			$agent_status_pending=get_status('uni_agent_status_pending');

			$newly_signed_up_count = $auth_uni->agent_companies()->where([
				'uni_status_id'=>$agent_status_pending->id
			])->count();

	        return res_msg('Agency list count', 200, [
				'list_count' => $total_row,
				'signed_up_count' => $signed_up_count,
				'inactive_count' => $inactive_count,
				'newly_signed_up_count' => $newly_signed_up_count,
			]);

		}  else if ($name == "get_agency_signup_list_count") {

			// $count = model('AgentInvitation')::where('status', 'signed_up')
			// 								->where('university_id', $auth_uni->id)
			// 								->count();

			$count = $auth_uni->agent_companies()->whereNotNull('signed_up_at')->count();

	        return res_msg('Agency list count', 200, [
				'list_count' => $count
			]);

		}  else if ($name == "get_agency_inactive_list_count") {

			$status = model('Status')::where('code', 'uni_agent_status_inactive')->first();

			$count=$auth_uni->agent_companies()->where(
				'uni_status_id', $status->id
			)->count();

	        return res_msg('Agency inactive list count', 200, [
				'list_count' => $count
			]);

		} else if($name=="get_uni_intake_info"){

			$intake=model('UniversityIntake')::where([
				'uni_id'=>$auth_uni->id,
				'id'=>$req->intake_id
			])->first();

			$as_submitted_status=get_status('as_submission_submitted');
			
			$total_agents = model('AgentStudentList')::where([
				'intake_id' => $intake->id
			])->count();

			return res_msg('Universities intake infromation', 200, [
				'intake'=>$intake,
				'total_agents'=>$total_agents,
				'total_students'=>$intake->students()->where(
					'submission_status_id', $as_submitted_status->id
				)->count()
			]);

		} else if ($name == "get_university_supervisor_list") {

			$supervisor = model('User')::where([
				'user_type' => 'university',
				'institute_id' => $auth_user->institute_id,
			])->get();

	        return res_msg('University supervisor list', 200, [
				'list' => $supervisor
			]);

		} else if($name=="get_agent_account_managers"){

			$managers=model('AgentAccountManager')::with(
				'region', 'countries', 'user'
			)->where([
				'uni_id'=>$auth_uni->id
			])->get();

			$regions_data=model('Region')::OrderBy('title')->get();

			$regions=[];

			foreach($regions_data as $row){

				$region_country_ids=$row->region_countries()->pluck('country_id');

				array_push($regions, [
					'id'=>$row->id,
					'label'=>$row->title,
					'countries'=>model('Country')::whereIn(
						'id', $region_country_ids
					)->orderBy(
						"name"
					)->select(
						"id", "name AS label"
					)->get()
				]);

			}

			return res_msg('Agent manager list', 200, [
				'managers'=>$managers,
				'regions'=>$regions
			]);

		} else if ($name == "get_agency_newly_signed_up_count") {
			$count = $auth_uni->agent_companies()->where([
				['signed_up_at', '>=', Carbon::now()->subDays(30)],
			])->count();

	        return res_msg('Agency inactive list count', 200, [
				'list_count' => $count
			]);

		} elseif($name=="get_agent_wise_student_list_code"){

			$list_code_info = model('AgentStudentList')::with('task_count', 'intake')->where(
				'id', $req->list_id
			)->first();

			$total_task_count = model('Task')::where('as_list_id', $req->list_id)->count();

	        return res_msg('Agent Student List code', 200, [
				'item' => $list_code_info,
			]);

		} elseif($name=="get_user_role_list"){

			$userRole = model('UserRole')::with('user', 'role')->get();

	        return res_msg('User role list', 200, [
				'list' => $userRole
			]);

		} elseif($name=="get_university_role_list"){

			$role = model('Role')::where('uni_id', $auth_uni->id)->get();

	        return res_msg('User role list', 200, [
				'list' => $role
			]);

		} elseif($name=="get_university_active_role_list"){

			$role = model('Role')::where([
				'uni_id' => $auth_uni->id,
				'active' => 1,
			])->get();

	        return res_msg('User role list', 200, [
				'list' => $role
			]);

		} elseif($name=="delete_user_role"){

			$userRole = model('UserRole')::find($req->id);
			$userRole->delete();

	        return res_msg('User role deleted successfully!');

		} elseif($name=="get_permits_list"){

			$qb = model('Permit')::with('type', 'user_type', 'parent')->orderBy('id', 'desc');

			if ($req->type_id) {
				$qb->where('type_id', $req->type_id);
			}

			if ($req->parent_id) {
				$qb->where('parent_id', $req->parent_id);
			}

			if ($req->permit_title) {
				$qb->where('permit_title', 'like', "{$req->permit_title}%");
			}

			if ($req->permit_code) {
				$qb->where('permit_code', $req->permit_code);
			}

			$permit = $qb->get();

	        return res_msg('Permit list', 200, [
				'list' => $permit
			]);

		} elseif($name=="delete_permits"){

			$permit = model('Permit')::find($req->id);
			$permit->delete();

	        return res_msg('Permit deleted successfully!');

		} elseif($name=="get_role_permit_list"){

			// $rolePermit = model('RolePermit')::with('role', 'permit')->get();
			$roles = model('Role')::with(
				'permits.permit',
			)->where('uni_id', $auth_uni->id)->latest()->get();

	        return res_msg('Permit list', 200, [
				'list' => $roles
			]);

		} elseif($name=="delete_role_permit"){

			$role = model('Role')::find($req->id);
			$role->delete();
			
			$rolePermit = model('RolePermit')::where('role_id', $req->id);
			$rolePermit->delete();

	        return res_msg('Role permit deleted successfully!');

		} elseif($name=="get_role_item_by_id"){

			$role = model('Role')::find($req->role_id);
	
			$permit_ids = model('RolePermit')::where(
				'role_id', $req->role_id
			)->pluck('permit_id');

			return res_msg('Permit list', 200, [
				'role'=>$role,
				'permit_ids' => $permit_ids,
			]);

		} elseif($name=="get_permits_list_by_parent_group"){

			$permit = model('Permit')::with('user_type', 'parent', 'childs')
									// ->orderBy('id', 'desc')
									->get();

	        return res_msg('Permit list', 200, [
				'list' => $permit
			]);

		}elseif($name=="get_permits_by_user_type"){

			$user_type_university = get_status('user_type_university');

			$permits=model('Permit')::with(
				'childs'
			)->whereNull(
				'parent_id'
			)->where([
				'user_type_id' => $user_type_university->id,
				'active' => 1,
			])->get();

			function format_nasted_permit($permit) {

				$temp = $permit->toArray();
				$temp['childs'] = [];
				$temp['select_all']=false;

				if ($permit->childs->isNotEmpty()) {
					foreach ($permit->childs as $child) {
						array_push($temp['childs'], format_nasted_permit($child));
					}
				}

				return $temp;
			}
			
			$list = [];

			foreach ($permits as $permit) {
				array_push($list, format_nasted_permit($permit));
			}

	        return res_msg('Permit list', 200, [
				'permits' => $list
			]);

		} elseif($name=="get_agent_agreement_hisotry_list"){

			$agentAgreementHistory = model('AgentAgreementHistory')::with('user', 'agent', 'university')
									->where([
										'uni_id' => $auth_uni->id,
										'agent_id' => $req->id,
									])
									->orderBy('id', 'desc')
									->get();

	        return res_msg('activity log list', 200, [
				'list' => $agentAgreementHistory
			]);

		} else if($name=="mulitiple_uni_agent_student_import_init_data"){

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
				'course_level' => $level->name,
				'domicile' => $domicile,
			]);

		} else if($name=="get_student_list_requests"){

			$visible_type=get_status($req->visible_type);

			$qb=model('StudentListRequest')::with(
				'agent_student_list.agent_company.country',
				'agent_student.country',
				'request_type', 'added_by', 'attachments', 'comments.attachments'
			)->where([
				'list_id'=>$req->list_id
			]);

			if($req->student_id){
				$qb->where('student_id', $req->student_id);
			}else $qb->whereNull('student_id');

			$student_list_requests=$qb->latest()->get()->toArray();

			foreach($student_list_requests as $key=>$row){

				foreach($row['attachments'] as $attchment){
					tmp_aws_media($attchment['id']);
				}

				$student_list_requests[$key]['created_at_diff']=$carbon->parse(
					$row['created_at']
				)->diffForHumans();
				$student_list_requests[$key]['change_status']=FALSE;
			}

			return res_msg('Student list requests', 200, [
				'student_list_requests'=>$student_list_requests
			]);

		} else if($name=="get_student_list_req_comments"){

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
		} else if($name=="get_international_office_agent_student_list"){

			$list_code_info=model('AgentStudentList')::where(
				'id', $req->list_id
			)->with('agent_company.recruitment_markets')->first();

			if(empty($list_code_info)){
				return res_msg('Send list id.', 403);
			}


			$agent=model('AgentCompany')::find($list_code_info->agent_company_id);
			//$stu=model('AgentStudent')::find($req->student_id);

			$uclan_comm=\App\Helpers\ProcessUclanCommission::init(
				$auth_uni, $agent
			);

			$agent_commissoin = $uclan_comm->getCommission();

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

		} elseif($name=="get_finance_office_student_list"){

			$list_code_info=model('AgentStudentList')::where(
				'id', $req->list_id
			)->first();

			if(empty($list_code_info)){
				return res_msg('Send list id.', 403);
			}

	        /*Pagination insilization code*/
	        $per_page=$default_per_page;
	        $current_page=1;

	        if(request()->query('page')) $current_page=(int) request()->query('page');

	        if($current_page > 1) $skip=$per_page*($current_page-1);
	        else $skip=0;
	        /*End of Pagination insilization code*/

			$io_status_completed = model('Status')::where('code', 'student_io_status_completed')->first();
			$agentStudentList = model('AgentStudentList')::where([
				'id' => $req->list_id,
				'io_status' => $io_status_completed->id,
			])->first();

			$qb = [];

			if ($agentStudentList) {
				$qb=model('AgentStudent')::with(
					'approval_status', 
					'course_level_data', 
					'programme',
					'country', 
					'agent_remarks', 
					'student_remarks',
					'io_status_remarks',
					'fo_status_remarks',
					'payment_remarks',
					)->where([
					'agent_company_id' => $list_code_info->agent_company_id,
					'list_id' => $list_code_info->id,
					'io_status' => $io_status_completed->id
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

				if ($req->payment_status) {
					$qb->where('payment_status', $req->payment_status);
				}

				if ($req->finance_office_status) {
					$qb->where('finance_office_status', $req->finance_office_status);
				}

				if ($req->uni_ref_no) {
					$qb->where('uni_ref_no', $req->uni_ref_no);
				}

				if ($req->funding_source) {
					$qb->where('funding_source', $req->funding_source);
				}

				if ($req->verification_status == 'verified') {
					$qb->whereNotNull('verified_at');
				}

				if ($req->verification_status == 'unverified') {
					$qb->whereNull('verified_at');
				}

				if ($req->first_name) {
					$qb->where('first_name', 'like', "{$req->first_name}%")
						->orwhere('last_name', 'like', "{$req->first_name}%");
				}

				if ($req->last_name) {
					$qb->where('last_name', 'like', "{$req->last_name}%");
				}			if ($req->status == 'student_name') {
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

				$result=[];

				foreach($qbd as $row){
					$country_code = NULL;
	
					if(cn($row, 'country.iso_3166_2', NULL)){
						$country_code = $row->country->iso_3166_2;
					}

					$agent_tagged_status = model('Status')::find($row->agent_tagged_status);
					$student_enrollment_status = model('Status')::find($row->student_enrollment_status);
					$io_status = model('Status')::find($row->io_status);
					$fo_status = model('Status')::find($row->finance_office_status);
					$payment_status = model('Status')::find($row->payment_status);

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
					$student['commission_percentage']=$row->commission_percentage;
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
					$student['payment_remarks'] = $row->payment_remarks;
					$student['duplicate_exists'] = $row->duplicate_exists;
					$student['dispute_status'] = $row->dispute_status;
					$student['programme_name']= $row->programme ? $row->programme->name : '';
					$student['programme_id']=$row->programme_id;
					$student['batch_checked']=$row->batch_checked;
					
					array_push($result, $student);
				}

				return laravel_paginate_array(
					$total_row,
					$per_page,
					$current_page,
					$result
				);
			} else {
				return res_msg('Data not found', 200);
			}
			// $qb=model('AgentStudent')::with('approval_status', 'course_level_data')->where([
			// 	'agent_company_id' => $list_code_info->agent_company_id,
			// 	'list_id' => $agentStudentList->id,
			// 	'io_status' => $io_status_completed->id
			// ])->orderBy(
			// 	'id', 'DESC'
			// );

	        

		} elseif($name=="get_confirmed_student_list"){

	        /*Pagination insilization code*/
	        $per_page=$default_per_page;
	        $current_page=1;

	        if(request()->query('page')) $current_page=(int) request()->query('page');

	        if($current_page > 1) $skip=$per_page*($current_page-1);
	        else $skip=0;
	        /*End of Pagination insilization code*/

			$fo_status_completed = model('Status')::where('code', 'student_fo_status_completed')->first();
			$agentStudentList = model('AgentStudentList')::where([
				'id' => $req->list_id,
				'fo_status' => $fo_status_completed->id,
			])->first();
			// 

			// return $agentStudentList;
			
			$qb = [];

			if ($agentStudentList) {
				$qb=model('AgentStudent')::with(
					'approval_status', 
					'course_level_data', 
					'programme',
					'country', 
					'agent_remarks', 
					'student_remarks',
					'io_status_remarks',
					'fo_status_remarks',
					'payment_remarks',
					)->where([
					'agent_company_id' => $agentStudentList->agent_company_id,
					'list_id' => $agentStudentList->id,
					'finance_office_status' => $fo_status_completed->id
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
				

				if ($req->verification_status == 'verified') {
					$qb->whereNotNull('verified_at');
				}

				if ($req->verification_status == 'unverified') {
					$qb->whereNull('verified_at');
				}
	
				if ($req->last_name) {
					$qb->where('last_name', 'like', "{$req->last_name}%");
				}			if ($req->status == 'student_name') {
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
	
				$result=[];
	
				foreach($qbd as $row){
					$country_code = NULL;
	
					if(cn($row, 'country.iso_3166_2', NULL)){
						$country_code = $row->country->iso_3166_2;
					}

					$agent_tagged_status = model('Status')::find($row->agent_tagged_status);
					$student_enrollment_status = model('Status')::find($row->student_enrollment_status);
					$io_status = model('Status')::find($row->io_status);
	
					$agent_tagged_status = model('Status')::find($row->agent_tagged_status);
					$student_enrollment_status = model('Status')::find($row->student_enrollment_status);
					$io_status = model('Status')::find($row->io_status);
					$fo_status = model('Status')::find($row->finance_office_status);
					$payment_status = model('Status')::find($row->payment_status);

					$student=[];
					$student['id']= $row->id;
					$student['student_name']= $row->first_name.' '.$row->last_name;
					$student['first_name']= $row->first_name;
					$student['last_name']= $row->last_name;
					$student['student_dob'] = now()->parse($row->dob)->format('d M Y');
					$student['dob'] = $row->dob;
					$student['country_id']=$row->country_id;
					$student['student_code'] = $row->student_no;
					$student['student_funding_source']=$row->funding_source;
					$student['subject']=$row->subject;
					$student['tuition_fee']=$row->tuition_fee;
					$student['scholarship']=$row->scholarship;
					$student['commissionable_tuition_fee']=$row->commissionable_tuition_fee;
					$student['commission_percentage']=$row->commission_percentage;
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
					$student['payment_remarks'] = $row->payment_remarks;
					$student['duplicate_exists'] = $row->duplicate_exists;
					$student['dispute_status'] = $row->dispute_status;
					$student['programme_name']= $row->programme ? $row->programme->name : '';
					$student['programme_id']=$row->programme_id;
					array_push($result, $student);
				}
	
				return laravel_paginate_array(
					$total_row,
					$per_page,
					$current_page,
					$result
				);
			} else {
				return res_msg('Data not found', 200);
			}

		} elseif($name=="get_agent_info_by_list_id"){

	        $agentStudentList = model('AgentStudentList')::with(
				'agent_company.recruitment_markets.country',
				'agent_company.territory.countries',
				// 'agent_company.account_manager',
				'agent_company.assigned_account_manager',
				'agent_company.supervisor',
				'agent_company.country',
				'io_supervisor',
				'fo_supervisor',
			)->where(
	            'id', $req->list_id
	        )->first();

			$agentStudentList->total_task_count = model('Task')::where('as_list_id', $req->list_id)->count();
			$agentStudentList->total_communication_count = model('StudentListRequest')::where('list_id', $req->list_id)->count();

			$agent_tagged_status = get_status('agent_tagged_status_confirmed');
			$agent_not_tagged_status = get_status('agent_tagged_status_not_tagged');

	        $agentStudent = model('AgentStudent')::where([
				'list_id' => $req->list_id,
			]);


			if ($req->country_id) {
				$agentStudent->where('country_id', $req->country_id);
			}

			if ($req->intake_id) {
				$agentStudent->where('intake_id', $req->intake_id);
			}

			if ($req->course_level_id) {
				$agentStudent->where('course_level_id', $req->course_level_id);
			}

			if ($req->submission_status_id) {
				$agentStudent->where('submission_status_id', $req->submission_status_id);
			}

			if ($req->uni_ref_no) {
				$agentStudent->where('uni_ref_no', $req->uni_ref_no);
			}

			if ($req->funding_source) {
				$agentStudent->where('funding_source', $req->funding_source);
			}

			if ($req->first_name) {
				$agentStudent->where('first_name', 'like', "{$req->first_name}%")
					->orwhere('last_name', 'like', "{$req->first_name}%");
			}

			if ($req->last_name) {
				$agentStudent->where('last_name', 'like', "{$req->last_name}%");
			}

			if ($req->verification_status == 'verified') {
				$agentStudent->whereNotNull('verified_at');
			}

			if ($req->verification_status == 'unverified') {
				$agentStudent->whereNull('verified_at');
			}

			if ($req->agent_tagged_status) {
				$agentStudent->where('agent_tagged_status', $req->agent_tagged_status);
			}

			if ($req->student_enrollment_status) {
				$agentStudent->where('student_enrollment_status', $req->student_enrollment_status);
			}

			if ($req->io_status) {
				$agentStudent->where('io_status', $req->io_status);
			}

	        $total_students = (clone $agentStudent)->count();

	        $total_student_tagged = (clone $agentStudent)->where([
				'agent_tagged_status' => $agent_tagged_status->id,
			])->count();

	        $total_student_not_tagged = (clone $agentStudent)->where([
				'agent_tagged_status' => $agent_not_tagged_status->id,
			])->count();

	        $total_student_untagged = (clone $agentStudent)->whereNull('agent_tagged_status')->count();			

	        $total_student_verified = (clone $agentStudent)->whereNotNull('verified_at')->count();
	        $total_student_unverified = (clone $agentStudent)->whereNull('verified_at')->count();

			return res_msg('Student list comments history', 200, [
				'data' => $agentStudentList,
				'total_students' => $total_students,
				'total_student_tagged' => $total_student_tagged,
				'total_student_not_tagged' => $total_student_not_tagged,
				'total_student_untagged' => $total_student_untagged,
				'total_student_verified' => $total_student_verified,
				'total_student_unverified' => $total_student_unverified,
			]);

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

		}elseif($name=="gateway_count_student_by_statuses"){

			$ss_counter=[
                'io_total'=>0,
                'io_completed'=>0,
                'fo_total'=>0,
                'fo_completed'=>0,
                'confirmed_total'=>0
			];

	        $qb=model('AgentStudent')::where([
				'list_id' => $req->list_id,
			]);

			$as_list=model('AgentStudentList')::find($req->list_id);

			$ss_counter['io_total']=(clone $qb)->count();

			$io_status = get_status('student_io_status_completed');

			$ss_counter['io_completed']=(clone $qb)->where([
				'io_status'=>$io_status->id
			])->count();

			if($as_list->io_status==$io_status->id){

				$ss_counter['fo_total']=(clone $qb)->where([
					'io_status'=>$io_status->id
				])->count();

			}

			$fo_status = get_status('student_fo_status_completed');

			$ss_counter['fo_completed']=(clone $qb)->where([
				'finance_office_status'=>$fo_status->id
			])->count();

			if($as_list->fo_status==$fo_status->id){

				$ss_counter['confirmed_total']=(clone $qb)->where([
					'finance_office_status'=>$fo_status->id
				])->count();

			}

			return res_msg('Gateway status wise stidents', 200, [
				'ss_counter'=>$ss_counter
			]);

		} else if($name=="get_student_list_activity_log"){

			$activity_log = model('ActivityLog')::with('user')
												->where([
													'model' => 'App\Models\AgentStudentList',
													'model_id' => $req->list_id,
												])
												->orderBy('id', 'desc')
												->get();
			$student_ids = model('AgentStudent')::where('list_id', $req->list_id)->pluck('id');

			$student_activity_log = model('ActivityLog')::with('user')
												->where([
													'model' => 'App\Models\AgentStudent',
												])->whereIn('model_id', $student_ids )
												->orderBy('id', 'desc')
												->get();

			$activity_log = $activity_log->merge($student_activity_log)->sortByDesc('id');

			return res_msg('Agent Student List activity log', 200, [
				'data' => $activity_log->values()->all()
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

		} elseif($name=="get_users_by_institute"){

			$users = model('User')::where([
									'user_type' => 'university',
									'institute_id' => $auth_uni->id,
									'active' => 1,
									])->orderBy('name', 'asc')->get();

	        return res_msg('User role list', 200, [
				'list' => $users
			]);

		}elseif($name=="get_as_list_req_init_data"){

			$qb=model('StudentListRequest')::where([
				'uni_id'=>$auth_uni->id
			]);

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

		}elseif($name=="get_as_list_requests"){

	        /*Pagination insilization code*/
	        $per_page=$default_per_page;
	        $current_page=1;

	        if(request()->query('page')) $current_page=(int) request()->query('page');

	        if($current_page > 1) $skip=$per_page*($current_page-1);
	        else $skip=0;
	        /*End of Pagination insilization code*/

	        $qb=model('StudentListRequest')::where([
				'uni_id'=>$auth_uni->id
			])->with([
				'agent_student_list.agent_company.country',
				'agent_student.country',
				'request_type', 'added_by', 'attachments', 'comments.attachments'
			])->orderBy(
	            'id', 'DESC'
	        );

			//info($req->all());

			if($req->type=='status_open'){

				$qb->where('status', 'Open');

			}elseif($req->type=='status_closed'){

				$qb->where('status', 'Closed');

			}elseif($req->type=='type_dispute'){

				$type_dispute=get_status('as_list_req_dispute');
				$qb->where('req_type_id', $type_dispute->id);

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

		} else if($name=="get_io_agent_all_student_io_status_completed"){

			$agentStudentList=model('AgentStudentList')::where(
				'id', $req->list_id
			)->first();

			if(empty($agentStudentList)){
				return res_msg('Send list id.', 403);
			}

			$io_status_completed = get_status('student_io_status_completed');
			$io_status_declined = get_status('student_io_status_declined');
			$io_status_tagged_for_future = get_status('student_io_status_tagged_for_future');

			$total_io_status =model('AgentStudent')::where([
				'agent_company_id' => $agentStudentList->agent_company_id,
				'list_id' => $req->list_id,
			])->count();

			$io_status_completed_data =model('AgentStudent')::where([
				'agent_company_id' => $agentStudentList->agent_company_id,
				'list_id' => $agentStudentList->id,
			])->whereNotNull('io_status')
			// ->whereIn('io_status', [$io_status_completed->id, $io_status_declined->id, $io_status_tagged_for_future->id])
			->count();

			if ($total_io_status == $io_status_completed_data) {
				return res_msg('Total Commission', 200, [
					'data' => TRUE
				]);
			} else {
				return res_msg('Total Commission', 200, [
					'data' => FALSE
				]);
			}

		} else if($name=="get_fo_agent_all_student_fo_status_completed"){

			$agentStudentList=model('AgentStudentList')::where(
				'id', $req->list_id
			)->first();

			if(empty($agentStudentList)){
				return res_msg('Send list id.', 403);
			}

			$fo_status_completed = get_status('student_fo_status_completed');
			$io_status_completed = get_status('student_io_status_completed');

			$fo_status =model('AgentStudent')::where([
				'agent_company_id' => $agentStudentList->agent_company_id,
				'list_id' => $req->list_id,
				'io_status' => $io_status_completed->id
			])->count();

			$fo_status_completed_data =model('AgentStudent')::where([
				'agent_company_id' => $agentStudentList->agent_company_id,
				'list_id' => $agentStudentList->id,
				'io_status' => $io_status_completed->id
			])
			// ->whereNotNull('finance_office_status')
			->where('finance_office_status', $fo_status_completed->id)
			->count();

			if ($fo_status > 0 &&  ($fo_status == $fo_status_completed_data)) {
				return res_msg('Total Commission', 200, [
					'data' => TRUE
				]);
			} else {
				return res_msg('Total Commission', 200, [
					'data' => FALSE
				]);
			}

		}elseif($name=="io_get_fo_review_reason"){

			$rr=model('StatusRemarks')::where([
				'agent_student_list_id'=>$req->list_id,
				'status_id'=>NULL,
				'agent_student_id'=>NULL,
				'stages'=>'FO',
				'remarks_type'=>'fo_review_remarks'
			])->first();

			return res_msg('FO review reason message', 200, [
				'review_reason'=>cn($rr, 'remarks', '')
			]);

		} else if($name=="intake_wise_agent_student_list_count"){

	        $qb = model('AgentStudentList')::where('intake_id', $req->intake_id)->orderBy('id', 'DESC');
			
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

			$as_submitted_status=get_status('as_submission_submitted');

			$list_ids = (clone $qb)->select('id')->get();
			$issue_related_list_ids = [];

			if ($req->issue_type == 'all') {
				$issue_related_list_ids = $list_ids->pluck('id');
			} else {
				foreach($list_ids as $item_list_id) {
					$sqb=model('AgentStudent')::where([
						'intake_id'=>$req->intake_id,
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

	        $total_list_data = (clone $qb)->count();
	        $total_io_status = (clone $qb)->whereNull('io_status')->whereNull('fo_status')->whereNull('cl_status')->count();
	        $total_fo_status = (clone $qb)->whereNotNull('io_status')->whereNull('fo_status')->whereNull('cl_status')->count();
	        $total_cl_status = (clone $qb)->whereNotNull('io_status')->whereNotNull('fo_status')->whereNull('cl_status')->count();
	        $total_in_status = (clone $qb)->whereNotNull('io_status')->whereNotNull('fo_status')->whereNotNull('cl_status')->count();
	        $total_ir_status = (clone $qb)->whereNotNull('fo_status')->whereNotNull('cl_status')->whereNotNull('in_status')->count();
	        $total_ip_status = (clone $qb)->whereNotNull('fo_status')->whereNotNull('cl_status')->whereNotNull('in_status')->whereNotNull('ir_status')->count();
	        $total_pd_status = (clone $qb)->whereNotNull('fo_status')->whereNotNull('cl_status')->whereNotNull('in_status')->whereNotNull('ir_status')->whereNotNull('pd_status')->count();

	        return res_msg('data count list', 200, [
				'total_list_data' => $total_list_data,
				'total_io_status' => $total_io_status,
				'total_fo_status' => $total_fo_status,
				'total_cl_status' => $total_cl_status,
				'total_in_status' => $total_in_status,
				'total_ir_status' => $total_ir_status,
				'total_ip_status' => $total_ip_status,
				'total_pd_status' => $total_pd_status,
			]);

		} else if ($name == "get_disputed_agent_student_list") {

			$as_status_submitted = get_status('as_submission_submitted');

			$dispute_uni_ref = model('AsDuplicateEntry')::where('uni_id', $auth_uni->id)
								->select('uni_ref_no', 'resolved_as_id', 'dispute_resolved_at',)
								->groupBy('uni_ref_no', 'resolved_as_id', 'dispute_resolved_at')
								->get();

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
				'dispute_remarks'
				)->where([
					'submission_status_id' => $as_status_submitted->id,
				])
				->orderBy('uni_ref_no', 'desc');
				// ->orderBy('id', 'desc');
			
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
				
	
				if ($req->intake_month && $req->intake_year) {
	
					$intake = model('UniversityIntake')::whereMonth('start_date', $req->intake_month)
														->whereYear('start_date', $req->intake_year)
														->first();
	
					if ($intake) {
						$query->where('intake_id', $intake->id);
					} else {
						$query->where('intake_id', 0);
					}
				} else if ($req->intake_month) {
	
					$intake = model('UniversityIntake')::whereMonth('start_date', $req->intake_month)->first();
	
					if ($intake) {
						$query->where('intake_id', $intake->id);
					} else {
						$query->where('intake_id', 0);
					}
				} else if ($req->intake_year) {
	
					$intake = model('UniversityIntake')::whereYear('start_date', '=', $req->intake_year)->first();
					// info($intake);
					if ($intake) {
						$query->where('intake_id', $intake->id);
					} else {
						$query->where('intake_id', 0);
					}
					// info($query);
				}


			foreach($dispute_uni_ref as $uni_ref) {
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

			return res_msg('Student\'s requirement list.', 200, [
				'stu_reqs'=>$stu_reqs->latest()->get()
			]);

		} else if($name=="get_student_remarks_list_id_wise_data"){

			$studentRemark = model('StudentRemark')::with('added_by', 'university')->where([
				'as_list_id' => $req->list_id,
				'remarks_type' => 'university',
			])->latest()->get();

			return res_msg('Student Remarks list.', 200, [
				'list'=> $studentRemark
			]);

		}elseif($name=="commission_type_init_data"){

			$comm_types=model('UniCommissionType')::where([
				'active'=>1
			])->get();
			//$selected_comm_types=model('UniCommissionType')::get();
			$uni_intakes=model('UniversityIntake')::where([
				'uni_id'=>$auth_uni->id
			])->get();

			$course_levels=model('UniCourseLevel')::where([
				'university_id'=>$auth_uni->id
			])->with(
				'course_level'
			)->get();

			$regions=model('Region')::where([
				'uni_id'=>$auth_uni->id
			])->select(
				'id', 'title'
			)->get();

			$countries=model('Country')::select(
				'id', 'name'
			)->get();

			$agents=$auth_uni->agent_companies()->select(
				'agent_companies.id AS id', 'agent_companies.name As label'
			)->get();

			$territories=model('Territory')::where([
				'uni_id'=>$auth_uni->id
			])->with('countries')->get();

			return res_msg('Commission setup initial values.', 200, [
				'comm_types'=>$comm_types,
				'intakes'=>$uni_intakes,
				'course_levels'=>$course_levels,
				'regions'=>$regions,
				'countries'=>$countries,
				'agents'=>$agents,
				'territories'=>$territories
			]);
			
		} else if($name=="get_task_list_data"){

			$task = model('Task')::with('agent_student_list', 'agent_student_list.agent_company', 'priority', 'task_remarks', 'task_remarks.created_by', 'task_tagged.user', 'task_responsible.user')
									->where('as_list_id', $req->list_id)
									->latest()->get();

			return res_msg('Task list.', 200, [
				'list'=> $task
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
				'agentStudentList' => $agentStudentList
			]);

		} else if($name=="get_task_list_data_with_pagination"){

			$task_ids = model('TaskUser')::where([
				'user_id' => $auth_user->id
			])->pluck('task_id');

			$query = model('Task')::with('agent_student_list', 'agent_student_list.agent_company', 'priority', 'task_remarks', 'task_remarks.created_by', 'task_tagged.user', 'task_responsible.user')
									->whereIn('id', $task_ids)
									->orderBy('status', 'asc')
									->orderBy('id', 'desc');

			if ($req->list_code) {
				$as_list = model('AgentStudentList')::where('list_code', $req->list_code)->first();
				if ($as_list) {
					$query->where('as_list_id', $as_list->id);
				} else {
					$query->where('as_list_id', 0);
				}
			}

			if ($req->due_date) {
				$query->where('due_date', new Carbon($req->due_date));
			}

			if ($req->user_id) {
				$task_ids = model('TaskUser')::where([
					'user_id' => $req->user_id,
					'type' => 'responsible'
				])->pluck('task_id');

				if ($task_ids) {
					$query->whereIn('id', $task_ids);
				} else {
					$query->where('id', 0);
				}
			}

			if ($req->tagged_user_id) {
				$task_ids = model('TaskUser')::where([
					'user_id' => $req->tagged_user_id,
					'type' => 'tagged'
				])->pluck('task_id');

				if ($task_ids) {
					$query->whereIn('id', $task_ids);
				} else {
					$query->where('id', 0);
				}
			}

			if ($req->agent_code) {
				$agentCompany = model('AgentCompany')::where('agent_code', $req->agent_code)->first();
				if ($agentCompany) {
					$as_list = model('AgentStudentList')::where('agent_company_id', $agentCompany->id)->first();
					
					if ($as_list) {
						$query->where('as_list_id', $as_list->id);
					} else {
						$query->where('as_list_id', 0);
					}
				} else {
					$query->where('as_list_id', 0);
				}
			}

			if ($req->status_priority_id) {
				$query->where('status_priority_id', $req->status_priority_id);
			}

			if ($req->status == 'pending') {
				$query->where('status', 0);
			}

			if ($req->status == 'on_going') {
				$query->where('status', 1);
			}

			if ($req->status == 'completed') {
				$query->where('status', 2);
			}

			$taskList = $query->paginate($default_per_page);

			return res_msg('Task list.', 200, [
				'list'=> $taskList
			]);

		} else if($name=="get_task_list_data_count"){

			$task_ids = model('TaskUser')::where([
				'user_id' => $auth_user->id
			])->pluck('task_id');

			$total = model('Task')::whereIn('id', $task_ids)->count();
			$pending = model('Task')::where('status', 0)->whereIn('id', $task_ids)->count();
			$on_going = model('Task')::where('status', 1)->whereIn('id', $task_ids)->count();
			$completed = model('Task')::where('status', 2)->whereIn('id', $task_ids)->count();

			return res_msg('Task list.', 200, [
				'total'=> $total,
				'pending'=> $pending,
				'on_going'=> $on_going,
				'completed'=> $completed,
			]);

		} else if($name=="get_task_remarks_list_data"){

			$taskRemark = model('TaskRemark')::with('created_by')
									->where('task_id', $req->id)
									->orderBy('id', 'desc')
									->get();

			return res_msg('Task Remarks list.', 200, [
				'list'=> $taskRemark
			]);

		} else if($name=="get_agent_student_list_visitor_information"){

			$agentStudentListVisitor = model('AgentStudentListVisitor')::with('visitor')
									->where('as_list_id', $req->list_id)
									->orderBy('visiting_time', 'desc')
									->limit(5)
									->get();

			return res_msg('Agent Student List Visitor list.', 200, [
				'list'=> $agentStudentListVisitor
			]);

		}elseif($name=="get_uni_comm_configs"){

			return res_msg('Uiversity commission configuration list', 200, [
				'uni_comm_configs'=>model('UniCommissionConfig')::with(
					'intake', 'comm_type', 'sub_comm_type', 'creator'
				)->where([
					'uni_id'=>$auth_uni->id
				])->get()
			]);

		}elseif($name=="get_uni_comm_data_to_edit"){

			$uc_config=model('UniCommissionConfig')::find($req->id);

			if(empty($uc_config)){
				return res_msg('Invalid commission configuration', 403);
			}

			$pcc=$uc_config->parsed_comm_configs;

			$uni_comm=$uc_config->only(
				'id',
				'intake_id',
				'comm_type_id'
			);

			//$uni_comm['flat_percentage']=$pcc->flat_percentage;
			//$uni_comm['flat_progression_percentage']=$pcc->flat_progression_percentage;
			//$uni_comm['region_ids']=$pcc->region_ids;
			//$uni_comm['country_ids']=$pcc->country_ids;
			//$uni_comm['agent_ids']=$pcc->agent_ids;
			//$uni_comm['level_wise_comm']=$pcc->level_wise_comm;
			//$uni_comm['level_ids']=$pcc->level_ids;
			//$uni_comm['all_levels']=(bool) $pcc->all_levels;	
			//$uni_comm['details']=[];
			//$uni_comm['level_wise_details']=$pcc->level_wise_details;

			/* if(empty($pcc->details)){
				array_push($uni_comm['details'], [
					'stu_range_from'=>'',
					'stu_range_to'=>'',
					'percentage'=>'',
				]);
			}else{
				$uni_comm['details']=$pcc->details;
			} */

			$uni_comm['config_types']=$pcc->config_types;

			return res_msg('University commission configuration to edit', 200, [
				'uni_comm'=>$uni_comm
			]);
			
		} else if($name=="get_agent_company_list_by_intake_id"){

			$agentStudentList = model('AgentStudentList')::with('agent_company')
									->where('intake_id', $req->intake_id)
									->get();

			return res_msg('Agent Student List by intake id.', 200, [
				'list'=> $agentStudentList
			]);

		} else if($name=="get_marketing_suite_list_data"){

			$query = model('MarketingSuiteEmail')::with(
				'receivers',
				'receivers.agent_company',
				'email_sections',
				'created_by',
				'created_by.university',
				'university',
			)->where([
				'uni_id' => $auth_uni->id,
				'email_type' => 'suite',
			])->orderBy('id', 'desc');

			$marketingSuiteEmailList = $query->paginate($default_per_page);

			return res_msg('Marketing Suite List.', 200, [
				'list'=> $marketingSuiteEmailList
			]);

		} else if($name=="get_marketing_suite_data_by_id"){

			$marketingSuiteEmail = model('MarketingSuiteEmail')::with('receivers', 'receivers.agent_company', 'email_sections', 'created_by')->where('id', $req->ms_email_id)->first();

			return res_msg('Marketing Suite data by id.', 200, [
				'msEmail' => $marketingSuiteEmail,
			]);

		} else if($name=="get_agent_company_list_by_auth_university"){

			$agentCompnay = model('UniAgentCompany')::with('agent_company')
									->where('uni_id', $auth_uni->id)
									->get();

			$uniUserList = model('User')::where([
				'active'=>'1',
				'user_type'=>'university',
				'institute_id'=>$auth_uni->id
			])->select('id', 'name')->orderBy('name')->get();

			return res_msg('Agent Student List by intake id.', 200, [
				'agentCompnayList'=> $agentCompnay,
				'uniUserList' => $uniUserList
			]);

		} else if($name=="get_agent_company_details_by_id"){

			$agentCompnay = model('AgentCompany')::with(
				'country',
				'region_country.region',
				'supervisor.user',
				'assigned_account_manager',
				'uni_status',
				'profile',
				'contact_person_country',
				'office',
				'banks.country',
				'active_banks.country',
				'agent_student_list_invoices.intake',
				'territory.maps.region',
				'territory.maps.country',
				'recruitment_markets.country',
				'recruitment_markets.territory'
			)
			->where('id', $req->id)
			->first();

			
			$agentCompnay->recruitment_market_country_ids = model('RecruitmentMarket')::where('agent_company_id', $req->id)->pluck('country_id');
			$agentCompnay->recruitment_market_territory_ids = model('RecruitmentMarket')::where('agent_company_id', $req->id)->distinct()->pluck('territory_id');

			if (!$agentCompnay->recruitment_markets) {
				$agentCompnay->recruitment_market_country_ids = NULL;
				$agentCompnay->recruitment_market_territory_ids = NULL;
			}

			if ($agentCompnay->recruitment_markets) {
				if ($agentCompnay->recruitment_market_type == 1) {
					$agentCompnay->recruitment_market_territory_ids = NULL;
				}
			}

			if ($agentCompnay->territory) {
				$agentCompnay->territory->regions_countries = model('RegionsCountry')::with('region')->whereIn('country_id', $agentCompnay->territory->maps->pluck('country_id'))->get()->unique('region_id');
			}

			return res_msg('Agent Student List by intake id.', 200, [
				'agent_company'=> $agentCompnay
			]);

		} else if($name=="get_international_office_student_total_comission_amount"){

			$list_code_info=model('AgentStudentList')::where(
				'id', $req->list_id
			)->first();

			if(empty($list_code_info)){
				return res_msg('Send list id.', 403);
			}

			$io_status_completed = get_status('student_io_status_completed');
			// $agentStudentList = model('AgentStudentList')::where('io_status', $io_status_completed->id)->first();

			$total_commission = 0;

			$qb =model('AgentStudent')::where([
				'agent_company_id' => $list_code_info->agent_company_id,
				'list_id' => $list_code_info->id,
				// 'io_status' => $io_status_completed->id,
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

			if ($req->verification_status == 'verified') {
				$qb->whereNotNull('verified_at');
			}

			if ($req->verification_status == 'unverified') {
				$qb->whereNull('verified_at');
			}
			
			$agent_tagged_status = get_status('agent_tagged_status_confirmed');
			$agent_not_tagged_status = get_status('agent_tagged_status_not_tagged');
			// $agent_not_tagged_status = model('Status')::where('code', 'agent_tagged_status_not_tagged')->first();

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

			$total_student_count_without_io_status = (clone $qb)->count();
			$total_student_count_io_status_null = (clone $qb)->whereNull('io_status')->count();

			if ($total_student_count_without_io_status == $total_student_count_io_status_null) {
				$total_commission = (clone $qb)->sum('commission');
			} else {
				$total_commission = (clone $qb)->where('io_status', $io_status_completed->id)->sum('commission');
			}

			// $agentStudent = $qb->get();
			// $total_commission = (clone $qb)->sum('commission');

			return res_msg('Total Commission', 200, [
				'total_commission' => $total_commission
			]);

		} else if($name=="get_finance_office_student_total_comission_amount"){

			$list_code_info=model('AgentStudentList')::where(
				'id', $req->list_id
			)->first();

			if(empty($list_code_info)){
				return res_msg('Send list id.', 403);
			}

			$io_status_completed = model('Status')::where('code', 'student_io_status_completed')->first();
			// $agentStudentList = model('AgentStudentList')::where('io_status', $io_status_completed->id)->first();

			$total_commission = 0;

			$qb =model('AgentStudent')::where([
				'agent_company_id' => $list_code_info->agent_company_id,
				'list_id' => $list_code_info->id,
				'io_status' => $io_status_completed->id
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

			if ($req->payment_status) {
				$qb->where('payment_status', $req->payment_status);
			}

			if ($req->finance_office_status) {
				$qb->where('finance_office_status', $req->finance_office_status);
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

			// $agentStudent = $qb->get();
			$total_commission = (clone $qb)->sum('commission');

			return res_msg('Total Commission', 200, [
				'total_commission' => $total_commission
			]);

		} else if($name=="get_confirmed_student_total_comission_amount"){

			$list_code_info=model('AgentStudentList')::where(
				'id', $req->list_id
			)->first();

			if(empty($list_code_info)){
				return res_msg('Send list id.', 403);
			}

			$fo_status_completed = get_status('student_fo_status_completed');
			// $agentStudentList = model('AgentStudentList')::where('fo_status', $fo_status_completed->id)->first();

			$total_commission = 0;

			$qb =model('AgentStudent')::where([
				'agent_company_id' => $list_code_info->agent_company_id,
				'list_id' => $list_code_info->id,
				'finance_office_status' => $fo_status_completed->id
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

			// $agentStudent = $qb->get();
			$total_commission = (clone $qb)->sum('commission');

			return res_msg('Total Commission', 200, [
				'total_commission' => $total_commission
			]);

		} else if($name=="get_auth_university_info"){

			$auth_university = model('University')::where('id', $auth_uni->id)->first();

			return res_msg('Auth University Data', 200, [
				'auth_university' => $auth_university
			]);

		} else if($name=="get_auth_user_info_with_univesity_data"){

			$auth_user = model('User')::with('university')->where('id', $auth_user->id)->first();

			return res_msg('Auth University Data', 200, [
				'auth_user' => $auth_user
			]);

		} else if($name=="get_intake_agent_students_by_agent_company_id"){

			$status_active = get_status('intake_status_published');
			$cl_status_confirmed = get_status('cl_status_confirmed');
			$fo_status_completed = get_status('student_fo_status_completed');

			$intakes = model('UniversityIntake')::orderBy('intake_month', 'ASC')->take(8)->get();
			
			$intake_names = [];
			$students_numbers = [];
			$commission_amount_paid = [];

			foreach($intakes as $intake) {
				$agentStudentList = model('AgentStudentList')::with('intake', 'agent_confirmed_students')
				->where([
					'agent_company_id' => $req->id,
					'intake_id' => $intake->id,
					'cl_status' => $cl_status_confirmed->id
				])->first();

				$confirmed_student_count = 0;
				$confirmed_student_commission_count = 0;
				if ($agentStudentList) {
					$confirmed_student_count = model('AgentStudent')::where([
						'list_id' => $agentStudentList->id,
						'agent_company_id' => $agentStudentList->agent_company_id,
						'intake_id' => $intake->id,
						'finance_office_status' => $fo_status_completed->id,
					])->count();
					
					$confirmed_student_commission_count = model('AgentStudent')::where([
						'list_id' => $agentStudentList->id,
						'agent_company_id' => $agentStudentList->agent_company_id,
						'intake_id' => $intake->id,
						'finance_office_status' => $fo_status_completed->id,
					])->sum('commission');
				}

				array_push($intake_names, $intake->name);
				array_push($students_numbers, $confirmed_student_count);
				array_push($commission_amount_paid, $confirmed_student_commission_count);
			}

			return res_msg('Intake agent students by agent company id.', 200, [
				'intake_names'=> $intake_names,
				'students_numbers'=> $students_numbers,
				'commission_amount_paid'=> $commission_amount_paid,
			]);

		} else if ($name == "get_status_groups_with_statuses") {

			$status_groups = model('StatusGroup')::with('statuses')->where('active', 1)->get();

			return res_msg('Statuse groups data', 200, [
				'status_groups' => $status_groups
			]);

		}elseif($name=='fetch_student_uni_commission'){

			
			$intake=model('UniversityIntake')::find($req->intake_id);
			$agent=model('AgentCompany')::find($req->agent_company_id);
			$stu=model('AgentStudent')::find($req->student_id);
			
			$uni_comm=get_commission($intake, $agent, $stu);

			return res_msg('Student\'s agent commission percentage', 200, [
				'comm_percentage'=>$uni_comm->percentage,
				'comm_details'=>$uni_comm
			]);

		} else if ($name == "get_territory_list_data") {

			$territories = model('Territory')::with(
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

		} else if ($name == "get_active_territory_list_data") {

			$territories = model('Territory')::where([
				'uni_id' => $auth_uni->id,
				'active' => 1
			])->get();

			return res_msg('Territory list data!', 200, [
				'list' => $territories
			]);

		} else if ($name == "get_uni_user_role_list") {

			return res_msg('University users data list', 200, [
				'list' => model('User')::with('user_role.role', 'user_permissions')->where([
					'user_type' => 'university',
					'institute_id' => $auth_uni->id,
				])
				// ->where('email', '!=', 'dev@gmail.com')
				->orderBy('name', 'asc')
				->latest()
				->get()
			]);
		} else if($name=="get_agent_remarks_data"){

			$agentRemark = model('AgentRemark')::with('created_by')->where([
				'agent_company_id' => $req->agent_company_id,
			])->latest()->get();

			return res_msg('Agent Remarks list.', 200, [
				'list'=> $agentRemark
			]);

		} else if($name=="get_auth_user_permission_by_permit_code"){

			$permit = model('Permit')::where([
				'permit_code' => $req->permit_code,
			])->first();

			$userPermission = model('UserPermission')::where([
				'user_id' => $auth_user->id,
				'permission_id' => $permit->id,
			])->first();

			return res_msg('Auth User permission by permit code.', 200, [
				'permission'=> $userPermission ? TRUE : FALSE
			]);

		} else if($name=="get_email_template_list_data"){

			$query = model('MarketingSuiteEmail')::with(
				'receivers',
				'receivers.agent_company',
				'email_sections',
				'created_by',
				'created_by.university',
				'university',
				'updated_by',
			)->where([
				'uni_id' => $auth_uni->id,
				'email_type' => 'template',
			])->orderBy('id', 'desc');

			$marketingSuiteEmailList = $query->paginate($default_per_page);

			return res_msg('Marketing Suite List.', 200, [
				'list'=> $marketingSuiteEmailList
			]);

		} else if($name=="get_agent_activity_log"){

			$activity_log = model('ActivityLog')::with('user')
												->where([
													'model' => 'App\Models\AgentCompany',
													'model_id' => $req->id,
												])
												->orderBy('id', 'desc')
												->get();


			return res_msg('Agent activity log', 200, [
				'data' => $activity_log
			]);

		} else if($name=="get_email_template_activity_log"){

			$activity_log = model('ActivityLog')::with('user')
												->where([
													'model' => 'App\Models\MarketingSuiteEmail',
													'model_id' => $req->id,
												])
												->orderBy('id', 'desc')
												->get();


			return res_msg('Email template activity log', 200, [
				'data' => $activity_log
			]);

		} else if($name=="dashboard_gateway_statistics"){

			$intake_ids=model('UniversityIntake')::where([
				'uni_id'=>$auth_uni->id
			])->pluck('id');

			$as_list_ids = model('AgentStudentList')::where(
				'intake_id', $req->intake_id
			)->pluck('id');

			$student_io_status_completed = get_status('student_io_status_completed');
			$agent_tagged_status_dispute = get_status('agent_tagged_status_dispute');
			$student_io_status_on_hold = get_status('student_io_status_on_hold');
			$student_io_status_declined = get_status('student_io_status_declined');
			$student_fo_status_completed = get_status('student_fo_status_completed');

			$submitted_count = model('AgentStudent')::whereIn('list_id', $as_list_ids)->count();

			$completed_count = model('AgentStudent')::whereIn('list_id', $as_list_ids)
									->where('io_status', $student_io_status_completed->id)
									->count();

			$dispute_count = model('AgentStudent')::whereIn('list_id', $as_list_ids)
									->where('agent_tagged_status', $agent_tagged_status_dispute->id)
									->count();

			$on_hold_count = model('AgentStudent')::whereIn('list_id', $as_list_ids)
									->where('io_status', $student_io_status_on_hold->id)
									->count();

			$declined_count = model('AgentStudent')::whereIn('list_id', $as_list_ids)
									->where('io_status', $student_io_status_declined->id)
									->count();

			$approved_count = model('AgentStudent')::whereIn('list_id', $as_list_ids)
									->where('finance_office_status', $student_fo_status_completed->id)
									->count();

			$completed_percentage = $completed_count ? round(($completed_count / $submitted_count) * 100) : 0;
			$dispute_percentage = $dispute_count ? round(($dispute_count / $submitted_count) * 100) : 0;
			$on_hold_percentage = $on_hold_count ? round(($on_hold_count / $submitted_count) * 100) : 0;
			$declined_percentage = $declined_count ? round(($declined_count / $submitted_count) * 100) : 0;
			$approved_percentage = $approved_count ? round(($approved_count / $submitted_count) * 100) : 0;

			$chart_layout=[
				'label'=>'',
				'options'=>[
					'grid'=>[
						'show'=>false,
						'padding'=>[
							'left'=>-15,
							'right'=>-15,
							'top'=>-12,
							'bottom'=>-15
						]
					],
					'plotOptions'=>[
						'radialBar'=>[
							'hollow'=>[
								'size'=>'22%'
							],
							'track'=>[
								'background'=>'#EBEBEB'
							],
							'dataLabels'=>[
								'showOn'=>'always',
								'name'=>[
									'show'=>false
								],
								'value'=>[
									'show'=>false
								]
							]
						]
					],
					'legend'=>[
							'show'=>false
					],
					'dataLabels'=>[
							'enabled'=>false
					],
					//labels=>['Active', 'New', 'Terminated', 'Suspended'],
					'colors'=>['#047EAF'],
					'stroke'=>[
						'lineCap'=>'round'
					],
					'tooltip'=>[
						'enabled'=>false
					]
				]
			];

			$statistics=[
				[
					'id'=>'completed',
					'label'=>'Completed',
					'colors'=>['#6610f2'],
					'series'=> $completed_percentage
				], [
					'id'=>'dispute',
					'label'=>'Dispute',
					'colors'=>['#ff9f43'],
					'series'=> $dispute_percentage
				], [
					'id'=>'on_hold',
					'label'=>'On Hold',
					'colors'=>['#82868b'],
					'series'=> $on_hold_percentage
				], [
					'id'=>'declined',
					'label'=>'Declined',
					'colors'=>['#00cfe8'],
					'series'=> $declined_percentage
				], [
					'id'=>'approved',
					'label'=>'Approved',
					'colors'=>['#28c76f'],
					'series'=> $approved_percentage
				]
			];

			$result=[];

			foreach($statistics as $row){

				$t=$chart_layout;
				$t['label']=$row['label'];
				$t['options']['colors']=$row['colors'];
				$t['series']=$row['series'];
				array_push($result, $t);

			}

			return res_msg('Gateway statistics', 200, [
				'gateway_statistics'=>$result
			]);
			
		} else if($name=="get_auto_verify_student_data_by_intake"){
			
			$as_submission_submitted = get_status('as_submission_submitted');

			$as_list_ids=model('AgentStudentList')::where(
				'intake_id', $req->intake_id
			)->pluck('id');

			$auto_verify_data = new \stdClass;
			$conversion_data = new \stdClass;

			$auto_verify_data->total_submitted_count = model('AgentStudent')::where([
				'intake_id' => $req->intake_id,
				'submission_status_id' => $as_submission_submitted->id,
			])->count();

			$auto_verify_data->total_verify_count = model('AgentStudent')::where([
				'intake_id' => $req->intake_id,
				'submission_status_id' => $as_submission_submitted->id,
			])->whereNotNull('verified_at')->count();

			$auto_verify_data->projected_commission = model('AgentStudent')::where([
				'intake_id' => $req->intake_id,
				'submission_status_id' => $as_submission_submitted->id,
			])->sum('commission');

			$auto_verify_data->total_verify_percentage = $auto_verify_data->total_verify_count ? (($auto_verify_data->total_verify_count / $auto_verify_data->total_submitted_count) * 100) : 0;
			$auto_verify_data->total_verify_percentage = round($auto_verify_data->total_verify_percentage);

			$as_list_ids = model('AgentStudentList')::where([
				'intake_id' => $req->intake_id,
			])->whereNotNull('cl_status')->pluck('id');
			
			$student_fo_status_completed = get_status('student_fo_status_completed');

			$conversion_data->total_approved_count = model('AgentStudent')::whereIn('list_id', $as_list_ids)
			->where('finance_office_status', $student_fo_status_completed->id)->count();

			$conversion_data->total_approved_percentage = $conversion_data->total_approved_count ? (($conversion_data->total_approved_count / $auto_verify_data->total_submitted_count) * 100) : 0;
			$conversion_data->total_approved_percentage = round($conversion_data->total_approved_percentage);

			return res_msg('Dashboard Data', 200, [
				'auto_verify_data' => $auto_verify_data,
				'conversion_data' => $conversion_data,
			]);
			
		}elseif($name=="get_uclan_comm_configs"){

			return res_msg('Uiversity commission configuration list', 200, [
				'uni_comm_configs'=>model('UniCommissionConfig')::with(
					'creator'
				)->where([
					'uni_id'=>$auth_uni->id
				])->get()
			]);

		}elseif($name=="get_uclan_comm_data_to_edit"){

			$uc_config=model('UniCommissionConfig')::find($req->id);

			if(empty($uc_config)){
				return res_msg('Invalid commission configuration', 403);
			}

			$pcc=$uc_config->parsed_comm_configs;
			$pcc->id=$uc_config->id;

			return res_msg('University commission configuration to edit', 200, [
				'ucomm'=>$pcc
			]);
			
		}elseif($name=='fetch_student_uclan_commission'){

			
			//$intake=model('UniversityIntake')::find($req->intake_id);
			$agent=model('AgentCompany')::find($req->agent_company_id);
			//$stu=model('AgentStudent')::find($req->student_id);

			$uclan_comm=\App\Helpers\ProcessUclanCommission::init(
				$auth_uni, $agent
			);

			$result=$uclan_comm->getCommission();

			return res_msg('Student\'s agent commission percentage', 200, [
				'comm_percentage'=>$result->percentage,
				//'comm_details'=>$uni_comm
			]);

		}elseif($name=="uclan_agent_commission_structure"){

			$agent=model('AgentCompany')::find($req->agent_id);
			$comm_structure=[];

			if($agent && $agent->territory_id){

				$uni_comm_config=model('UniCommissionConfig')::where([
					'uni_id'=>$auth_uni->id,
					'active'=>1
				])->first();

				if($uni_comm_config){

					$comm_configs=$uni_comm_config->parsed_comm_configs;

					$intake_ids=model('AgentStudentList')::where([
						'agent_company_id'=>$agent->id
					])->pluck('intake_id');

					$agent_intake_exists=model('UniversityIntake')::whereBetween('intake_month', [
						\Carbon\Carbon::parse($comm_configs->intake_from)->toDateString(),
						\Carbon\Carbon::parse($comm_configs->intake_to)->toDateString()
					])->whereIn('id', $intake_ids)->exists();

					$agent_intake_exists=TRUE;

					if($agent_intake_exists){

						foreach($comm_configs->territories as $territory){

							if(in_array($agent->territory_id, $territory->territory_ids)){
								$comm_structure=$territory->percentage_distributions;
								break;
							}

						}

					}

				}
				
				
			}

			return res_msg('Agent commission structure', 200, [
				'comm_structure'=>$comm_structure
			]);

		}elseif($name=="bulk_student_upload_intake_info"){

			return res_msg('Intake details', 200, [
				'intake'=>model('UniversityIntake')::find($req->intake_id)
			]);

		} else if($name=="get_default_intake_by_auth_user"){

			return res_msg('Default Intake', 200, [
				'intake'=>model('UniDashboardDefaultIntake')::where([
					'uni_id' => $auth_uni->id,
					'user_id' => $auth_user->id
				])->first()
			]);

		}

		return response(['msg' => 'Name argument not specified.'], 403);

	}

	public function post(Request $req, $name){

		$auth_user = $req->user();
		$auth_uni = $auth_user->university;
		$carbon = new Carbon;

		if ($name == "add_region") {
			$validator = \Validator::make(
				$req->all(),
				[
					'title' => 'required',
					'country_ids' => 'required|array',
					'uni_user_id' => 'required',
				],
				[
					'uni_user_id.required' => 'Please select regional supervisor form supervisor dropdown.',
					'country_ids.required' => 'Please insert minimum one country from countries dropdown.'
				]
			);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$region_exist = model('Region')::where(['title' => $req->title, 'uni_id' => $auth_uni->id])->first();

			if ($region_exist) {
				return res_msg('Region title already exists', 403);
			}

			$region = model('Region')::create([
				'uni_id' => $auth_uni->id,
				'title' => $req->title,
				'added_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			$regional_supervisor = model('RegionalSupervisorSetting')::create([
				'uni_id' => $auth_uni->id,
				'region_id' => $region->id,
				'uni_user_id' => $req->uni_user_id,
				'added_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			foreach ($req->country_ids as $country_id) {
				model('RegionsCountry')::create([
					'uni_id' => $auth_uni->id,
					'region_id' => $region->id,
					'country_id' => $country_id,
					'added_by' => $auth_user->id,
					'created_at' => $carbon->now()
				]);
			}

			$agent_ids = model('UniAgentCompany')::where([
				'uni_id' => $auth_uni->id
			])->pluck('agent_company_id');

			model('AgentCompany')::whereIn('id', $agent_ids)
			->whereIn('country_id', $req->country_ids)
			->update([
				'region_id' => $region->id
			]);

			act_log([
				'code'=>'region',
				'model'=>$region,
				'action'=>'Add',
				'subject'=> $req->title .' region '.count($req->country_ids).' countries added successfully',
				'user'=>$auth_user,
			]);

			return res_msg('Region created successfully!');

		} else if ($name == "update_region") {
			$validator = \Validator::make(
				$req->all(),
				[
					'title' => 'required',
					'country_ids' => 'required|array',
					'uni_user_id' => 'required',
				],
				[
					'uni_user_id.required' => 'Please select regional supervisor form supervisor dropdown.',
					'country_ids.required' => 'Please insert minimum one country from countries dropdown.'
				]
			);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$region_exist = model('Region')::where([
				'title' => $req->title,
				'uni_id' => $auth_uni->id
			])->where('id', '!=', $req->id)->first();

			if ($region_exist) {
				return res_msg('Region title already exists', 403);
			}

			$region = model('Region')::find($req->id);
			$region->update([
				'title' => $req->title,
				'added_by' => $auth_user->id,
				'updated_at' => $carbon->now()
			]);

			$regional_supervisor = model('RegionalSupervisorSetting')::find($req->supervisor_id);

			$regional_supervisor->update([
				'uni_user_id' => $req->uni_user_id,
				'edited_by' => $auth_user->id,
				'updated_at' => $carbon->now()
			]);

			model('RegionsCountry')::where('region_id', $req->id)->delete();

			foreach ($req->country_ids as $country_id) {
				model('RegionsCountry')::create([
					'uni_id' => $auth_uni->id,
					'region_id' => $region->id,
					'country_id' => $country_id,
					'added_by' => $auth_user->id,
					'created_at' => $carbon->now()
				]);
			}

			$agent_ids = model('UniAgentCompany')::where([
				'uni_id' => $auth_uni->id
			])->pluck('agent_company_id');

			model('AgentCompany')::whereIn('id', $agent_ids)
			->whereIn('country_id', $req->country_ids)
			->update([
				'region_id' => $region->id
			]);

			act_log([
				'code'=>'region',
				'model'=>$region,
				'action'=>'Update',
				'subject'=> $req->title .' region '.count($req->country_ids).' countries update successfully',
				'user'=>$auth_user,
			]);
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

			$regional_supervisor = model('RegionalSupervisorSetting')::create([
				'region_id' => $req->region_id,
				'uni_user_id' => $req->uni_user_id,
				'added_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			$uni_user_info = model('User')::find($req->uni_user_id);
			$region_info = model('Region')::find($req->region_id);

			act_log([
				'code'=>'regional_supervisor',
				'model'=>$regional_supervisor,
				'action'=>'Add',
				'subject'=> $auth_user->name .' assigned '.$uni_user_info->name.' as supervisor for the '.$region_info->title.' region',
				'user'=>$auth_user,
			]);

			return res_msg('Regional Supervisor created successfully!');
		} else if ($name == "update_regional_supervisor") {
			$validator = Validator::make($req->all(), [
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

			$uni_user_info = model('User')::find($req->uni_user_id);
			$region_info = model('Region')::find($req->region_id);

			act_log([
				'code'=>'regional_supervisor',
				'model'=>$RegionalSupervisorSetting,
				'action'=>'Update',
				'subject'=> $auth_user->name .' assigned '.$uni_user_info->name.' as supervisor for the '.$region_info->title.' region',
				'user'=>$auth_user,
			]);

			return res_msg('Regional Supervisor updated successfully!');
		} else if ($name == "add_agency") {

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
						$agreement_expiry=now()->parse($agent['agreement_expiry'])->toDateString();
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

		} else if ($name == "mulitiple_agent_file_upload") {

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
			if($req->id){
				$UniCourseLevel = model('UniCourseLevel')::find($req->id);

				$UniCourseLevel->update([
					'university_id' => $req->university_id,
					'course_level_id' => $req->course_level_id,
					'created_at' => $carbon->now()
				]);

				act_log([
					'code'=>'course_level',
					'model'=>$UniCourseLevel,
					'action'=>'Update',
					'subject'=> 'Course level update successfully!',
					'user'=>$auth_user,
				]);
			}else{
				$course_level = model('UniCourseLevel')::create([
					'university_id' => $req->university_id,
					'course_level_id' => $req->course_level_id,
					'created_at' => $carbon->now()
				]);

				act_log([
					'code'=>'course_level',
					'model'=>$course_level,
					'action'=>'Add',
					'subject'=> 'Course level created successfully!',
					'user'=>$auth_user,
				]);
			}

			return res_msg('University course level created successfully!');
		} else if ($name == "add_university_intake") {

			$validator = Validator::make($req->all(), [
				'name' => 'required',
				'start_date' => 'required',
				'end_date' => 'required',
				'status' => 'required',
				'year' => 'required',
				'month' => 'required',
			], [
				'name.required' => 'Please fill the name field.',
				'start_date.required' => 'Please select end date from date picker',
				'end_date.required' => 'Please select end date from date picker',
				'status.required' => 'Please select status',
				'year.required' => 'Please select year',
				'month.required' => 'Please select month',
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
			], [
				'name.required' => 'Please fill the name field.',
				'start_date.required' => 'Please select end date from date picker',
				'end_date.required' => 'Please select end date from date picker',
				'status.required' => 'Please select status',
				'year.required' => 'Please select year',
				'month.required' => 'Please select month',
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
		} elseif($name=="send_invitation_emails"){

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

			// $email_setting_empty=model('EmailSetting')::where([
			// 	'uni_id'=>$uni->id
			// ])->doesntExist();

			// if($email_setting_empty){
			// 	return res_msg('Invitation email setting is missing.', 403);
			// }


			// $mail_view=new \App\Mail\University\AgentInvitationEmail($uni, $auth_user);
			$mail_view=new \App\Mail\University\AgentInvitationEmailTemplate($uni, $auth_user);

			$mail_from='newsletter@samsglobal.co.uk';
			// $subject= $auth_uni->short_name." Agent Signup Invitation";
			$subject= $mail_view->subject;
			$date_time=now()->toDateTimeString();
	  
			$test_email = config('postmark.batch_test_email');

			if($req->checked_all=='true'){
				$qb=new \App\Models\AgentCompany;
			}else{
				$qb=model('AgentCompany')::whereIn('id', $req->agent_ids);
			}

			// $qb->select('id', 'name', 'email');

			$expire_at=now()->addDays(30)->toDateTimeString();
			$added_by=$auth_user->id;

			$data_array=[];
			$mail_array=[];

			foreach($qb->cursor() as $key=>$row){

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
	  
				if($test_email===FALSE){
					$to_name=$row->name;
				  	$to_email=$row->email;
				}else{
	  
				  if($key > 1) continue;
				  $to_name=$test_email;
				  $to_email=$test_email;
	  
				}
	  
				$html_body=$mail_view->with([
				  'to_name'=>$to_name,
				  'signup_token'=>$signup_token,
				  'to_email'=>$to_email
				])->render();
	  
				array_push($mail_array, [
				  'To'=>$to_email,
				  'Subject'=>$subject,
				  'HtmlBody'=>$html_body,
				  'From'=>$mail_from,
				  'MessageStream'=>$message_stream
				]);

				act_log([
					'code'=>'agent_invitation_batch_email',
					'model'=>$row,
					'action'=>'Add',
					'subject'=> "Invitation email sent to {$row->name} agent",
					'user'=>$auth_user,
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

			$agent = model('AgentCompany')::find($req->agent_id);
			$old_status = $agent->status;
			$agent->status = $req->new_status;
			$agent->save();

			act_log([
				'code'=>'agent_status',
				'model'=>$agent,
				'action'=>'Update',
				'subject'=> "Agent status updated from {$old_status} to {$req->new_status}",
				'user'=>$auth_user,
			]);

			return res_msg('Agent status updated successfully!.');

		} elseif($name=="uni_course_level_insert_or_delete"){

			$uni_course_item = model('UniCourseLevel')::where('university_id', $auth_user->institute_id)
											->where('course_level_id', $req->id)
											->first();
			if ($req->mapped_with_uni == 'true') {
				if (empty($uni_course_item)) {
					model('UniCourseLevel')::create([
						'university_id' => $auth_user->institute_id,
						'course_level_id' => $req->id,
						'created_at' => $carbon->now()
					]);
				}
			} else if($uni_course_item) {
				$uni_course_item->delete();
			}
	
			return res_msg('university course level status updated successfully!');

		} else if ($name == "add_intake_status") {

			$validator = Validator::make($req->all(), [
				'name' => 'required',
				'colour_code' => 'required',
			], [
				'name.required' => 'Please fill the name field',
				'colour_code.required' => 'Please fill the color code field',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			model('IntakeStatus')::create([
				'name' => $req->name,
				'colour_code' => $req->colour_code,
				'colour_class' => $req->colour_class,
				'added_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			return res_msg('Intake status created successfully!');
		} else if ($name == "update_intake_status") {

			$validator = Validator::make($req->all(), [
				'name' => 'required',
				'colour_code' => 'required',
			], [
				'name.required' => 'Please fill the name field',
				'colour_code.required' => 'Please fill the color code field',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$IntakeStatus = model('IntakeStatus')::find($req->id);

			$IntakeStatus->update([
				'name' => $req->name,
				'colour_code' => $req->colour_code,
				'colour_class' => $req->colour_class,
				'updated_by' => $auth_user->id,
				'updated_at' => $carbon->now()
			]);

			return res_msg('Intake status updated successfully!');
		} else if ($name == "add_invoice_status") {

			$validator = Validator::make($req->all(), [
				'name' => 'required',
				'colour_code' => 'required',
			], [
				'name.required' => 'Please fill the name field',
				'colour_code.required' => 'Please fill the color code field',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			model('InvoiceStatus')::create([
				'name' => $req->name,
				'colour_code' => $req->colour_code,
				'added_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			return res_msg('Invoice status created successfully!');
		} else if ($name == "update_invoice_status") {

			$validator = Validator::make($req->all(), [
				'name' => 'required',
				'colour_code' => 'required',
			], [
				'name.required' => 'Please fill the name field',
				'colour_code.required' => 'Please fill the color code field',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$InvoiceStatus = model('InvoiceStatus')::find($req->id);

			$InvoiceStatus->update([
				'name' => $req->name,
				'colour_code' => $req->colour_code,
				'updated_by' => $auth_user->id,
				'updated_at' => $carbon->now()
			]);

			return res_msg('Invoice status updated successfully!');
		} else if ($name == "add_student_status") {

			$validator = Validator::make($req->all(), [
				'name' => 'required',
				'colour_code' => 'required',
			], [
				'name.required' => 'Please fill the name field',
				'colour_code.required' => 'Please fill the color code field',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			model('StudentStatus')::create([
				'name' => $req->name,
				'colour_code' => $req->colour_code,
				'added_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			return res_msg('Student status created successfully!');
		} else if ($name == "update_student_status") {

			$validator = Validator::make($req->all(), [
				'name' => 'required',
				'colour_code' => 'required',
			], [
				'name.required' => 'Please fill the name field',
				'colour_code.required' => 'Please fill the color code field',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$StudentStatus = model('StudentStatus')::find($req->id);

			$StudentStatus->update([
				'name' => $req->name,
				'colour_code' => $req->colour_code,
				'updated_by' => $auth_user->id,
				'updated_at' => $carbon->now()
			]);

			return res_msg('Student status updated successfully!');
		} else if ($name == "add_agent_status") {

			$validator = Validator::make($req->all(), [
				'name' => 'required',
				'colour_code' => 'required',
			], [
				'name.required' => 'Please fill the name field',
				'colour_code.required' => 'Please fill the color code field',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			model('AgentStatus')::create([
				'name' => $req->name,
				'colour_code' => $req->colour_code,
				'added_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			return res_msg('Agent status created successfully!');
		} else if ($name == "update_settings_agent_status") {
			
			$validator = Validator::make($req->all(), [
				'name' => 'required',
				'colour_code' => 'required',
			], [
				'name.required' => 'Please fill the name field',
				'colour_code.required' => 'Please fill the color code field',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$AgentStatus = model('AgentStatus')::find($req->id);

			$AgentStatus->update([
				'name' => $req->name,
				'colour_code' => $req->colour_code,
				'updated_by' => $auth_user->id,
				'updated_at' => $carbon->now()
			]);

			return res_msg('Agent status updated successfully!');
		}else if ($name == "setup_university_commission_type") {
			
			$validator = Validator::make($req->all(), [
				'commission_type_id' => 'required'
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$university = $auth_uni;

			$university->update([
				'commission_type_id' => $req->commission_type_id,
				'updated_by_id' => $auth_user->id,
				'updated_at' => $carbon->now()
			]);

			return res_msg('University commission setup successfully!', 200, ['university' => $university]);
		}else if ($name == "store_flat_commission") {
			

			$validator = Validator::make($req->all(), [
				'percentage' => 'numeric',
				'progression_percentage' => 'numeric'
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$university_commission_setting=model('UniCommissionSetting')::create([
				'commission_type_id' => $auth_uni->commission_type_id,
				'uni_id' => $auth_uni->id,
				'intake_id' => $req->intake_id,
				'course_level_id' => $req->course_level_id,
				'percentage' => $req->percentage,
				'progression_percentage' => $req->progression_percentage,
				'added_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);
			
			act_log([
				'code'=>'uni_commission',
				'model'=>$university_commission_setting,
				'action'=>'Add',
				'subject'=> "University commission created successfully",
				'user'=>$auth_user,
			]);

			return res_msg('University commission created successfully!', 200);
		}else if ($name == "update_flat_commission") {
			

			$validator = Validator::make($req->all(), [
				'percentage' => 'numeric',
				'progression_percentage' => 'numeric'
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$university_commission_setting = model('UniCommissionSetting')::find($req->id);
			
			$university_commission_setting->update([
				'commission_type_id' => $auth_uni->commission_type_id,
				'uni_id' => $auth_uni->id,
				'intake_id' => $req->intake_id,
				'course_level_id' => $req->course_level_id,
				'percentage' => $req->percentage,
				'progression_percentage' => $req->progression_percentage,
				'updated_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);
			
			act_log([
				'code'=>'uni_commission',
				'model'=>$university_commission_setting,
				'action'=>'Update',
				'subject'=> "University commission update successfully",
				'user'=>$auth_user,
			]);

			return res_msg('University commission update successfully!', 200);
		}else if ($name == "store_conditional_commission") {
			

			$validator = Validator::make($req->all(), [
				'student_min' => 'numeric',
				'student_max' => 'numeric',
				'percentage' => 'numeric',
				'progression_percentage' => 'numeric'
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$university_commission_setting=model('UniCommissionSetting')::create([
				'commission_type_id' => $auth_uni->commission_type_id,
				'uni_id' => $auth_uni->id,
				'intake_id' => $req->intake_id,
				'course_level_id' => $req->course_level_id,
				'percentage' => $req->percentage,
				'progression_percentage' => $req->progression_percentage,
				'student_min' => $req->student_min,
				'student_max' => $req->student_max,
				'added_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);
			
			act_log([
				'code'=>'uni_commission',
				'model'=>$university_commission_setting,
				'action'=>'Add',
				'subject'=> "University commission created successfully",
				'user'=>$auth_user,
			]);

			return res_msg('University commission created successfully!', 200);
		}else if ($name == "update_conditional_commission") {
			

			$validator = Validator::make($req->all(), [
				'student_min' => 'numeric',
				'student_max' => 'numeric',
				'percentage' => 'numeric',
				'progression_percentage' => 'numeric'
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$university_commission_setting = model('UniCommissionSetting')::find($req->id);
			
			$university_commission_setting->update([
				'commission_type_id' => $auth_uni->commission_type_id,
				'uni_id' => $auth_uni->id,
				'intake_id' => $req->intake_id,
				'course_level_id' => $req->course_level_id,
				'percentage' => $req->percentage,
				'progression_percentage' => $req->progression_percentage,
				'student_min' => $req->student_min,
				'student_max' => $req->student_max,
				'updated_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);
			
			act_log([
				'code'=>'uni_commission',
				'model'=>$university_commission_setting,
				'action'=>'Update',
				'subject'=> "University commission update successfully",
				'user'=>$auth_user,
			]);

			return res_msg('University commission update successfully!', 200);
		}else if ($name == "store_multiple_conditional_commission") {
			

			$validator = Validator::make($req->all(), [
				'student_min' => 'numeric',
				'student_max' => 'numeric',
				'percentage' => 'numeric',
				'progression_percentage' => 'numeric'
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$university_commission_setting=model('UniCommissionSetting')::create([
				'commission_type_id' => $auth_uni->commission_type_id,
				'uni_id' => $auth_uni->id,
				'intake_id' => $req->intake_id,
				'course_level_id' => $req->course_level_id,
				'percentage' => $req->percentage,
				'progression_percentage' => $req->progression_percentage,
				'student_min' => $req->student_min,
				'student_max' => $req->student_max,
				'flat_percentage' => $req->flat_percentage == 'true' ? 1 : 0,
				'added_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);
			
			act_log([
				'code'=>'uni_commission',
				'model'=>$university_commission_setting,
				'action'=>'Add',
				'subject'=> "University commission created successfully",
				'user'=>$auth_user,
			]);

			return res_msg('University commission created successfully!', 200);
		}else if ($name == "update_multiple_conditional_commission") {
			

			$validator = Validator::make($req->all(), [
				'student_min' => 'numeric',
				'student_max' => 'numeric',
				'percentage' => 'numeric',
				'progression_percentage' => 'numeric'
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$university_commission_setting = model('UniCommissionSetting')::find($req->id);
			
			$university_commission_setting->update([
				'commission_type_id' => $auth_uni->commission_type_id,
				'uni_id' => $auth_uni->id,
				'intake_id' => $req->intake_id,
				'course_level_id' => $req->course_level_id,
				'percentage' => $req->percentage,
				'progression_percentage' => $req->progression_percentage,
				'student_min' => $req->student_min,
				'student_max' => $req->student_max,
				'flat_percentage' => $req->flat_percentage == 'true' ? 1 : 0,
				'updated_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);
			
			act_log([
				'code'=>'uni_commission',
				'model'=>$university_commission_setting,
				'action'=>'Update',
				'subject'=> "University commission update successfully",
				'user'=>$auth_user,
			]);

			return res_msg('University commission update successfully!', 200);
		}elseif($name=="add_edit_status_group"){

			if($req->id){
	            $validation=validate_ajax([
	                'name'=>"required",
	                'active'=>"required",
	                'code'=>"nullable|unique:status_groups,code,{$req->id}"
	            ]);
	        }else{
				$validation=validate_ajax([
	                'name'=>"required",
	                'active'=>"required",
	                'code'=>'nullable|unique:status_groups'
	            ]);
	        }

            if($validation->error) return $validation->msg;

            if($req->id){

                $model=model('StatusGroup')::find($req->id);
                $msg="Status group updated successfully!.";

            }else{

                $model=new \App\Models\StatusGroup;
                $msg=["Status group added successfully!."];

                if($req->code){
                    $model->code=$req->code;
                }else $model->code=strtoupper(uniqid('SGP_'));

            }

            $model->fill($req->except('code','active'));

            if($req->active == 'true'){
            	$model->active = 1;
            }else{
            	$model->active = 0;
            }

            if($model->save()){
                return response(['msg'=>$msg]);
            }else{
                return response(['msg'=>'Form submission failed!, try again later.'], 403);
            }

        }elseif($name=="add_edit_status"){

        	if($req->id){
	            $validation=validate_ajax([
	                'status_group_id'=>'required',
	                'name'=>'required',
	                'active'=>"required",
	                'code'=>"nullable|unique:statuses,code,{$req->id}"
	            ]);
        	}else{
	            $validation=validate_ajax([
	                'status_group_id'=>'required',
	                'name'=>'required',
	                'active'=>"required",
	                'code'=>'nullable|unique:statuses'
	            ]);
        	}


            if($validation->error) return $validation->msg;

            if($req->id){

                $model=model('Status')::find($req->id);

                if(!$model->editable){
                    return response(['msg'=>'Sorry!, this status is not editable.'], 403);
                }

                $msg="Status updated successfully!.";

            }else{

                $model=new \App\Models\Status;
                $model->editable=1;

                if($req->code){
                    $model->code=$req->code;
                }else $model->code=strtoupper(uniqid('SS_'));

                $msg=["Status added successfully!."];

            }

            $model->fill($req->except('code','active'));

            if($req->active == 'true'){
            	$model->active = 1;
            }else{
				$model->active = 0;
            }

			$model->serial = $req->serial;

            if($model->save()){
                return response(['msg'=>$msg]);
            }else{
                return response(['msg'=>'Form submission failed!, try again later.'], 403);
            }

    } else if ($name == "bulk_agent_student_file_upload") {

			$validator = Validator::make($req->all(), [
				'file' => 'required|mimes:xlsx',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$file = $req->file('file');

			$bulk_agent_student_import = new BulkAgentStudentImport;

			$bulk_agent_student_import->import($file);

			$insert_data = $bulk_agent_student_import->export_data();

	        $validator = Validator::make($insert_data, [
	            'data_array'=> 'required|array',
	            'data_array.*.agent_ref_no' => 'required',
	            'data_array.*.first_name' => 'required',
	            'data_array.*.last_name' => 'required',
	            // 'data_array.*.start_date' => 'required|date|date_format:d-M-Y',
	            'data_array.*.start_date' => 'required|date',
	            'data_array.*.uni_ref_no' => 'required',
				'data_array.*.agent_company_id'=>'required'
	        ], [
				'data_array.*.start_date.required'=>'Given start date does not match with our intake list.',
				'data_array.*.start_date.date'=>'Given start date is invalid.',
				'data_array.*.agent_company_id.required'=>'Agent information is mission in given stident list.'
			]);

	        if ($validator->fails()) {

	            $errors = $validator->errors()->all();
	            return response(['msg' => $errors[0]], 422);
	        }
			
			foreach ($insert_data['data_array'] as $bulk_agent) {
				$bulk_agent_student = model('BulkAgentStudent')::create([
					'agent_ref_no' => $bulk_agent['agent_ref_no'],
					'first_name' => $bulk_agent['first_name'],
					'last_name' => $bulk_agent['last_name'],
					'start_date' => $bulk_agent['start_date'],
					'uni_ref_no' => $bulk_agent['uni_ref_no'],
					'intake_id' => $bulk_agent['intake_id'],
					'uni_id' => $auth_user->institute_id,
					'agent_company_id' => $bulk_agent['agent_company_id'],
					'added_by' => $auth_user->id,
					'created_at' => $carbon->now()
				]);
			}

			$universityIntake = model('UniversityIntake')::find($req->intake_id);
			$status = model('Status')::where(['active' => 1, 'code' => 'uploaded_bulk_student'])->first();

			$universityIntake->update([
				'bulk_verification_status_id' => $status->id,
				'updated_by' => $auth_user->id,
				'updated_at' => $carbon->now(),
			]);

			act_log([
				'code'=>'bulk_student_addition',
				'model'=>$bulk_agent_student,
				'action'=>'Add',
				'subject'=> count($insert_data['data_array']).' Bulk agent student added successfully!',
				'user'=>$auth_user,
			]);

			return res_msg('Bulk agent student Excel file imported successfully!', 201, [
				// 'imported_list' => $bulk_agent_student,
				'success' => true,
			]);

		} else if ($name == "bulk_agent_student_verify") {

			$as_submitted_status=get_status('as_submission_submitted');

			$bas=model('BulkAgentStudent')::find($req->id);

			$as=model('AgentStudent')::where([
				'uni_ref_no'=>$bas->uni_ref_no,
				'agent_company_id'=>$bas->agent_company_id,
				'intake_id'=>$bas->intake_id,
				'submission_status_id'=>$as_submitted_status->id
			])->first();

			if($as){

				$as->verified_at=$carbon->now();
				$as->update();

				$bas->verified_at=$carbon->now();
				$bas->duplicate_student_id=$as->id;
				$bas->update();

				$msg="Bulk student verified successfully!.";

				act_log([
					'code'=>'bulk_as_verified',
					'model'=>$as,
					'action'=>'Update',
					'subject'=>$msg,
					'user'=>$auth_user
				]);

				return res_msg($msg);

			}else{
				return res_msg('Sorry given student data do not match with our records.', 403);
			}

		} else if ($name == "update_email_settings") {

			$validator = Validator::make($req->all(), [
				// 'photo' => 'required|mimes:jpg,png,gif',
				// 'photo' => 'required',
				'body_content' => 'required',
				// 'footer_content' => 'required',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			// $photo = $req->file('photo');

			$emailSetting = model('EmailSetting')::find($req->id);

			$emailSetting->update([
				'photo' => $req->photo,
				'body_content' => $req->body_content,
				'footer_content' => $req->footer_content,
				'updated_by' => $auth_user->id,
				'updated_at' => $carbon->now()
			]);

			return res_msg('Email settings updated successfully!', 201, [
				'success' => true,
			]);

		} else if ($name == "update_university_profile_data") {

			$validator = Validator::make($req->all(), [
				// 'logo' => 'required|mimes:jpg,png,gif',
				// 'cover' => 'required|mimes:jpg,png,gif',
				'country_id' => 'required',
				'name' => 'required',
				'description' => 'required',
				'address' => 'required',
				'email' => 'required|email',
				'web_address' => 'required|url',
				'city' => 'required',
				'short_name' => 'required',
				'description' => 'required',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			// $logo = $req->file('logo');
			// $cover = $req->file('cover');

			$University = model('University')::find($req->id);

			$University->update([
				'country_id' => $req->country_id,
				'name' => $req->name,
				'description' => $req->description,
				'address' => $req->address,
				'email' => $req->email,
				'web_address' => $req->web_address,
				'contact_details' => $req->contact_details,
				'city' => $req->city,
				'post_code' => $req->post_code,
				'uni_type' => $req->uni_type,
				'short_name' => $req->short_name,
				'updated_by_id' => $auth_user->id,
				'updated_at' => $carbon->now()
			]);

			return res_msg('University profile updated successfully!', 201);

		} else if ($name == "update_bulk_student_verification") {

			$universityIntake = model('UniversityIntake')::find($req->id);

			$universityIntake->update([
				'bulk_verification_status_id' => $req->bulk_verification_status_id,
				'updated_by' => $auth_user->id,
				'updated_at' => $carbon->now()
			]);

			return res_msg('Verfication updated successfully!', 201);

		} else if ($name == "intake_wise_bulk_agent_student_verify") {

			$validator = Validator::make($req->all(), [
	            'intake_id' => 'required|exists:uni_intakes,id',
	        ]);

	        if ($validator->fails()) {

	            $errors = $validator->errors()->all();
	            return response(['msg' => $errors[0]], 422);
	        }
			
			$agent_students = model('AgentStudent')::where([
				'intake_id' => $req->intake_id,
			])
			->select('id', 'uni_ref_no', 'intake_id')
			->get();

			$bulkAgentStudent = model('BulkAgentStudent')::where([
				'intake_id' => $req->intake_id,
				'uni_id' => $auth_user->institute_id,
			])
			->whereNull('verified_at')
			->get();

			foreach($bulkAgentStudent as $bulk_student) {
				$student_exist = $agent_students->where(
					'intake_id', $bulk_student->intake_id
				)->where('uni_ref_no', $bulk_student->uni_ref_no)
				->first();

				if ($student_exist) {
					$student_exist->update([
						'verified_at' => $carbon->now()
					]);

					\DB::table('bulk_agent_students')->where('id', $bulk_student->id)->update([
						'duplicate_student_id' => $student_exist->id,
						'verified_at' => $carbon->now()
					]);
				}

			}
			
			$universityIntake = model('UniversityIntake')::find($req->intake_id);
			$status = model('Status')::where(['active' => 1, 'code' => 'bulk_student_verified'])->first();

			$universityIntake->update([
				// 'bulk_verification_status_id' => $req->status_id,
				'bulk_verification_status_id' => $status->id,
				'updated_by' => $auth_user->id,
				'updated_at' => $carbon->now()
			]);

			act_log([
				'code'=>'act_log_bulk_as_verified',
				'model'=>$universityIntake,
				'action'=>'Update',
				'subject'=>"Intake bulk student verified",
				'user'=>$auth_user
			]);
			
			return res_msg('Bulk agent student verfication done successfully!', 201);

		} elseif($name=="upload_uni_logo"){

			$validator = Validator::make($req->all(), [
				'image_file' => 'required|mimes:jpg,gif,png',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);

			}

			$aws_media=upload_aws_media($req->image_file, [
				'model'=>get_class($auth_uni),
				'model_id'=>$auth_uni->id
			]);

			if($auth_uni->logo_media_id){
				delete_aws_media($auth_uni->logo_media_id);
			}

			$auth_uni->logo_media_id=$aws_media->id;
			$auth_uni->update();

			return res_msg('University\'s logo uploaded successfully!.', 200, [
				'uni'=>$auth_uni
			]);

		} elseif($name=="upload_invitation_email_image"){

			$validator = Validator::make($req->all(), [
				'image_file' => 'required|mimes:jpg,gif,png',
				'invitation_email_id'=>'required'
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);

			}

			$invitation_email=model('EmailSetting')::find($req->invitation_email_id);

			if(empty($invitation_email)){
				return res_msg('Found no invitation email setting.', 403);
			}

			$aws_media=upload_aws_media($req->image_file, [
				'model'=>get_class($invitation_email),
				'model_id'=>$invitation_email->id
			]);

			if($invitation_email->image_media_id){
				delete_aws_media($invitation_email->image_media_id);
			}

			$invitation_email->image_media_id=$aws_media->id;
			$invitation_email->update();

			return res_msg('Invitation email image uploaded successfully!.', 200, [
				'image_url'=>$invitation_email->image_url
			]);

		} elseif($name=="upload_uni_cover"){

			$validator = Validator::make($req->all(), [
				'image_file' => 'required|mimes:jpg,gif,png',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);

			}

			$aws_media = upload_aws_media($req->image_file, [
				'model' => get_class($auth_uni),
				'model_id' => $auth_uni->id
			]);

			if($auth_uni->cover_media_id){
				delete_aws_media($auth_uni->cover_media_id);
			}

			$auth_uni->cover_media_id = $aws_media->id;
			$auth_uni->update();

			return res_msg('University\'s cover photo uploaded successfully!.', 200, [
				'uni' => $auth_uni
			]);

		} else if ($name == "update_agent_uni_status") {

			$AgentCompany = model('AgentCompany')::find($req->id);

			$status_active = get_status('uni_agent_status_approved');
			$status_pending = get_status('uni_agent_status_pending');

			if($AgentCompany->uni_status_id==$status_pending->id){

				$agent_user_doesnt_exist=model('User')::where([
					'institute_id'=>$AgentCompany->id,
					'user_type'=>'agent'
				])->doesntExist();

				if($agent_user_doesnt_exist){

					$agent_user = new \App\Models\User;
					$agent_user->name = $AgentCompany->name;
					$agent_user->email = $AgentCompany->email;
					$agent_user->password = \Hash::make('bangladesh123');
					$agent_user->user_type = 'agent';
					$agent_user->institute_id = $AgentCompany->id;
					$agent_user->save();

				}

			}

			$AgentCompany->update([
				'uni_status_id' => $req->uni_status_id,
				'uni_agent_status_reason' => $req->uni_agent_status_reason,
				'signed_up_at' => $status_active->code == $req->code ? now() : NULL,
				// 'updated_by' => $auth_user->id,
				'updated_at' => $carbon->now()
			]);

			if ($req->uni_agent_status_reason) {
				model('AgentRemark')::create([
					'agent_company_id' => $AgentCompany->id,
					'remarks' => $req->uni_agent_status_reason,
					'created_by' => $auth_user->id,
					'created_at' => $carbon->now(),
				]);
			}

			$status = get_status($req->code);

			$subject = '';

			if ($req->uni_agent_status_reason) {
				$subject = "$AgentCompany->name's status updated to $status->name with reason: $req->uni_agent_status_reason";
			} else {
				$subject = "$AgentCompany->name's status updated to $status->name";
			}

			act_log([
				'code'=>'agent_company_update',
				'model'=> $AgentCompany,
				'action'=>'Update',
				'subject'=> $subject,
				'user'=>$auth_user,
			]);

			return res_msg('Agent Status updated successfully!', 201);

		} elseif($name == "verify_unverified_agent_student"){

			$as_submitted_status=get_status('as_submission_submitted');							

			$as=model('AgentStudent')::where([
				'submission_status_id'=>$as_submitted_status->id
			])->find($req->id);

			$bas=model('BulkAgentStudent')::where([
				'uni_ref_no'=>$as->uni_ref_no,
				'agent_company_id'=>$as->agent_company_id,
				'intake_id'=>$as->intake_id
			])->first();

			if($bas){

				$as->verified_at=$carbon->now();
				$as->update();

				$bas->verified_at=$carbon->now();
				$bas->duplicate_student_id=$as->id;
				$bas->update();

				$msg="Bulk student verified successfully!.";

				act_log([
					'code'=>'bulk_as_verified',
					'model'=>$as,
					'action'=>'Update',
					'subject'=>$msg,
					'user'=>$auth_user
				]);

				return res_msg($msg);

			}else{
				return res_msg('Sorry given student data do not match with our records.', 403);
			}

		} else if ($name == "update_agent_info") {

			$validator = Validator::make($req->all(), [
				'name' => 'required',
				'email' => 'required',
				'country_id' => 'required',
				'contact_person' => 'required',
				'contact_email' => 'required',
				// 'region_id' => 'required',
				// 'contact_number' => 'required',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$domicile = '';
			$recruitment_market_type = '';
			
			if ($req->recruitment_market_type == '1') {
				$recruitment_market_type = 1;
				$domicile = $req->domicile == 'true' ? 1 : 0;
			} else if ($req->recruitment_market_type == '2') {
				$recruitment_market_type = 2;
				$domicile = $req->domicile == 'true' ? 1 : 0;
			}  else {
				$recruitment_market_type = 0;
				$domicile = NULL;
			}

			$agentCompany = model('AgentCompany')::find($req->id);
			$agentCompany->update([
				'uni_id' => $auth_user->institute_id,
				'name' => $req->name,
				'email' => $req->email,
				'country_id' => $req->country_id,
				'region_id' => $req->region_id,
				'territory_id' => $req->territory_id,
				// 'dob' => new Carbon($req->dob),
				'contact_person' => $req->contact_person,
				'contact_email' => $req->contact_email,
				'contact_number' => $req->contact_number,
				'agreement_renewable' => $req->agreement_renewable,
				'account_manager_id'=>$req->account_manager_id,
				'recruitment_market_type'=> $recruitment_market_type,
				'domicile'=> $domicile,
				'updated_at' => $carbon->now()
			]);

			model('RecruitmentMarket')::where('agent_company_id', $req->id)->delete();

			if ($req->recruitment_market_type == '1') {
				if ($req->recruitment_market_country_ids) {
					foreach($req->recruitment_market_country_ids as $country_id) {
						model('RecruitmentMarket')::create([
							'uni_id' => $auth_uni->id,
							'agent_company_id' => $agentCompany->id,
							'country_id' => $country_id,
							'created_by' => $auth_user->id,
							'created_at' => now(),
						]);
					}
				}
			}

			if ($req->recruitment_market_type == '2') {
				if ($req->recruitment_market_territory_ids) {
					foreach($req->recruitment_market_territory_ids as $territory_id) {
						$territoryMaps = model('TerritoryMap')::where('territory_id', $territory_id)->get();

						foreach ($territoryMaps as $territoryMap) {
							model('RecruitmentMarket')::create([
								'uni_id' => $auth_uni->id,
								'agent_company_id' => $agentCompany->id,
								'territory_id' => $territory_id,
								'country_id' => $territoryMap->country_id,
								'created_by' => $auth_user->id,
								'created_at' => now(),
							]);
						}
					}
				}
			}

			act_log([
				'code'=>'agent_company_update',
				'model'=> $agentCompany,
				'action'=>'Update',
				'subject'=> "$agentCompany->name's data updated",
				'user'=>$auth_user,
			]);

			return res_msg('Agent company data updated successfully!');

		} else if ($name == "update_agent_agreement") {

			$agentCompany = model('AgentCompany')::find($req->id);

			$agentCompany->update([
				'agreement_expiry' => new Carbon($req->agreement_expiry),
				'agreement_renewable' => $req->agreement_renewable,
				'updated_at' => $carbon->now()
			]);

			model('AgentAgreementHistory')::create([
				'uni_id' => $auth_user->institute_id,
				'agent_id' => $agentCompany->id,
				'expiry_date' => new Carbon($req->agreement_expiry),
				'updated_by' => $auth_user->id,
				'created_at' => $carbon->now()
			]);

			act_log([
				'code'=>'agent_company_update',
				'model'=> $agentCompany,
				'action'=>'Update',
				'subject'=> "$agentCompany->name's agreement expiry date extended till $req->agreement_expiry",
				'user'=>$auth_user,
			]);

			return res_msg('Agent agreement updated successfully!');

		} elseif($name=="save_agent_account_managers"){

			$v_rules=[
				'given_name'=>"required|string|max:255",
				'family_name'=>"required|string|max:255",
				'designation'=>"required|string|max:255",
				'region_id'=>"required|exists:regions,id",
				'countries'=>"required|array"
			];

			$v_msg=[
				'region_id.required'=>'Select a region form dropdown.'
			];

			if($req->id){

				$v_rules['id']="required|exists:agent_account_managers";
				$v_rules['email']="required|email|unique:agent_account_managers,email,{$req->id}";

				if($req->password){
					$v_rules['password']="string|confirmed|min:8";
				}

			}else{
				$v_rules['email']="required|email|unique:agent_account_managers";
				$v_rules['email']="required|email|unique:users";
				$v_rules['password']="required|string|confirmed|min:8";
			}

	        $validation=validate_ajax($v_rules, $v_msg);
            if($validation->error) return $validation->msg;

			if($req->id){

				$manager=model('AgentAccountManager')::find($req->id);
				$manager->fill($req->only(
					'given_name', 'family_name',
					'designation', 'email', 'region_id'
				));

				$user=$manager->user;

				$msg="Account manager information updated successfully!.";

			}else{

				$manager=new \App\Models\AgentAccountManager;
				$manager->uni_id=$auth_uni->id;
				$manager->added_by=$auth_user->id;

				$manager->fill($req->only(
					'given_name', 'family_name',
					'designation', 'email', 'region_id'
				));

				$user=model('User')::create([
					'email'=>$req->email,
					'name'=>$req->given_name.' '.$req->family_name,
					'user_type'=>'university',
					'institute_id'=>$auth_uni->id,
					'password'=>bcrypt($req->password)
				]);

				$manager->user()->associate($user);
				
				$msg="New agent account manager created successfully!.";
				
			}

			if($req->password && $user instanceof \App\Models\User){
				$user->password=bcrypt($req->password);
				$user->save();
			}

			$manager->save();
			$manager->countries()->sync($req->countries);

			return res_msg($msg);

		} elseif($name=="intake_email"){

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
		} elseif($name=="reset_user_password"){

			$validator = Validator::make($req->all(), [
				'password'=>'required|string|min:8|max:30|required_with:confirm_password|same:confirm_password',
				'confirm_password'=>'required|string|min:8|max:30',
			]);

			if($validator->fails()){
            
				$errors=$validator->errors()->all();
				return response(['msg'=>$errors[0]], 422);
	  
			}

			$user = model('User')::find($req->id);

			$user->password = Hash::make($req->password);
			$user->reset_password = 0;
			$user->update();

			// Permission Create for Univeristy Super Admin
			$permits = model('Permit')::where('active', 1)->get();
			$user_type_university = get_status('user_type_university');
			$super_admin_role = model('Role')::create([
				'user_type_id' => $user_type_university->id,
				'uni_id' => $auth_uni->id,
				'role_name' => 'Super Admin',
				'role_code' => 'uni_role_super_admin',
				'created_at' => now(),
			]);

			$userRole = model('UserRole')::create([
				'user_id' => $user->id,
				'role_id' => $super_admin_role->id,
				'created_at' => now(),
			]);

			foreach($permits as $permit) {
				model('RolePermit')::create([
					'role_id' => $super_admin_role->id,
					'permit_id' => $permit->id,
				]);

				model('UserPermission')::create([
					'user_id' => $user->id,
					'permission_id' => $permit->id,
				]);
			}
			
            $uni=$auth_uni;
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

			$user = model('User')::with('user_permissions.permission', 'university')->find($req->id);

			return res_msg('Password has been reset successfully!', 200, [
				'user'=>$user,
                'permission_disable' => config('permission.disable_role_permission'),
                'university'=>$user->university
			]);

		} else if ($name == "add_user_with_role") {

			$validator = Validator::make($req->all(), [
				'name' => 'required',
				'email' => 'required|email|unique:users',
				'password' => 'required|min:8',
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

			$user = model('User')::create([
				'name' => $req->name,
				'email' => $req->email,
				'password' => Hash::make($req->password),
				'user_type' => 'university',
				'institute_id' => $auth_uni->id,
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
			
			act_log([
				'code'=>'user_type_university_user',
				'model'=> $user,
				'action'=>'Add',
				'subject'=> 'User created in university',
				'user'=>$auth_user,
			]);

			return res_msg('User created successfully!');

		} else if ($name == "update_university_user_active_status") {

			$user = model('User')::find($req->id);

			$user->update([
				'active' => $req->active == 'true' ? 1 : 0,
			]);

			return res_msg('User active status updated successfully!');
			
		} else if ($name == "update_user_with_role") {

			$validator = Validator::make($req->all(), [
				'name' => 'required',
				'email' => 'required|email|unique:users,email,'.$req->id,
				// 'password' => 'required|min:8',
				'role_id' => 'required',
			], [
				'name.required' => 'Please fill the name filed',
				'email.required' => 'Please fill the email filed',
				// 'password.required' => 'Please fill the password filed',
				'role_id.required' => 'Please select role from role dropdown',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$user = model('User')::find($req->id);

			$user->update([
				'name' => $req->name,
				'email' => $req->email,
				// 'password' => Hash::make($req->password),
				'user_type' => 'university',
				'institute_id' => $auth_uni->id,
			]);

			if ($req->password) {
				$user->password = Hash::make($req->password);
				$user->save();
			}

			$userRole = model('UserRole')::where('user_id', $req->id)->first();

			if ($userRole) {
				$userRole->update([
					'user_id' => $user->id,
					'role_id' => $req->role_id,
				]);
			} else {
				$userRole = model('UserRole')::create([
					'user_id' => $user->id,
					'role_id' => $req->role_id,
					'created-at' => now(),
				]);
			}

			model('UserPermission')::where(['user_id' => $user->id])->delete();

			$permissions = model('RolePermit')::where('role_id', $req->role_id)->get();
			
			foreach($permissions as $permission) {

				model('UserPermission')::create([
					'user_id' => $user->id,
					'permission_id' => $permission->permit_id,
				]);

			}

			return res_msg('User updated successfully!');
			
		} else if ($name == "add_permits") {

			$validator = Validator::make($req->all(), [
				'type_id' => 'required',
				'permit_title' => 'required',
			], [
				'type_id.required' => 'Please select type',
				'permit_title.required' => 'Please fill the permit title field',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$user_type_university = get_status('user_type_university');

			$permit = model('Permit')::create([
				'user_type_id' => $user_type_university->id,
				'type_id' => $req->type_id,
				'parent_id' => $req->parent_id,
				'permit_title' => $req->permit_title,
				'permit_code' => $req->permit_code,
				'created_at' => $carbon->now()
			]);

			if (empty($req->permit_code)) {
				$permit->permit_code = 'uni_'.$permit->id;
				$permit->save();
			}

			return res_msg('Permision created successfully!');
		} else if ($name == "update_permits") {

			$validator = Validator::make($req->all(), [
				'type_id' => 'required',
				'permit_title' => 'required',
			], [
				'type_id.required' => 'Please select type',
				'permit_title.required' => 'Please fill the permit title field',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$permit = model('Permit')::find($req->id);

			$permit->update([
				'user_type_id' => $req->user_type_id,
				'type_id' => $req->type_id,
				'parent_id' => $req->parent_id,
				'permit_title' => $req->permit_title,
				'permit_code' => $req->permit_code,
				'active' => $req->active == 'true' ? 1 : 0,
				'updated_at' => $carbon->now()
			]);

			return res_msg('Permit updated successfully!');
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

			try {
				$role = model('Role')::create([
					'user_type_id' => $req->user_type_id,
					'role_name' => $req->role_name,
					'role_code' => $req->role_code,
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

		}elseif($name=="agent_student_submit_to_finance_office"){

			$io_status_completed = model('Status')::where('code', 'student_io_status_completed')->first();
			$AgentStudentList = model('AgentStudentList')::find($req->list_id);
			$AgentStudentList->io_status = $io_status_completed->id;
			$AgentStudentList->io_accepted_at = $carbon::now();
			$AgentStudentList->save();

			$agentStudentCount = model('AgentStudent')::where('list_id', $AgentStudentList->id)->count();
			
			act_log([
				'code'=>'agent_student_list',
				'model'=> $AgentStudentList,
				'action'=>'Update',
				'subject'=> 'List send from International Office to Finance Office',
				'user'=>$auth_user,
			]);

			return res_msg($agentStudentCount.' Students from this list successfully submitted to the Finance Office.');

		} else if($name=="agent_student_submit_to_confirm_list"){

			$fo_status_completed = get_status('student_fo_status_completed');

			$as_list = model('AgentStudentList')::find($req->list_id);
			$as_list->fo_status = $fo_status_completed->id;
			$as_list->fo_accepted_at = $carbon::now();
			$as_list->save();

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

		} else if($name=="all_agent_student_submit_confirm_list_to_agents"){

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
					
								postmark_tsn_email($mail_from, $user->email, $subject, $html_body);
	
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

			

		} else if($name=="agent_student_submit_to_agent"){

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
		
					postmark_tsn_email($mail_from, $user->email, $subject, $html_body);

				}

			}catch (\Exception $ex){
				$ex->getMessage();
			}

			return res_msg($agentStudentCount.' Students from this list successfully submitted to the Confirm List.');

		} else if ($name == "update_role_active_status") {

			$role = model('Role')::find($req->id);
			$role->update([
				'active' => $req->active == 'true' ? 1 : 0,
				'updated_at' => $carbon->now()
			]);

			return res_msg('Role active status updated successfully!');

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

			// if ($req->id) {

			// 	$userRole = model('UserRole')::where('role_id', $req->id)->first();
			// 	if ($userRole) {
			// 		model('UserPermission')::where([
			// 			'user_id' => $userRole->user_id,
			// 			'is_default' => 1,
			// 		])->delete();
		
			// 		$permissions = model('RolePermit')::where('role_id', $req->id)->get();
					
			// 		foreach($permissions as $permission) {
		
			// 			model('UserPermission')::create([
			// 				'user_id' => $userRole->user_id,
			// 				'permission_id' => $permission->permit_id,
			// 			]);
		
			// 		}
			// 	}
			// }


			return res_msg($msg);

		}elseif($name=="save_student_list_request"){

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

			$agent_users=model('User')::where([
				'active'=>1,
				'institute_id'=>cn($as_list, 'agent_company_id', NULL),
				'user_type'=>'agent'
			])->get();

			// $url = "{$auth_uni->samspay_url_for_agent}/#/communications/";
			$list_hash_id = hash_ids($as_list->id);
        	$intake_hash_id = hash_ids($as_list->intake_id);
			$url="{$auth_uni->samspay_url_for_agent}/#/intake-wise-student-list/{$list_hash_id}/{$intake_hash_id}/one";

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

			return res_msg('Communication message to agent submitted successfully.');

		} else if ($name == "multiple_uni_agent_student_excel_file_import") {

			$validator = Validator::make($req->all(), [
				'file' => 'required|mimes:xlsx'
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}


			$file = $req->file('file');

			$uni_agent_student_import = new UniAgentStudentImport;

			$uni_agent_student_import->import($file);

			$imported_list = $uni_agent_student_import->getImportedRows();

			return res_msg('Agent student Excel file imported successfully!', 201, [
				'success' => true,
				'imported_list' => $imported_list,
			]);

		}elseif($name=="mulitiple_uni_agent_student_store"){

	        $validator = Validator::make($req->all(), [
	            'agent_students'=> 'required|array',
	            'agent_students.*.agent_banner_code' => 'required',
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
	            'agent_students.*.funding_source' => 'required|string',
	        ], [
				'agent_students.*.agent_banner_code.required' => 'Please fill the banner code field.',
				'agent_students.*.uni_ref_no.required' => 'Please fill the uni ref no field.',
				'agent_students.*.first_name.required' => 'Please fill the first name field.',
				'agent_students.*.last_name.required' => 'Please fill the last name field.',
				'agent_students.*.dob.required' => 'Please fill the dob field.',
				'agent_students.*.country_id.required' => 'Please fill the country_id field.',
				'agent_students.*.subject.required' => 'Please fill the subject field.',
				'agent_students.*.course_level.required' => 'Please enter course_level number.',
				'agent_students.*.intake_month.required' => 'intake month Not match or empty.',
				'agent_students.*.intake_year.required' => 'intake year Not match or empty.',
				'agent_students.*.tuition_fee.required' => 'Please fill the tuition_fee field.',
			]);

	        if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$insert_data = [];
			$now=$carbon->now()->toDateTimeString();

			$status = model('Status')::where('code', 'as_submission_submitted')->first();

			foreach ($req->agent_students as $item) {

				$intake_month=\Carbon\Carbon::createFromFormat(
					'Y-m-d',
					$item['intake_year'].'-'.$item['intake_month'].'-01'
				)->toDateTimeString();

				$agentCompany = model('AgentCompany')::where('agent_code', $item['agent_banner_code'])->first();

				$AgentStudentList = model('AgentStudentList')::where([
					'intake_id' => $req->intake_id,
					'agent_company_id' => $agentCompany->id,
				])->first();

				if ($AgentStudentList) {
					act_log([
						'code'=>'agent_student_list',
						'model'=> $AgentStudentList,
						'action'=>'Update',
						'subject'=> 'Students added to the list',
						'user'=>$auth_user,
					]);
				} else {
					$AgentStudentList = model('AgentStudentList')::firstOrCreate([
						'intake_id' => $req->intake_id,
						'agent_company_id' => $agentCompany->id,
					], [
						'list_code' => gen_agent_student_list_code($agentCompany->id, $req->intake_id),
						'added_by' => $auth_user->id,
						'created_at' => $now
					]);

					act_log([
						'code'=> 'agent_student_list',
						'model'=> $AgentStudentList,
						'action'=>'Add',
						'subject'=> 'List has been created',
						'user'=>$auth_user,
					]);
				}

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
					'dob' => new Carbon($item['dob']),
					'funding_source'=>$funding_source,
					'country_id' => $item['country_id'],
					'subject' => $item['subject'],
					'course_level_id' => $item['course_level_id'],
					'tuition_fee' => $item['tuition_fee'],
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

				$duplicate_agent_students=model('AgentStudent')::where([
					'uni_ref_no'=>$student_info->uni_ref_no,
					['agent_company_id', '!=', $agentCompany->id]
				])->whereMonth(
					'intake_month', $item['intake_month']
				)->whereYear(
					'intake_month', $item['intake_year']
				)->get();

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

				}

			}

			return res_msg('Student Lists Successfully Uploaded!');

		}elseif($name=="save_student_list_req_comment"){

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

			$agent_users=model('User')::where([
				'active'=>1,
				'institute_id'=>cn($as_list_req, 'agent_student_list.agent_company_id', NULL),
				'user_type'=>'agent'
			])->get();

			$query = "";
			$url = "";

			if ($as_list_req->student_id) {
				$agent_student = model('AgentStudent')::find($as_list_req->student_id);
				$query = "uni_ref_no={$agent_student->uni_ref_no}&
				id={$agent_student->student_id}&
				list_id={$agent_student->list_id}&
				list_request_id={$as_list_req->id}&
				action=communication_request";

				$url="{$auth_uni->samspay_url_for_agent}/#/communications/query?".$query;
			} else {
				$query = "list_id={$as_list_req->list_id}&list_request_id={$as_list_req->id}&action=communication_request";
				$url="{$auth_uni->samspay_url_for_agent}/#/communications/query?".$query;
			}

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

			return res_msg('Communications reply submitted successfully!.');

		}elseif($name == "io_student_agent_tagged_status_update"){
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
						'agent_company_id' => $agentStudentList->agent_company_id,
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

		}elseif($name == "enroll_student_status_update"){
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

		}elseif($name == "payment_student_status_update"){
			$validator = Validator::make($req->all(), [
				'id' => 'required',
				'payment_status' => 'required',
				'code' => 'required',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}
			$data = model('AgentStudent')::find($req->id);
			$data->payment_status=$req->payment_status;
			$data->update();

			$subject = '';
			$status = model('Status')::find($req->payment_status);
			if ($req->swal_input) {
				$subject = "Finance Office updated on Uni Ref No: $req->uni_ref_no Payment Status to $status->name with remarks: $req->swal_input";
			} else {
				$subject = "Finance Office updated on Uni Ref No: $req->uni_ref_no Payment Status to $status->name";
			}

			act_log([
				'code'=>'student_payment_status_update',
				'model'=>$data,
				'action'=>'Update',
				'value'=> $req->code,
				'subject'=> $subject,
				'user'=>$auth_user,
			]);

			model('StatusRemarks')::updateOrCreate([
				'agent_student_id' => $req->id,
				'remarks_type' => 'payment',
				'stages' => 'FO',
			],[
				'agent_student_list_id' => $req->list_id,
				'status_id' => $req->payment_status,
				'remarks' => $req->swal_input,
				'added_by' => $auth_user->id,
				'added_at' => $carbon->now(),
			]);

			return res_msg('Agent status update Successfully!');
		} else if ($name == "update_agent_student_info") {

			$validator = Validator::make($req->all(), [
				'first_name' => 'required',
				'last_name' => 'required',
				'dob' => 'required',
				'course_level_id' => 'required',
				//'subject' => 'required',
				'tuition_fee' => 'required',
				// 'country_id' => 'required',

			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}
			
			$AgentStudent = model('AgentStudent')::find($req->id);
			$commission_overwrite = $AgentStudent->commission_overwrite;
			$commission_percentage_old = $AgentStudent->commission_percentage;
			$commission_percentage_new = $req->commission_percentage;

			$AgentStudent->update([
				// 'uni_id' => $auth_user->institute_id,
				'first_name' => $req->first_name,
				'last_name' => $req->last_name,
				'dob' => new Carbon($req->dob),
				'course_level_id' => $req->course_level_id,
				'programme_id' => $req->programme_id,
				'subject' => $req->subject,
				// 'country_id' => $req->country_id,
				'tuition_fee' => $req->tuition_fee,
				'scholarship' => $req->scholarship,
				'commissionable_tuition_fee' => $req->commissionable_tuition_fee,
				'commission_percentage' => $req->commission_percentage,
				'commission' => $req->commission,
				'domicile' => $req->domicile == 'true' ? 1 : 0,
				'updated_at' => $carbon->now()
			]);

			
			if ($commission_overwrite == 0 && $commission_percentage_old != $commission_percentage_new) {
				$AgentStudent->commission_overwrite = 1;
				$AgentStudent->save();
			}

			return res_msg('Data updated successfully!');

		} else if($name == "fo_student_status_update"){
			$validator = Validator::make($req->all(), [
				'id' => 'required',
				'finance_office_status' => 'required',
				'code' => 'required',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$data = model('AgentStudent')::find($req->id);
			$data->finance_office_status = $req->finance_office_status;
			$data->update();

			$subject = '';
			$status = model('Status')::find($req->finance_office_status);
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
				'agent_student_id' => $req->id,
				'remarks_type' => 'fo_status',
				'stages' => 'FO',
			],[
				'agent_student_list_id' => $req->list_id,
				'status_id' => $req->finance_office_status,
				'remarks' => $req->swal_input,
				'added_by' => $auth_user->id,
				'added_at' => $carbon->now(),
			]);

			return res_msg('Finance office status update Successfully!');

		} else if($name == "add_io_supervisor"){

			// $io_status_new = model('Status')::where('code', 'student_io_status_new')->first();
			$io_status_working = model('Status')::where('code', 'student_io_status_working')->first();

			$AgentStudentList = model('AgentStudentList')::find($req->id);
			// $AgentStudentList->io_supervisor_id = $req->agent_company['supervisor']['uni_user_id'];
			$AgentStudentList->io_supervisor_id = $req->io_supervisor_id;
			$AgentStudentList->io_status = $io_status_working->id;
			$AgentStudentList->io_accepted_at = Carbon::now();
			$AgentStudentList->update();

			// $AgentStudent = model('AgentStudent')::where('list_id', $AgentStudentList->id)->update([
			// 	'io_status' => $io_status_new->id
			// ]);

			act_log([
				'code'=>'student_io_status_working',
				'model'=>$AgentStudentList,
				'action'=>'Update',
				'subject'=> 'List has been accepted for International Office',
				'user'=>$auth_user,
			]);

			return res_msg('IO supervisor added  successfully!');

		} else if($name == "add_fo_supervisor"){

			// $fo_status_new = model('Status')::where('code', 'student_fo_status_new')->first();
			$fo_status_working = model('Status')::where('code', 'student_fo_status_working')->first();

			$AgentStudentList = model('AgentStudentList')::find($req->id);
			// $AgentStudentList->fo_supervisor_id = $req->agent_company['supervisor']['uni_user_id'];
			$AgentStudentList->fo_supervisor_id = $req->fo_supervisor_id;
			$AgentStudentList->fo_status = $fo_status_working->id;
			$AgentStudentList->fo_accepted_at = Carbon::now();
			$AgentStudentList->update();

			// $AgentStudent = model('AgentStudent')::where('list_id', $AgentStudentList->id)->update([
			// 	'finance_office_status' => $fo_status_new->id
			// ]);

			act_log([
				'code'=>'student_fo_status_working',
				'model'=>$AgentStudentList,
				'action'=>'Update',
				'subject'=> 'List has been accepted for Finance Office',
				'user'=>$auth_user,
			]);

			return res_msg('FO supervisor added  successfully!');

		} else if($name == "update_io_status_in_agent_student_list") {

			$AgentStudentList = model('AgentStudentList')::find($req->id);
			$AgentStudentList->io_status = $req->io_status;
			$AgentStudentList->update();

			// $AgentStudent = model('AgentStudent')::where('list_id', $AgentStudentList->id)->update([
			// 	'io_status' => $req->io_status
			// ]);

			$status = model('Status')::find($req->io_status);

			act_log([
				'code'=> $status->code,
				'model'=>$AgentStudentList,
				'action'=>'Update',
				'subject'=> 'IO status changed to '.$status->name,
				'user'=>$auth_user,
			]);

			return res_msg('Io status updated successfully!');

		} else if($name == "update_fo_status_in_agent_student_list") {

			$AgentStudentList = model('AgentStudentList')::find($req->id);
			$AgentStudentList->fo_status = $req->fo_status;
			$AgentStudentList->update();

			// $AgentStudent = model('AgentStudent')::where('list_id', $AgentStudentList->id)->update([
			// 	'fo_status' => $req->fo_status
			// ]);

			$status = model('Status')::find($req->fo_status);

			act_log([
				'code'=> $status->code,
				'model'=>$AgentStudentList,
				'action'=>'Update',
				'subject'=> 'FO status changed to '.$status->name,
				'user'=>$auth_user,
			]);

			return res_msg('FO status updated successfully!');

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

			/* $uni_users=model('User')::where([
				'active'=>1,
				'institute_id'=>$auth_user->institute_id
			])->get();

			\Notification::send(
				$uni_users,
				new \App\Notifications\StudentListRequest($comment)
			); */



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

		} else if($name=="review_finance_office_student_list"){
			$agentStudentList = new \stdCLass();
			foreach ($req->params as $key => $item) {
				// $AgentStudent = model('AgentStudent')::find($item['id']);
				// $AgentStudent->io_status = NULL;
				// $AgentStudent->save();

				$agentStudentList = model('AgentStudentList')::find($item['list_id']);
				$agentStudentList->io_status = NULL;
				$agentStudentList->io_review = 1;
				$agentStudentList->save();

			}

			if($req->reason){

				model('StatusRemarks')::updateOrCreate([
					'agent_student_list_id'=>$agentStudentList->id,
					'status_id'=>NULL,
					'agent_student_id'=>NULL,
					'stages'=>'FO',
					'remarks_type'=>'fo_review_remarks'
				], [
					'remarks'=>$req->reason,
					'added_by'=>$auth_user->id,
					'added_at'=>now()->toDateString()
				]);

			}

			$subject = '';
			if ($req->reason) {
				$subject = "List send back from Finance Office to International Office with reason: $req->reason";
			} else {
				$subject = 'List send back from Finance Office to International Office';
			}
			
			act_log([
				'code'=>'agent_student_list',
				'model'=> $agentStudentList,
				'action'=>'Update',
				'subject'=> $subject,
				'user'=>$auth_user,
			]);

			return res_msg('Send to review finance office student list data', 200);

		} else if($name=="set_notification_read_at"){

			$v=validate_ajax([
				'notification_id'=>'required|exists:notifications,id'
			]);

			if($v->error) return $v->msg;

			$auth_user->unreadNotifications()->where([
				'id'=>$req->notification_id
			])->update(['read_at' => now()]);

			return res_msg('Notification mark as read.');

		} else if($name == "agent_student_agent_tagged_from_dispute_list"){

			$agent_tagged_dr_status = get_status('student_io_status_tagged_dr');
			$agent_not_tagged_status = get_status('agent_tagged_status_not_tagged');
			$io_status_declined = get_status('student_io_status_declined');

			foreach($req->group_students as $item) {
				$student_not_tagged = model('AgentStudent')::where('id', $item['id'])
									->where('id', '!=', $req->id)
									->update([
										'agent_tagged_status' => $agent_not_tagged_status->id,
										'io_status' => $io_status_declined->id
									]);
				
				if ($item['id'] != $req->id) {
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

			$agentStudent = model('AgentStudent')::find($req->id);
			$agentStudent->duplicate_exists = 0;
			$agentStudent->agent_tagged_status = $agent_tagged_dr_status->id;
			$agentStudent->update();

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

			return res_msg('Student Tagged Successfully!');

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

			\Notification::send(
				$agent_users,
				new \App\Notifications\AsReqNotification($stu_req)
			);

			return res_msg('Student requirement added successfully!.');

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

			$agentStudentList = model('AgentStudentList')::find($req->list_id);

			model('StudentRemark')::create([
				'uni_id' => $auth_uni->id,
				'agent_company_id' => $agentStudentList ? $agentStudentList->agent_company_id : NULL,
				'as_list_id' => $req->list_id,
				'remarks' => $req->remarks,
				'remarks_type' => 'university',
				'added_by' => $auth_user->id,
			]);

			return res_msg('Student remarks added successfully!.');

		} else if($name=="assign_task_data_store"){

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
	
				postmark_tsn_email($mail_from, $user->email, $subject, $html_body);

			}

			return res_msg('Task inserted successfully!.');

		} else if($name=="assign_task_data_update"){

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
		
					postmark_tsn_email($mail_from, $user->email, $subject, $html_body);
	
				}

			}

			return res_msg('Task updated successfully!.');

		} else if($name=="save_task_remarks_data"){

			$validator = Validator::make($req->all(), [
				'remarks' => 'required',
			], [
				'remarks.required'=>'Please fill the remarks filed.',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$task = model('Task')::find($req->id);

			if ($req->remarks) {
				model('TaskRemark')::create([
					'task_id' => $task->id,
					'remarks' => $req->remarks,
					'created_by' => $auth_user->id,
					'created_at' => now(),
				]);
			}

			return res_msg('Remarks added successfully!.');

		} else if($name=="store_agent_student_list_visitor_information"){

			if ($req->list_id) {
				model('AgentStudentListVisitor')::updateOrCreate([
					'as_list_id' => $req->list_id,
					'visitor_id' => $auth_user->id,
				], [
					'visiting_time' => now(),
				]);

				return res_msg('New visitor added or updated successfully!.');
			}

		}elseif($name=="save_uni_commission"){

			return res_msg('Working....', 403);

			$comm_configs=[
				'flat_percentage'=>0,
				'flat_progression_percentage'=>0,
				'level_wise_comm'=>0,
				//'all_levels'=>0,
				//'level_ids'=>NULL,
				'country_ids'=>NULL,
				'region_ids'=>NULL,
				'agent_ids'=>NULL,
				'details'=>NULL,
				'level_wise_details'=>NULL
			];

			$v=validate_ajax([
				'id'=>'nullable|exists:uni_commission_configs',
				'intake_id'=>'required|exists:uni_intakes,id',
				'comm_type_id'=>'required|exists:uni_commission_types,id',
				'sub_comm_type_id'=>'nullable|exists:uni_commission_types,id',
			]);

			if($v->error) return $v->msg;

			if($req->sub_comm_type_id){
				if($req->sub_comm_type_id==6){
					if(empty($req->region_ids)){
						return res_msg('Please select at least one region for region wise commission.', 422);
					}else{
						$comm_configs['region_ids']=collect($req->region_ids)->map(function($v){
							return (Int) $v;
						});
					}
				}elseif($req->sub_comm_type_id==7){
					if(empty($req->country_ids)){
						return res_msg('Please select at least one country for country wise commission.', 422);
					}else{
						$comm_configs['country_ids']=collect($req->country_ids)->map(function($v){
							return (Int) $v;
						});
					}
				}elseif($req->sub_comm_type_id==8){
					if(empty($req->agent_ids)){
						return res_msg('Please select at least one agent for agent wise commission.', 422);
					}else{
						$comm_configs['agent_ids']=collect($req->agent_ids)->map(function($v){
							return (Int) $v;
						});
					}
				}else{
					return res_msg('Selected sub commission type do not match with our records.', 422);
				}
			}

			if($req->comm_type_id==1){

				$v=validate_ajax([
					'flat_percentage'=>'required|integer',
					'flat_progression_percentage'=>'nullable|integer'
				]);
	
				if($v->error) return $v->msg;

				$comm_configs['flat_percentage']=(Int) $req->flat_percentage;
				$comm_configs['flat_progression_percentage']=(Int) $req->flat_progression_percentage;

			}elseif(in_array($req->comm_type_id, [4, 5])){

				/* if($req->level_wise_comm==1 && $req->all_levels=='true'){

					$comm_configs['level_wise_comm']=1;
					$comm_configs['all_levels']=1;
					$comm_configs['level_ids']=NULL;

				}elseif($req->level_wise_comm==1){

					if(empty($req->level_ids)){
						return res_msg('Please select at least one course level.', 422);
					}

					$comm_configs['level_wise_comm']=1;
					$comm_configs['all_levels']=0;
					$comm_configs['level_ids']=collect($req->level_ids)->map(function($v){
						return (Int) $v;
					});

				} */

				if($req->level_wise_comm==1){

					$comm_configs['level_wise_comm']=1;

					$v=validate_ajax([
						'level_wise_details'=>'required|array',
						'level_wise_details.*.all_levels'=>'required|string|in:true,false',
						'level_wise_details.*.level_ids'=>'nullable',
						'level_wise_details.*.percentage_distributions'=>'required|array',
					]);
		
					if($v->error) return $v->msg;

					$lw_details=$req->level_wise_details;

					$comm_configs['level_wise_details']=[];

					foreach($lw_details as $lw_detail){

						if($lw_detail['all_levels']=='false' && empty($lw_detail['level_ids'])){
							return res_msg('Please select at least one level for level wise commission.', 422);
						}

						$v=Validator::make($lw_detail, [
							'percentage_distributions.*.stu_range_from'=>'required|integer',
							'percentage_distributions.*.stu_range_to'=>'required|integer',
							'percentage_distributions.*.percentage'=>'required|integer',
						], [
							'percentage_distributions.*.stu_range_from.required'=>'Please insert all student range from value.',
							'percentage_distributions.*.stu_range_from.integer'=>'Please insert all student range from value as an integer.',
							'percentage_distributions.*.stu_range_to.required'=>'Please insert all student range to value.',
							'percentage_distributions.*.stu_range_to.integer'=>'Please insert all student range to value as an integer.',
							'percentage_distributions.*.percentage.required'=>'Please insert all percentage  value.',
							'percentage_distributions.*.percentage.integer'=>'Please insert all percentage value as an integer.',
						]);
			
						if($v->fails()){			
							$errors = $v->errors()->all();
							return response(['msg' => $errors[0]], 422);
						}

						$casted_pds=[];
	
						foreach($lw_detail['percentage_distributions'] as $key=>$row){
		
							$overlapped=FALSE;
		
							foreach($lw_detail['percentage_distributions'] as $inner_key=>$inner_row){
		
								if($key!=$inner_key){
									if($row['stu_range_from'] > $inner_row['stu_range_from'] && $row['stu_range_from'] < $inner_row['stu_range_to']){
										$overlapped=TRUE;
									}elseif($row['stu_range_to'] > $inner_row['stu_range_from'] && $row['stu_range_to'] < $inner_row['stu_range_to']){
										$overlapped=TRUE;
									}
								}
		
								if($overlapped){
									return res_msg('Student\'s inserted from and to range value overlapping with multiple rows.', 422);
								}
		
							}
		
							array_push($casted_pds, [
								'stu_range_from'=>(Int) $row['stu_range_from'],
								'stu_range_to'=>(Int) $row['stu_range_to'],
								'percentage'=>(Int) $row['percentage']
							]);

						}

						$level_ids=NULL;

						if(!empty($lw_detail['level_ids'])){
							$level_ids=collect($lw_detail['level_ids'])->map(function($v){
								return (Int) $v;
							});
						}

						array_push($comm_configs['level_wise_details'], [
							'all_levels'=>$lw_detail['all_levels']=='true'?TRUE:FALSE,
							'level_ids'=>$level_ids,
							'percentage_distributions'=>$casted_pds
						]);

					} //$lw_details validation foreach

				}else{ //end of $req->level_wise_comm==1

					$v=validate_ajax([
						'details'=>'required|array',
						'details.*.stu_range_from'=>'required|integer',
						'details.*.stu_range_to'=>'required|integer',
						'details.*.percentage'=>'required|integer',
					], [
						'details.*.stu_range_from.required'=>'Please insert all student range from value.',
						'details.*.stu_range_from.integer'=>'Please insert all student range from value as an integer.',
						'details.*.stu_range_to.required'=>'Please insert all student range to value.',
						'details.*.stu_range_to.integer'=>'Please insert all student range to value as an integer.',
						'details.*.percentage.required'=>'Please insert all percentage  value.',
						'details.*.percentage.integer'=>'Please insert all percentage value as an integer.',
					]);
		
					if($v->error) return $v->msg;
	
					$casted_details=[];
	
					foreach($req->details as $key=>$row){
	
						$overlapped=FALSE;
	
						foreach($req->details as $inner_key=>$inner_row){
	
							if($key!=$inner_key){
								if($row['stu_range_from'] > $inner_row['stu_range_from'] && $row['stu_range_from'] < $inner_row['stu_range_to']){
									$overlapped=TRUE;
								}elseif($row['stu_range_to'] > $inner_row['stu_range_from'] && $row['stu_range_to'] < $inner_row['stu_range_to']){
									$overlapped=TRUE;
								}
							}
	
							if($overlapped){
								return res_msg('Student\'s inserted from and to range value overlapping with multiple rows.', 422);
							}
	
						}
	
						array_push($casted_details, [
							'stu_range_from'=>(Int) $row['stu_range_from'],
							'stu_range_to'=>(Int) $row['stu_range_to'],
							'percentage'=>(Int) $row['percentage']
						]);
	
					} //End of outer foreach
	
					$comm_configs['details']=$casted_details;
					
				}

			} //End of incremental and cumulative commission type.

			if($req->id){
				$uni_comm_configs=model('UniCommissionConfig')::find($req->id);
				$uni_comm_configs->editor_id=$auth_user->id;
				$msg="Selected commission configuration updated successfully.";
			}else{
				$uni_comm_configs=new \App\Models\UniCommissionConfig;
				$uni_comm_configs->uni_id=$auth_uni->id;
				$uni_comm_configs->creator_id=$auth_user->id;
				$msg="New commission configuration added successfully.";
			}

			$uni_comm_configs->fill($req->only(
				'intake_id',
				'comm_type_id',
				'sub_comm_type_id'
			));

			$uni_comm_configs->comm_configs=json_encode($comm_configs);
			$uni_comm_configs->save();

			return res_msg($msg);

		} else if($name=="draft_marketing_suite_data"){

			$validator = Validator::make($req->all(), [
				'campaign_name' => 'required',
				'subject' => 'required',
				'type' => 'required',
				// 'agent_company_ids' => 'required',
			], [
				'campaign_name.required'=>'Please fill the campaign name filed.',
				'subject.required'=>'Please fill the Subject filed.',
				// 'agent_company_ids.required'=>'Please select Recipients.',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			// $uni_agent_status_active = get_status('uni_agent_status_approved');

			$msEmail = model('MarketingSuiteEmail')::create([
				'campaign_name' => $req->campaign_name,
				'subject' => $req->subject,
				'header' => $req->header,
				'uni_id' => $auth_uni->id,
				'type' => $req->type,
				'recipients_status' => $req->recipients_status,
				// 'email_code' => $uni_agent_status_active->id == $req->recipients_status ? 'agent_invitation' : NULL,
				// 'deletable' => $uni_agent_status_active->id == $req->recipients_status ? 0 : 1,
				'total_receiver' => $req->total_receiver,
				'filter_query' => json_encode([
					'region_ids' => collect($req->region_ids)->map(function($v) {
						return (int) $v;
					}),
					'country_ids' => collect($req->country_ids)->map(function($v) {
						return (int) $v;
					}),
					'agent_company_select_all' => $req->agent_company_select_all,
				]),
				'draft_at' => now(),
				'created_by' => $auth_user->id,
				'created_at' => now(),
			]);

			if ($req->agent_company_select_all == 'true') {

				if ($req->type == 'university') {

					$users = model('User')::where([
						'active'=>'1',
						'user_type'=>'university',
						'institute_id'=>$auth_uni->id
					])->get();

					foreach($users as $key => $user) {
		
						model('MarketingSuiteEmailReceiver')::create([
							'ms_email_id' => $msEmail->id,
							'model' => get_class($user),
							'model_id' => $user->id,
							'name' => $user->name,
							'email' => $user->email,
							'created_at' => now(),
						]);
					}

				} else {
					$agent_ids = model('UniAgentCompany')::where([
						'uni_id'=>$auth_uni->id
					])->pluck('agent_company_id');
		
					$agentCompanies = model('AgentCompany')::whereIn(
						'id', $agent_ids->unique()
					);
	
					$agents = [];
	
					if ($req->recipients_status) {
						$agentCompanies->whereIn('uni_status_id', collect($req->recipients_status)->map(function($v) {
							return (int) $v;
						}));
					}
					
					if ($req->country_ids) {
						$country_ids = array_map( function($value) { return (int)$value; }, $req->country_ids);
						$agentCompanies->whereIn('country_id', $country_ids);
					}
					
					if ($req->region_ids) {
						$agentCompanies->whereIn('region_id', collect($req->region_ids)->map(function($v) {
							return (int) $v;
						}));
					}
	
					$agents = (clone $agentCompanies) ->get();
					$msEmail->total_receiver = $agentCompanies->count();
					$msEmail->save();
	
					foreach($agents as $agentCompany) {
	
						model('MarketingSuiteEmailReceiver')::create([
							'ms_email_id' => $msEmail->id,
							'model' => get_class($agentCompany),
							'model_id' => $agentCompany->id,
							'name' => $agentCompany->name,
							'email' => $agentCompany->email,
							'created_at' => now(),
						]);
					}
				}

			} else {

				if ($req->type == 'university') {
					foreach($req->agent_company_ids as $key => $value) {

						$user = model('User')::find($value);
		
						model('MarketingSuiteEmailReceiver')::create([
							'ms_email_id' => $msEmail->id,
							'model' => get_class($user),
							'model_id' => $user->id,
							'name' => $user->name,
							'email' => $user->email,
							'created_at' => now(),
						]);
					}
				} else {
					foreach($req->agent_company_ids as $key => $value) {

						$agentCompany = model('AgentCompany')::find($value);
		
						model('MarketingSuiteEmailReceiver')::create([
							'ms_email_id' => $msEmail->id,
							'model' => get_class($agentCompany),
							'model_id' => $agentCompany->id,
							'name' => $agentCompany->name,
							'email' => $agentCompany->email,
							'created_at' => now(),
						]);
					}
				}
			}

			// foreach($req->agent_company_ids as $key => $value) {

			// 	$agentCompany = model('AgentCompany')::find($value);

			// 	model('MarketingSuiteEmailReceiver')::create([
			// 		'ms_email_id' => $msEmail->id,
			// 		'model' => get_class($agentCompany),
			// 		'model_id' => $agentCompany->id,
			// 		'name' => $agentCompany->name,
			// 		'email' => $agentCompany->email,
			// 		'created_at' => now(),
			// 	]);
			// }

			return res_msg("{$msEmail->subject} campaign data saved successfully!.", 200, [
				'data' => $msEmail
			]);

		} else if($name=="draft_marketing_suite_email_section_data"){

			$section_validator = Validator::make($req->all(), [
				// 'sections' => 'required|array',
				// 'sections.*.title' => 'required',
				// 'sections.*.attachment' => 'nullable|file',
				'sections.*.body_text' => 'required',
				// 'sections.*.btn' => 'required',
				// 'sections.*.url' => 'required',
			], [
				// 'sections.*.title.required'=>'Please fill the Title filed.',
				// 'sections.*.attachment.required'=>'Please upload email image.',
				'sections.*.body_text.required'=>'Please fill the Email Body filed.',
				// 'sections.*.btn.required'=>'Please fill the Button Text filed.',
				// 'sections.*.url.required'=>'Please fill the Button Url filed.',
			]);

			if ($section_validator->fails()) {

				$errors = $section_validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$msEmail = model('MarketingSuiteEmail')::find($req->ms_email_id);

			// $MarketingSuiteEmailSection = model('MarketingSuiteEmailSection')::where('ms_email_id', $msEmail->id);
			// if ($MarketingSuiteEmailSection) {
			// 	$image_ids = (clone $MarketingSuiteEmailSection)->pluck('img_id');
			// 	foreach($image_ids as $image_id) {

			// 		delete_aws_media($image_id);
			// 	}

			// 	$MarketingSuiteEmailSection->delete();
			// }

			$footer_text = "$auth_uni->name, $auth_uni->address";

			foreach($req->sections as $item) {
				$section = model('MarketingSuiteEmailSection')::find($item['id']);
				if ($section) {
					
					if ($item['attachment'] == 'false' && $section->img_id) {
						delete_aws_media($section->img_id);
					}

					if ($item['attachment'] instanceof \Illuminate\Http\UploadedFile) {
						$aws_media = upload_aws_media($item['attachment']);
						if ($aws_media) {
							$section->img_id = $aws_media->id;
						}
					}

					$section->fill([
						'title' => $item['title'],
						'btn' => trim($item['btn']),
						'url' => trim($item['url']),
						'body_text' => $item['body_text'],
						// 'footer_text' => $item['footer_text'],
						'footer_text' => $footer_text,
						'updated_at' => now(),
					]);

					$section->save();
				} else {
					
					if ($item['attachment'] instanceof \Illuminate\Http\UploadedFile) {
						$aws_media = upload_aws_media($item['attachment']);
					}

					model('MarketingSuiteEmailSection')::create([
						'ms_email_id' => $msEmail->id,
						'title' => $item['title'],
						'btn' => $item['btn'],
						'url' => $item['url'],
						'img_id' => empty($aws_media) ? NULL : $aws_media->id,
						'body_text' => $item['body_text'],
						// 'footer_text' => $item['footer_text'],
						'footer_text' => $footer_text,
						'created_at' => now(),
					]);
				}
			}

			return res_msg("{$msEmail->subject} campaign data saved successfully!.");

		} else if($name=="update_marketing_suite_data"){

			$validator = Validator::make($req->all(), [
				'campaign_name' => 'required',
				'subject' => 'required',
				'type' => 'required',
				// 'agent_company_ids' => 'required',
			], [
				'campaign_name.required'=>'Please fill the campaign name filed.',
				'subject.required'=>'Please fill the Subject filed.',
				// 'agent_company_ids.required'=>'Please select Agent Compnay.',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$msEmail = model('MarketingSuiteEmail')::find($req->id);

			$msEmail->update([
				'campaign_name' => $req->campaign_name,
				'subject' => $req->subject,
				'header' => $req->header,
				'uni_id' => $auth_uni->id,
				'recipients_status' => $req->recipients_status,
				'total_receiver' => $req->total_receiver,
				'filter_query' => json_encode([
					'region_ids' => collect($req->region_ids)->map(function($v) {
						return (int) $v;
					}),
					'country_ids' => collect($req->country_ids)->map(function($v) {
						return (int) $v;
					}),
					'agent_company_select_all' => $req->agent_company_select_all,
				]),
				'updated_by' => $auth_user->id,
				'updated_at' => now(),
			]);

			$MarketingSuiteEmailReceiver = model('MarketingSuiteEmailReceiver')::where('ms_email_id', $req->id);
			$MarketingSuiteEmailReceiver->delete();

			if ($req->agent_company_select_all == 'true') {

				if ($req->type == 'university') {

					$users = model('User')::where([
						'active'=>'1',
						'user_type'=>'university',
						'institute_id'=>$auth_uni->id
					])->get();

					foreach($users as $key => $user) {
		
						model('MarketingSuiteEmailReceiver')::create([
							'ms_email_id' => $msEmail->id,
							'model' => get_class($user),
							'model_id' => $user->id,
							'name' => $user->name,
							'email' => $user->email,
							'created_at' => now(),
						]);
					}
					
				} else {
					$agent_ids = model('UniAgentCompany')::where([
						'uni_id'=>$auth_uni->id
					])->pluck('agent_company_id');
		
					$agentCompanies = model('AgentCompany')::whereIn(
						'id', $agent_ids->unique()
					);
	
					$agents = [];
	
					if ($req->recipients_status) {
						$agentCompanies->whereIn('uni_status_id', collect($req->recipients_status)->map(function($v) {
							return (int) $v;
						}));
					}
					
					if ($req->country_ids) {
						$country_ids = array_map( function($value) { return (int)$value; }, $req->country_ids);
						$agentCompanies->whereIn('country_id', $country_ids);
					}
					
					if ($req->region_ids) {
						$agentCompanies->whereIn('region_id', collect($req->region_ids)->map(function($v) {
							return (int) $v;
						}));
					}
	
					$agents = (clone $agentCompanies) ->get();
					$msEmail->total_receiver = $agentCompanies->count();
					$msEmail->save();
	
					foreach($agents as $agentCompany) {
	
						model('MarketingSuiteEmailReceiver')::create([
							'ms_email_id' => $msEmail->id,
							'model' => get_class($agentCompany),
							'model_id' => $agentCompany->id,
							'name' => $agentCompany->name,
							'email' => $agentCompany->email,
							'created_at' => now(),
						]);
					}
				}

			} else {

				if ($req->type == 'university') {

					foreach($req->agent_company_ids as $key => $value) {

						$user = model('User')::find($value);
		
						model('MarketingSuiteEmailReceiver')::create([
							'ms_email_id' => $msEmail->id,
							'model' => get_class($user),
							'model_id' => $user->id,
							'name' => $user->name,
							'email' => $user->email,
							'created_at' => now(),
						]);
					}
					
				} else {
					
					foreach($req->agent_company_ids as $key => $value) {

						$agentCompany = model('AgentCompany')::find($value);
		
						model('MarketingSuiteEmailReceiver')::create([
							'ms_email_id' => $msEmail->id,
							'model' => get_class($agentCompany),
							'model_id' => $agentCompany->id,
							'name' => $agentCompany->name,
							'email' => $agentCompany->email,
							'created_at' => now(),
						]);
					}
				}
			}

			return res_msg("{$msEmail->subject} campaign data saved successfully!.", 200, [
				'data' => $msEmail
			]);

		} else if($name=="update_email_template_marketing_suite_data"){

			$validator = Validator::make($req->all(), [
				'campaign_name' => 'required',
				'subject' => 'required',
				// 'agent_company_ids' => 'required',
			], [
				'campaign_name.required'=>'Please fill the campaign name filed.',
				'subject.required'=>'Please fill the Subject filed.',
				// 'agent_company_ids.required'=>'Please select Agent Compnay.',
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$msEmail = model('MarketingSuiteEmail')::find($req->id);

			$msEmail->update([
				'campaign_name' => $req->campaign_name,
				'subject' => $req->subject,
				'header' => $req->header,
				'uni_id' => $auth_uni->id,
				'recipients_status' => $req->recipients_status,
				'total_receiver' => $req->total_receiver,
				'filter_query' => json_encode([
					'region_ids' => collect($req->region_ids)->map(function($v) {
						return (int) $v;
					}),
					'country_ids' => collect($req->country_ids)->map(function($v) {
						return (int) $v;
					}),
				]),
				'updated_by' => $auth_user->id,
				'updated_at' => now(),
			]);

			act_log([
				'code'=>'act_log_email_template',
				'model'=>$msEmail,
				'action'=>'Update',
				'subject'=>'Email tempate Updated',
				'user'=>$auth_user,
			]);

			$MarketingSuiteEmailReceiver = model('MarketingSuiteEmailReceiver')::where('ms_email_id', $req->id);
			$MarketingSuiteEmailReceiver->delete();

			// foreach($req->agent_company_ids as $key => $value) {

			// 	$agentCompany = model('AgentCompany')::find($value);

			// 	model('MarketingSuiteEmailReceiver')::create([
			// 		'ms_email_id' => $msEmail->id,
			// 		'model' => get_class($agentCompany),
			// 		'model_id' => $agentCompany->id,
			// 		'name' => $agentCompany->name,
			// 		'email' => $agentCompany->email,
			// 		'created_at' => now(),
			// 	]);
			// }

			return res_msg("{$msEmail->subject} campaign data saved successfully!.", 200, [
				'data' => $msEmail
			]);

		} else if($name=="delete_marketing_suite_data"){			

			$marketingSuiteEmail = model('MarketingSuiteEmail')::where([
				'id' => $req->id,
				'deletable' => 1,
			])->delete();

			if ($marketingSuiteEmail) {
				
				$MarketingSuiteEmailReceiver = model('MarketingSuiteEmailReceiver')::where('ms_email_id', $req->id);
				$MarketingSuiteEmailReceiver->delete();

				$MarketingSuiteEmailSection = model('MarketingSuiteEmailSection')::where('ms_email_id', $req->id);
				$MarketingSuiteEmailSection->delete();

				return res_msg('Marketing suite email deleted successfully!.');
			}

		} else if($name=="send_mail_to_marketing_suite_receivers"){			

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
	
				postmark_tsn_email($mail_from, $user->email, $subject, $html_body);

			}

			return res_msg('Marketing suite email has been sent successfully!.');

		}elseif($name=="update_uni_comm_active_status"){

			$v=validate_ajax([
				'id'=>'required|exists:uni_commission_configs',
				'active_status'=>'required|string|in:yes,no'
			]);

			if($v->error) return $v->msg;

			$uc_config=model('UniCommissionConfig')::find($req->id);
			$uc_config->editor_id=$auth_user->id;
			$uc_config->updated_at=now()->toDateTimeString();

			if($req->active_status=='yes'){

				$active_comm_exists=model('UniCommissionConfig')::where([
					['id', '!=', $uc_config->id],
					'intake_id'=>$uc_config->intake_id,
					'active'=>1
				])->exists();

				if($active_comm_exists){
					return res_msg('An active university commission configuration already exists under this intake. Please de-activate those commission configuration first.', 403);
				}

				$uc_config->active=1;

			}else $uc_config->active=0;

			if($uc_config->update()){
				return res_msg('Commission configuration active status updated successfully!.');
			}else{
				return res_msg('Failed to process this request try again later.');
			}

		}elseif($name=="save_uni_commission_v2"){

			//info($req->all());

			try{

				$process_comm=new \App\Helpers\ProcessCommission(
					$req->intake_id, $req->comm_type_id
				);

				if($req->id){
					$process_comm->setId($req->id);
					$msg="Selected commission configuration updated successfully.";
				}else{
					$msg="New commission configuration added successfully.";
				}

				$process_comm->setConfigTypes($req->config_types);

				if($process_comm->saveUniComm($auth_user)){
					return res_msg($msg);
				}else{
					return res_msg('Request submission failed please try again later.', 403);
				}
				
			}catch(\Exception $ex){
				info($ex->getLine());
				return res_msg($ex->getMessage(), 403);
			}

		} else if ($name == "verify_agent_bank_account_information") {

			$bankAccountInformation = model('BankAccountInformation')::with('country')->find($req->id);

			$bankAccountInformation->update([
				'verified_by' => $auth_user->id,
				'verified_at' => $carbon->now()
			]);

			return res_msg('Agent Bank account verified successfully!', 200, [
				'bank_item_data' => $bankAccountInformation
			]);
		} else if ($name == "make_agent_bank_account_primary") {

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
		} else if ($name == "store_territory_data") {
			
			$validator = Validator::make($req->all(),[
					'name' => 'required',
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

			return res_msg('Territory created successfully!');

		} else if ($name == "update_territory_data") {
			
			$validator = Validator::make($req->all(),[
					'name' => 'required',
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

			$territory->update([
				'name' => $req->name,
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

			return res_msg('Territory updated successfully!');

		} else if ($name == "delete_territory_data") {

			$territory = model('Territory')::find($req->id);
			$territory->delete();

			model('TerritoryMap')::where('territory_id', $req->id)->delete();

			return res_msg('Territory deleted successfully!');

		} elseif($name=="delete_uni_comm_config"){

			$v=validate_ajax([
				'id'=>'required|exists:uni_commission_configs'
			]);

			if($v->error) return $v->msg;

			$deleted=model('UniCommissionConfig')::where([
				'id'=>$req->id,
				'active'=>0
			])->delete();

			if($deleted){
				return res_msg('Commission configuration deleted successfully!.');
			}else{
				return res_msg('Sorry! invalid delete request.', 403);
			}

		} else if($name=="store_agent_remarks"){

			$validator = Validator::make($req->all(), [
				'remarks' => 'required',
				'agent_company_id' => 'required',
			], [
				'remarks.required'=>'Please enter remarks.',
				'agent_company_id.required'=>'Agent compnay id not found'
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			model('AgentRemark')::create([
				'agent_company_id' => $req->agent_company_id,
				'remarks' => $req->remarks,
				'created_by' => $auth_user->id,
				'created_at' => now(),
			]);

			return res_msg('Agent remarks added successfully!.');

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
				'model'=>'App\Models\AgentStudent'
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

			$bulk_import=new \App\Imports\UniStudentBulkImport($intakes, $agents,	[
				'intake'=>$intake,
				'user'=>$auth_user,
				'bi_log'=>$bi_log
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
				'user'=>$auth_user,
			]);

			return res_msg('Imported bulk agent student\'s list.', 200, [
				'import_result'=>TRUE
			]);

		}elseif($name=="assign_agent_account_manager"){

			$validator = Validator::make($req->all(), [
				'agent_id' => 'required',
				'uni_user_id'=>'required'
			]);

			if($validator->fails()){
				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$agent=model('AgentCompany')::find($req->agent_id);

			if(empty($agent)){
				return res_msg('Please select a valid agent company', 422);
			}

			$uni_user=model('User')::where([
				'id'=>$req->uni_user_id,
				'institute_id'=>$auth_uni->id,
				'user_type'=>'university'
			])->first();

			if(empty($uni_user)){
				return res_msg('Please select an account manager from dropdown.', 422);
			}

			$agent->update([
				'account_manager_id'=>$uni_user->id
			]);

			return res_msg("{$uni_user->name} assigned as account manager on {$agent->name} agent.");

		} else if ($name == "delete_agent_company") {
			model('AgentCompany')::find($req->id)->delete();

			return res_msg('Agent company deleted successfully');
		} else if ($name == "set_defualt_uni_intake_for_user") {

			model('UniDashboardDefaultIntake')::updateOrCreate(
				[
					'uni_id' =>  $auth_uni->id,
					'user_id' =>  $auth_user->id
				],
				[
					'intake_id' => $req->intake_id,
					'update' => now()
				]
			);

			return res_msg('Default intake has been set successfully!.');
		} else if ($name == "delete_agent_remark") {
			model('AgentRemark')::find($req->id)->delete();

			return res_msg('Agent remark deleted successfully');
		} else if($name=="update_agent_remarks"){

			$validator = Validator::make($req->all(), [
				'remarks' => 'required',
				'agent_company_id' => 'required',
			], [
				'remarks.required'=>'Please enter remarks.',
				'agent_company_id.required'=>'Agent compnay id not found'
			]);

			if ($validator->fails()) {

				$errors = $validator->errors()->all();
				return response(['msg' => $errors[0]], 422);
			}

			$agentRemark = model('AgentRemark')::find($req->id);
			$agentRemark->update([
				'remarks' => $req->remarks,
				'created_by' => $auth_user->id,
				'created_at' => now(),
			]);

			return res_msg('Agent remarks updated successfully!.');

		}

		return response(['msg' => 'Name argument not specified.'], 403);
	}
}
