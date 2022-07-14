<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Agent\StudentListExport;
use App\Exports\University\AgencyExport;
use App\Exports\Agent\AgentStudentExport;
use App\Exports\Agent\ManageStudentExport;
use App\Exports\Agent\StudentSubmittedListExport;
use App\Exports\University\AdvancedStudentExport;
use App\Exports\University\IntakeWiseAgentExport;
use App\Exports\University\ConfirmedStudentExport;
use App\Exports\University\FinanceOfficeStudentExport;
use App\Exports\University\UniversityAgentStudentReport;
use App\Exports\University\InternationalOfficeStudentExport;

class DownloadController extends Controller{

    public function index(Request $req, $name, $hash_args){

        $hashids = new \Hashids\Hashids('sams_pay_export_hash_salt', 30);
        $args = $hashids->decode($hash_args);
        // dd($args);
        if($name == 'agent_students_export_excel'){
            if(empty($args[0])){
                abort(404);
            }
			$query=model('AgentStudent')::with(
				'country','course_level_data', 'submission_status', 'programme'
			)->where(
				'agent_company_id', $args[0]
			);

			$searchingData = new \stdClass;
			$searchingData->heading = 'Manage Students List';
			$searchingData->uni_ref_no = $req->uni_ref_no;
			$searchingData->first_name = $req->name;
			$searchingData->last_name = $req->last_name;
			$searchingData->course_level = '';
			$searchingData->country = '';
			$searchingData->intake_name = '';
            
            
            foreach($req->all() as $key=> $value){
                if($value == "null"){
                    $req->$key= NULL;
                }
            }

			if ($req->country_id) {
				$country = model('Country')::find($req->country_id);
				$searchingData->country = $country ? $country->name : '';

				$query->where('country_id', $req->country_id);
			}

			if ($req->course_level_id) {
				$courseLevel = model('CourseLevel')::find($req->course_level_id);
				$searchingData->course_level = $courseLevel ? $courseLevel->name : '';
				$query->where('course_level_id', $req->course_level_id);
			}

			if ($req->intake_id) {
				$intake = model('UniversityIntake')::find($req->intake_id);
				$searchingData->intake_name = $intake ? $intake->name : '';
				$query->where('intake_id', $req->intake_id);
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

			$auth_user = model('User')::find($req->auth_id);
			$searchingData->generated_by = $auth_user->name;
			$searchingData->generated_at =  date("d M Y H:i:s a");

			$uniAgentCompany = model('UniAgentCompany')::where('agent_company_id', $auth_user->institute_id)->first();

			$university = model('University')::find($uniAgentCompany->uni_id);
			$searchingData->university = $university->name;

            return Excel::download(new ManageStudentExport($studentList, $searchingData), 'manage_student_list-'.date("d-m-Y-H:i:s").'.xlsx');

        } else if($name == 'agent_students_by_intake_export_excel'){
            if(empty($args[0])){
                abort(404);
            }
			$query=model('AgentStudent')::with(
				'country','course_level_data', 'submission_status', 'programme'
			)->where(
				'agent_company_id', $args[0]
			);

			$searchingData = new \stdClass;
			$searchingData->heading = 'Student List By Intake';
			$searchingData->uni_ref_no = $req->uni_ref_no;
			$searchingData->first_name = $req->name;
			$searchingData->last_name = $req->last_name;
			$searchingData->course_level = '';
			$searchingData->country = '';
			$searchingData->intake_name = '';
            
            
            foreach($req->all() as $key=> $value){
                if($value == "null"){
                    $req->$key= NULL;
                }
            }

			if ($req->country_id) {
				$country = model('Country')::find($req->country_id);
				$searchingData->country = $country ? $country->name : '';

				$query->where('country_id', $req->country_id);
			}

			if ($req->course_level_id) {
				$courseLevel = model('CourseLevel')::find($req->course_level_id);
				$searchingData->course_level = $courseLevel ? $courseLevel->name : '';
				$query->where('course_level_id', $req->course_level_id);
			}

			if ($req->intake_id) {
				$intake = model('UniversityIntake')::find($req->intake_id);
				$searchingData->intake_name = $intake ? $intake->name : '';
				$query->where('intake_id', $req->intake_id);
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

			$auth_user = model('User')::find($req->auth_id);
			$searchingData->generated_by = $auth_user->name;
			$searchingData->generated_at =  date("d M Y H:i:s a");

			$uniAgentCompany = model('UniAgentCompany')::where('agent_company_id', $auth_user->institute_id)->first();

			$university = model('University')::find($uniAgentCompany->uni_id);
			$searchingData->university = $university->name;

            return Excel::download(new ManageStudentExport($studentList, $searchingData), 'student_list_by_intake-'.date("d-m-Y-H:i:s").'.xlsx');

        } else if($name == 'agent_submitted_unsubmitted_students_export_excel'){
            if(empty($args[0])){
                abort(404);
            }
			$query=model('AgentStudent')::with(
				'country','course_level_data', 'submission_status', 'programme'
			)->where(
				'agent_company_id', $args[0]
			);

			$searchingData = new \stdClass;
			$searchingData->heading = 'Submitted & Unsubmitted Student List By Intake';
			$searchingData->uni_ref_no = $req->uni_ref_no;
			$searchingData->first_name = $req->name;
			$searchingData->last_name = $req->last_name;
			$searchingData->course_level = '';
			$searchingData->country = '';
			$searchingData->intake_name = '';
            
            
            foreach($req->all() as $key=> $value){
                if($value == "null"){
                    $req->$key= NULL;
                }
            }

			if ($req->country_id) {
				$country = model('Country')::find($req->country_id);
				$searchingData->country = $country ? $country->name : '';

				$query->where('country_id', $req->country_id);
			}

			if ($req->course_level_id) {
				$courseLevel = model('CourseLevel')::find($req->course_level_id);
				$searchingData->course_level = $courseLevel ? $courseLevel->name : '';
				$query->where('course_level_id', $req->course_level_id);
			}

			if ($req->intake_id) {
				$intake = model('UniversityIntake')::find($req->intake_id);
				$searchingData->intake_name = $intake ? $intake->name : '';
				$query->where('intake_id', $req->intake_id);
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

			$auth_user = model('User')::find($req->auth_id);
			$searchingData->generated_by = $auth_user->name;
			$searchingData->generated_at =  date("d M Y H:i:s a");

			$uniAgentCompany = model('UniAgentCompany')::where('agent_company_id', $auth_user->institute_id)->first();

			$university = model('University')::find($uniAgentCompany->uni_id);
			$searchingData->university = $university->name;

            return Excel::download(new ManageStudentExport($studentList, $searchingData), 'submitted_and_unsubmitted_student_list_by_intake-'.date("d-m-Y-H:i:s").'.xlsx');

        } else if($name =="intake_wise_agent_list"){
            if(empty($args[0]) && empty($args[1])){
                abort(404);
            }

            $intake=model('UniversityIntake')::where([
				'id'=>$args[0],
				'uni_id'=>$args[1]
			])->first();
			
			$searchingData = new \stdClass;
			$searchingData->agent_code = $req->agent_code;
			$searchingData->agent_name = $req->agent_name;
			$searchingData->region = '';
			$searchingData->country = '';
			$searchingData->uni_ref_no = $req->uni_ref_no;
			$searchingData->list_id = $req->list_id;
			$searchingData->acc_manager = '';
			$searchingData->intake_name = $intake->name;
			$searchingData->issue_type = '';
			$searchingData->list_status = '';
			$searchingData->total_projected_commission = 0;

	        $qb=model('AgentStudentList')::with(
				'agent_company.country', 
				'agent_company.assigned_account_manager'
			)->where(
	            'intake_id', $args[0]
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
				
				$region = model('Region')::find($req->region_id);
				$searchingData->region = $region->title;

				$countryIds = model('RegionsCountry')::where([
					'region_id' => $req->region_id,
					'uni_id' => $intake->uni_id,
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

				$country = model('Country')::find($req->country_id);
				$searchingData->country = $country->name;

				$agentCompanyIds = model('AgentCompany')::where('country_id', $req->country_id)->pluck('id');
				if ($agentCompanyIds) {
					$qb->whereIn('agent_company_id', $agentCompanyIds);
				} else {
					$qb->where('id', NULL);
				}
			}
			
			if ($req->account_manager_id) {

				$acc_manager = model('AgentAccountManager')::find($req->account_manager_id);
				$searchingData->acc_manager = $acc_manager->given_name. ' ' .$acc_manager->family_name;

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
				$searchingData->issue_type = 'All';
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
						$searchingData->issue_type = 'With Issue';
					} else if($req->issue_type == 'no_issue' && $studentCount == $verifiedStudentCount) {
						array_push($issue_related_list_ids, $item_list_id->id);
						$searchingData->issue_type = 'No Issues';
					}
				}
			}

			$qb->whereIn('id', $issue_related_list_ids);
			
			if ($req->status == 'io_status') {
				$qb->whereNull('io_status')->whereNull('fo_status')->whereNull('cl_status');
				$searchingData->list_status = 'IO';
			}
			
			if ($req->status == 'fo_status') {
				$qb->whereNotNull('io_status')->whereNull('fo_status')->whereNull('cl_status');
				$searchingData->list_status = 'FO';
			}
			
			if ($req->status == 'cl_status') {
				$qb->whereNotNull('io_status')->whereNotNull('fo_status')->whereNull('cl_status');
				$searchingData->list_status = 'CL';
			}
			
			if ($req->status == 'in_status') {
				$qb->whereNotNull('fo_status')->whereNotNull('cl_status')->whereNotNull('cl_status');
				$searchingData->list_status = 'IN';
			}
			
			if ($req->status == 'ir_status') {
				$qb->whereNotNull('fo_status')->whereNotNull('cl_status')->whereNotNull('in_status');
				$searchingData->list_status = 'IR';
			}
			
			if ($req->status == 'ip_status') {
				$qb->whereNotNull('fo_status')->whereNotNull('cl_status')->whereNotNull('in_status')->whereNotNull('ir_status');
				$searchingData->list_status = 'IP';
			}
			
			if ($req->status == 'pd_status') {
				$qb->whereNotNull('fo_status')->whereNotNull('cl_status')->whereNotNull('in_status')->whereNotNull('ir_status')->whereNotNull('pd_status');
				$searchingData->list_status = 'PD';
			}

	        $qbd=$qb->get();

	        $result=[];

	        foreach($qbd as $row){
				

	        	$agentstudents = model('AgentStudent')::where([
					'intake_id'=>$args[0],
					'agent_company_id'=>$row->agent_company_id,
					'submission_status_id'=>$as_submitted_status->id
				]);

	        	$students=(clone $agentstudents)->first();
				$studentCount = (clone $agentstudents)->count();
				$verifiedStudentCount = (clone $agentstudents)->whereNotNull('verified_at')->count();

	        	$bulkVerifiedStudents = model('BulkAgentStudent')::where([
					'agent_company_id' => $row->agent_company_id,
					'intake_id' => $args[0]
				])->WhereNotNull('verified_at')->get();
				
	        	$bulkVerifiedStudentsCount=$bulkVerifiedStudents->count();

	        	/* if(empty($students)){
	        		$students=[];
	        	} */

				$sqb=model('AgentStudent')::where([
					'intake_id'=>$intake->id,
					'agent_company_id'=>$row->agent_company_id,
					'submission_status_id'=>$as_submitted_status->id
				]);

				$students=(clone $sqb)->first();

				$studentCount = (clone $sqb)->count();

				$io_status_completed = get_status('student_io_status_completed');

				$total_student_count_without_io_status = (clone $sqb)->count();
				$total_student_count_io_status_null = (clone $sqb)->whereNull('io_status')->count();

				if ($total_student_count_without_io_status == $total_student_count_io_status_null) {
					$projected_comm = (clone $sqb)->sum('commission');
				} else {
					$projected_comm = (clone $sqb)->where('io_status', $io_status_completed->id)->sum('commission');
				}
				
				$searchingData->total_projected_commission += $projected_comm;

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
				$tmp['account_manager']=$row->agent_company->assigned_account_manager->name ?? '';
				$tmp['projected_comm']= $projected_comm;
				$tmp['agent_name']=@$row->agent_company->name;
				$tmp['agent_code']=@$row->agent_company->agent_code;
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
				$tmp['accepted_date'] = empty($students->created_at)?NULL:$students->created_at;$tmp['io_status'] = $row->io_status;
				$tmp['fo_status'] = $row->fo_status;
				$tmp['cl_status'] = $row->cl_status;
				$tmp['in_status'] = $row->in_status;
				$tmp['ir_status'] = $row->ir_status;
				$tmp['pd_status'] = $row->pd_status;
				$tmp['stage'] = $stage;
	            array_push($result, $tmp);

	        }

			$auth_user = model('User')::find($req->auth_id);
			$searchingData->generated_by = $auth_user->name;
			$searchingData->generated_at =  date("d M Y H:i:s a");

			$university = model('University')::find($auth_user->institute_id);
			$searchingData->university = $university->name;

            return Excel::download(new IntakeWiseAgentExport($result, $searchingData), 'agent_lists_by_intake-'.date("d-m-Y-H:i:s").'.xlsx');

        } else if($name =="international_office_student_list"){
            if(empty($args[0]) && empty($args[1])){
                abort(404);
            }

			$list_code_info = model('AgentStudentList')::with('agent_company', 'intake')->where('id', $args[0])->first();

			if(empty($list_code_info)){
				abort(404);
			}

	        $qb = model('AgentStudent')::with(
				'approval_status',
				'course_level_data',
				'related_tagged_status',
				'related_student_enrollment_status',
				'related_io_status',
				'payment_status_data',
				'finance_office_status_data',
				'programme',
			)->where([
	            'agent_company_id' => $list_code_info->agent_company_id,
	            'list_id' => $args[0],
			]);

			$searchingData = new \stdClass;
			$searchingData->col_number = 13;
			$searchingData->uni_ref_no = $req->uni_ref_no;
			$searchingData->first_name = $req->first_name;
			$searchingData->last_name = $req->last_name;
			$searchingData->course_level = '';
			$searchingData->country = '';
			$searchingData->funding_source = '';
			$searchingData->tagged = '';
			$searchingData->verification_status = '';
			$searchingData->agent_status = '';
			$searchingData->student_status = '';
			$searchingData->io_status = '';
			$searchingData->total_commission = 0;
			$searchingData->intake_name = $list_code_info->intake ? $list_code_info->intake->name : '';
			$searchingData->agent_name = $list_code_info->agent_company ? $list_code_info->agent_company->name : '';
			$searchingData->agent_code = $list_code_info->agent_company ? $list_code_info->agent_company->agent_code : '';
			$searchingData->list_code = $list_code_info->list_code;

			if ($req->country_id) {
				$searchingData->country = model('Country')::find($req->country_id)->name;
				$qb->where('country_id', $req->country_id);
			}

			if ($req->intake_id) {
				$qb->where('intake_id', $req->intake_id);
			}

			if ($req->course_level_id) {
				$searchingData->course_level = model('CourseLevel')::find($req->course_level_id)->name;

				$qb->where('course_level_id', $req->course_level_id);
			}

			if ($req->submission_status_id) {
				$qb->where('submission_status_id', $req->submission_status_id);
			}

			if ($req->agent_tagged_status) {
				$qb->where('agent_tagged_status', $req->agent_tagged_status);
				$status = model('Status')::find($req->agent_tagged_status);
				$searchingData->agent_status = $status ? $status->name : '';
			}

			if ($req->student_enrollment_status) {
				$qb->where('student_enrollment_status', $req->student_enrollment_status);
				$status = model('Status')::find($req->student_enrollment_status);
				$searchingData->student_status = $status ? $status->name : '';
			}

			if ($req->io_status) {
				$qb->where('io_status', $req->io_status);
				$status = model('Status')::find($req->io_status);
				$searchingData->io_status = $status ? $status->name : '';
			}

			if ($req->uni_ref_no) {
				$qb->where('uni_ref_no', $req->uni_ref_no);
			}

			if ($req->funding_source) {
				if ($req->funding_source == 'Sponsored') {
					$searchingData->funding_source = 'Sponsored';
				} else if ($req->funding_source == 'Self Funded') {
					$searchingData->funding_source = 'Self Funded';
				}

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
				$searchingData->verification_status = 'Verified';
			}

			if ($req->verification_status == 'unverified') {
				$qb->whereNull('verified_at');
				$searchingData->verification_status = 'Unverified';
			}
			
			$agent_tagged_status = get_status('agent_tagged_status_confirmed');
			$agent_not_tagged_status = get_status('agent_tagged_status_not_tagged');
			// $agent_not_tagged_status = model('Status')::where('code', 'agent_tagged_status_not_tagged')->first();

			if ($req->status == 'tagged') {
				$qb->where('agent_tagged_status', $agent_tagged_status->id);
				$searchingData->tagged = 'Yes';
			}

			if ($req->status == 'not_tagged') {
				$qb->where('agent_tagged_status', $agent_not_tagged_status->id);
				$searchingData->tagged = 'No';
			}
			
			if ($req->status == 'verified') {
				$qb->whereNotNull('verified_at');
				$searchingData->verification_status = 'Verified';
			}

			if ($req->status == 'unverified') {
				$qb->whereNull('verified_at');
				$searchingData->verification_status = 'Unverified';
			}

			$qbd = $qb->orderBy('id', 'DESC')->get();

	        $result=[];

	        foreach($qbd as $row){

				$student=[];
				$student['id']= $row->id;
				$student['student_name']= $row->first_name.' '.$row->last_name;
				$student['first_name']= $row->first_name;
				$student['last_name']= $row->last_name;
				$student['student_dob'] = now()->parse($row->dob)->format('d M Y');
				$student['dob'] = $row->dob;
				$student['country_id']=$row->country_id;
				$student['student_code'] = $row->student_no;
				$student['funding_source']=$row->funding_source;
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
				$student['related_tagged_status']=$row->related_tagged_status;
				$student['related_student_enrollment_status']=$row->related_student_enrollment_status;
				$student['related_io_status']=$row->related_io_status;
				$student['programme_name']= $row->programme ? $row->programme->name : '';

				$searchingData->total_commission += $row->commission;
	            array_push($result, $student);

	        }

			$auth_user = model('User')::find($req->auth_id);
			$searchingData->generated_by = $auth_user->name;
			$searchingData->generated_at =  date("d M Y H:i:s a");

			$university = model('University')::find($auth_user->institute_id);
			$searchingData->university = $university->name;

            return Excel::download(new InternationalOfficeStudentExport($result, $searchingData), 'international_office_student_list-'.date("d-m-Y-H:i:s").'.xlsx');
        } else if($name =="finance_office_student_list"){
            if(empty($args[0]) && empty($args[1])){
                abort(404);
            }

			$list_code_info = model('AgentStudentList')::with('agent_company', 'intake')->where('id', $args[0])->first();

			if(empty($list_code_info)){
				abort(404);
			}

			$io_status_completed = get_status('student_io_status_completed');

	        $qb = model('AgentStudent')::with(
				'approval_status',
				'course_level_data',
				'related_tagged_status',
				'related_student_enrollment_status',
				'related_io_status',
				'payment_status_data',
				'finance_office_status_data',
				'programme',
			)->where([
	            'agent_company_id' => $list_code_info->agent_company_id,
	            'list_id' => $args[0],
				'io_status' => $io_status_completed->id
			]);

			$searchingData = new \stdClass;
			$searchingData->col_number = 12;
			$searchingData->uni_ref_no = $req->uni_ref_no;
			$searchingData->first_name = $req->first_name;
			$searchingData->last_name = $req->last_name;
			$searchingData->course_level = '';
			$searchingData->country = '';
			$searchingData->funding_source = '';
			$searchingData->verification_status = '';
			$searchingData->payment_status = '';
			$searchingData->fo_status = '';
			$searchingData->total_commission = 0;
			$searchingData->intake_name = $list_code_info->intake ? $list_code_info->intake->name : '';
			$searchingData->agent_name = $list_code_info->agent_company ? $list_code_info->agent_company->name : '';
			$searchingData->agent_code = $list_code_info->agent_company ? $list_code_info->agent_company->agent_code : '';
			$searchingData->list_code = $list_code_info->list_code;

			if ($req->country_id) {
				$searchingData->country = model('Country')::find($req->country_id)->name;
				$qb->where('country_id', $req->country_id);
			}

			if ($req->intake_id) {
				$qb->where('intake_id', $req->intake_id);
			}

			if ($req->course_level_id) {
				$searchingData->course_level = model('CourseLevel')::find($req->course_level_id)->name;

				$qb->where('course_level_id', $req->course_level_id);
			}

			if ($req->submission_status_id) {
				$qb->where('submission_status_id', $req->submission_status_id);
			}

			if ($req->payment_status) {
				$qb->where('payment_status', $req->payment_status);
				$status = model('Status')::find($req->payment_status);
				$searchingData->payment_status = $status ? $status->name : '';
			}

			if ($req->finance_office_status) {
				$qb->where('finance_office_status', $req->finance_office_status);
				$status = model('Status')::find($req->finance_office_status);
				$searchingData->fo_status = $status ? $status->name : '';
			}

			if ($req->uni_ref_no) {
				$qb->where('uni_ref_no', $req->uni_ref_no);
			}

			if ($req->funding_source) {
				if ($req->funding_source == 'Sponsored') {
					$searchingData->funding_source = 'Sponsored';
				} else if ($req->funding_source == 'Self Funded') {
					$searchingData->funding_source = 'Self Funded';
				}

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
				$searchingData->verification_status = 'Verified';
			}

			if ($req->verification_status == 'unverified') {
				$qb->whereNull('verified_at');
				$searchingData->verification_status = 'Unverified';
			}

			
			// $agent_tagged_status = get_status('agent_tagged_status_confirmed');
			// $agent_not_tagged_status = get_status('agent_tagged_status_not_tagged');

			// if ($req->status == 'tagged') {
			// 	$searchingData->tagged = 'Yes';
			// 	$qb->where('agent_tagged_status', $agent_tagged_status->id);
			// }

			// if ($req->status == 'not_tagged') {
			// 	$searchingData->tagged = 'No';
			// 	$qb->where('agent_tagged_status', $agent_not_tagged_status->id);
			// }

			$qbd = $qb->orderBy('id', 'DESC')->get();

	        $result=[];

	        foreach($qbd as $row){

				$student=[];
				$student['id']= $row->id;
				$student['student_name']= $row->first_name.' '.$row->last_name;
				$student['first_name']= $row->first_name;
				$student['last_name']= $row->last_name;
				$student['student_dob'] = now()->parse($row->dob)->format('d M Y');
				$student['dob'] = $row->dob;
				$student['country_id']=$row->country_id;
				$student['student_code'] = $row->student_no;
				$student['funding_source']=$row->funding_source;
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
				$student['related_tagged_status']=$row->related_tagged_status;
				$student['related_student_enrollment_status']=$row->related_student_enrollment_status;
				$student['related_io_status']=$row->related_io_status;
				$student['payment_status_data']=$row->payment_status_data;
				$student['finance_office_status_data']=$row->finance_office_status_data;
				$student['programme_name']= $row->programme ? $row->programme->name : '';

				$searchingData->total_commission += $row->commission;
	            array_push($result, $student);

	        }

			$auth_user = model('User')::find($req->auth_id);
			$searchingData->generated_by = $auth_user->name;
			$searchingData->generated_at =  date("d M Y H:i:s a");

			$university = model('University')::find($auth_user->institute_id);
			$searchingData->university = $university->name;

            return Excel::download(new FinanceOfficeStudentExport($result, $searchingData), 'finance_office_student_list-'.date("d-m-Y-H:i:s").'.xlsx');
        } else if($name =="confirmed_student_list"){
            if(empty($args[0]) && empty($args[1])){
                abort(404);
            }

			$io_status_completed = get_status('student_io_status_completed');
			$fo_status_completed = get_status('student_fo_status_completed');

			$list_code_info = model('AgentStudentList')::with('agent_company', 'intake')->where([
				'id' => $args[0],
			])->first();

			$agentStudentList = model('AgentStudentList')::with('agent_company', 'intake')->where([
				'id' => $args[0],
				'fo_status' => $fo_status_completed->id,
			])->first();

			$searchingData = new \stdClass;
			$searchingData->col_number = 10;
			$searchingData->uni_ref_no = $req->uni_ref_no;
			$searchingData->first_name = $req->first_name;
			$searchingData->last_name = $req->last_name;
			$searchingData->course_level = '';
			$searchingData->country = '';
			$searchingData->funding_source = '';
			$searchingData->verification_status = '';
			$searchingData->total_commission = 0;
			$searchingData->intake_name = $list_code_info->intake ? $list_code_info->intake->name : '';
			$searchingData->agent_name = $list_code_info->agent_company ? $list_code_info->agent_company->name : '';
			$searchingData->agent_code = $list_code_info->agent_company ? $list_code_info->agent_company->agent_code : '';
			$searchingData->list_code = $list_code_info->list_code;

			if ($agentStudentList) {
				$qb = model('AgentStudent')::with(
					'approval_status',
					'course_level_data',
					'related_tagged_status',
					'related_student_enrollment_status',
					'related_io_status',
					'payment_status_data',
					'finance_office_status_data',
					'programme',
				)->where([
					'agent_company_id' => $list_code_info->agent_company_id,
					'list_id' => $args[0],
					'finance_office_status' => $fo_status_completed->id
				]);

				if ($req->country_id) {
					$searchingData->country = model('Country')::find($req->country_id)->name;
					$qb->where('country_id', $req->country_id);
				}

				if ($req->intake_id) {
					$qb->where('intake_id', $req->intake_id);
				}

				if ($req->course_level_id) {
					$searchingData->course_level = model('CourseLevel')::find($req->course_level_id)->name;

					$qb->where('course_level_id', $req->course_level_id);
				}

				if ($req->submission_status_id) {
					$qb->where('submission_status_id', $req->submission_status_id);
				}

				if ($req->uni_ref_no) {
					$qb->where('uni_ref_no', $req->uni_ref_no);
				}

				if ($req->funding_source) {
					if ($req->funding_source == 'Sponsored') {
						$searchingData->funding_source = 'Sponsored';
					} else if ($req->funding_source == 'Self Funded') {
						$searchingData->funding_source = 'Self Funded';
					}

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
					$searchingData->verification_status = 'Verified';
				}

				if ($req->verification_status == 'unverified') {
					$qb->whereNull('verified_at');
					$searchingData->verification_status = 'Unverified';
				}

				
				// $agent_tagged_status = get_status('agent_tagged_status_confirmed');
				// $agent_not_tagged_status = get_status('agent_tagged_status_not_tagged');

				// if ($req->status == 'tagged') {
				// 	$searchingData->tagged = 'Yes';
				// 	$qb->where('agent_tagged_status', $agent_tagged_status->id);
				// }

				// if ($req->status == 'not_tagged') {
				// 	$searchingData->tagged = 'No';
				// 	$qb->where('agent_tagged_status', $agent_not_tagged_status->id);
				// }

				$qbd = $qb->orderBy('id', 'DESC')->get();

				$result=[];

				foreach($qbd as $row){

					$student=[];
					$student['id']= $row->id;
					$student['student_name']= $row->first_name.' '.$row->last_name;
					$student['first_name']= $row->first_name;
					$student['last_name']= $row->last_name;
					$student['student_dob'] = now()->parse($row->dob)->format('d M Y');
					$student['dob'] = $row->dob;
					$student['country_id']=$row->country_id;
					$student['student_code'] = $row->student_no;
					$student['funding_source']=$row->funding_source;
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
					$student['related_tagged_status']=$row->related_tagged_status;
					$student['related_student_enrollment_status']=$row->related_student_enrollment_status;
					$student['related_io_status']=$row->related_io_status;
					$student['programme_name']= $row->programme ? $row->programme->name : '';

					$searchingData->total_commission += $row->commission;
					array_push($result, $student);

				}

			} else {
				$result = [];
			}

			$auth_user = model('User')::find($req->auth_id);
			$searchingData->generated_by = $auth_user->name;
			$searchingData->generated_at =  date("d M Y H:i:s a");

			$university = model('University')::find($auth_user->institute_id);
			$searchingData->university = $university->name;

            return Excel::download(new ConfirmedStudentExport($result, $searchingData), 'confirmed_student_list-'.date("d-m-Y-H:i:s").'.xlsx');
        } else if($name =="submitted_student_list_from_agent_side"){
			if(empty($args[0])){
                abort(404);
            }
            
            foreach($req->all() as $key=> $value){
                if($value == "null"){
                    $req->$key= NULL;
                }
            }

			$list_code_info = model('AgentStudentList')::with('agent_company', 'intake')->where([
				'agent_company_id' => $args[0],
				'id' => $req->list_id,
				])->first();


			if(empty($list_code_info)){
				abort(404);
			}

			$as_status_submitted = get_status('as_submission_submitted');

	        $qb = model('AgentStudent')::with(
				'approval_status',
				'course_level_data',
				'related_tagged_status',
				'related_student_enrollment_status',
				'related_io_status',
				'payment_status_data',
				'finance_office_status_data',
			)->where([
	            'agent_company_id' => $list_code_info->agent_company_id,
	            'list_id' => $req->list_id,
				'submission_status_id' => $as_status_submitted->id
			]);

			$searchingData = new \stdClass;
			$searchingData->heading = 'Submitted Student List';
			$searchingData->uni_ref_no = $req->uni_ref_no;
			$searchingData->first_name = $req->first_name;
			$searchingData->last_name = $req->last_name;
			$searchingData->course_level = '';
			$searchingData->country = '';
			$searchingData->funding_source = '';
			$searchingData->total_commission = 0;
			$searchingData->intake_name = $list_code_info->intake ? $list_code_info->intake->name : '';
			$searchingData->agent_name = $list_code_info->agent_company ? $list_code_info->agent_company->name : '';
			$searchingData->agent_code = $list_code_info->agent_company ? $list_code_info->agent_company->agent_code : '';
			$searchingData->list_code = $list_code_info->list_code;

			if ($req->country_id) {
				$searchingData->country = model('Country')::find($req->country_id)->name;
				$qb->where('country_id', $req->country_id);
			}

			if ($req->intake_id) {
				$qb->where('intake_id', $req->intake_id);
			}

			if ($req->course_level_id) {
				$searchingData->course_level = model('CourseLevel')::find($req->course_level_id)->name;

				$qb->where('course_level_id', $req->course_level_id);
			}

			if ($req->submission_status_id) {
				$qb->where('submission_status_id', $req->submission_status_id);
			}

			if ($req->uni_ref_no) {
				$qb->where('uni_ref_no', $req->uni_ref_no);
			}

			if ($req->funding_source) {
				if ($req->funding_source == 'Sponsored') {
					$searchingData->funding_source = 'Sponsored';
				} else if ($req->funding_source == 'Self Funded') {
					$searchingData->funding_source = 'Self Funded';
				}

				$qb->where('funding_source', $req->funding_source);
			}

			if ($req->first_name) {
				$qb->where('first_name', 'like', "{$req->first_name}%")
					->orwhere('last_name', 'like', "{$req->first_name}%");
			}

			if ($req->last_name) {
				$qb->where('last_name', 'like', "{$req->last_name}%");
			}

			if ($req->start_date) {
				$date_range = explode('to', $req->start_date);

				$intake = model('UniversityIntake')::whereBetween(
					'start_date', [now()->parse(trim($date_range[0]))->toDateString(), now()->parse(trim($date_range[1]))->toDateString()]
				)->first();

				if ($intake) {
					$qb->where('intake_id', $intake->id);
				}
			}

			$qbd = $qb->orderBy('id', 'DESC')->get();

	        $result=[];

	        foreach($qbd as $row){

				$student=[];
				$student['id']= $row->id;
				$student['student_name']= $row->first_name.' '.$row->last_name;
				$student['first_name']= $row->first_name;
				$student['last_name']= $row->last_name;
				$student['student_dob'] = now()->parse($row->dob)->format('d M Y');
				$student['dob'] = $row->dob;
				$student['country_id']=$row->country_id;
				$student['student_code'] = $row->student_no;
				$student['funding_source']=$row->funding_source;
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
				$student['related_tagged_status']=$row->related_tagged_status;
				$student['related_student_enrollment_status']=$row->related_student_enrollment_status;
				$student['related_io_status']=$row->related_io_status;
				$student['intake_month']=$row->intake_month;

				$searchingData->total_commission += $row->commission;
	            array_push($result, $student);

	        }

			$auth_user = model('User')::find($req->auth_id);
			$searchingData->generated_by = $auth_user->name;
			$searchingData->generated_at =  date("d M Y H:i:s a");

			$uniAgentCompany = model('UniAgentCompany')::where('agent_company_id', $auth_user->institute_id)->first();

			$university = model('University')::find($uniAgentCompany->uni_id);
			$searchingData->university = $university->name;

            // return Excel::download(new StudentListExport($result, $searchingData), 'submitted_student_list-'.date("d-m-Y-H:i:s").'.xlsx');
            return Excel::download(new StudentSubmittedListExport($result, $searchingData), 'submitted_student_list-'.date("d-m-Y-H:i:s").'.xlsx');
        } else if($name =="confirmed_student_list_from_agent_side"){
			if(empty($args[0])){
                abort(404);
            }
            
            foreach($req->all() as $key=> $value){
                if($value == "null"){
                    $req->$key= NULL;
                }
            }
			
			$fo_status_completed = get_status('student_fo_status_completed');
			$cl_status_confirmed = get_status('cl_status_confirmed');

			$list_code_info = model('AgentStudentList')::where([
				'id' => $req->list_id,
				'cl_status' => $cl_status_confirmed->id,
				])->first();


			if(empty($list_code_info)){
				abort(404);
			}

			$as_status_submitted = get_status('as_submission_submitted');

	        $qb = model('AgentStudent')::with(
				'approval_status',
				'course_level_data',
				'related_tagged_status',
				'related_student_enrollment_status',
				'related_io_status',
				'payment_status_data',
				'finance_office_status_data',
				'programme',
			)->where([
	            'agent_company_id' => $list_code_info->agent_company_id,
	            'finance_office_status' => $fo_status_completed->id,
				'list_id' => $req->list_id,
			]);

			$searchingData = new \stdClass;
			$searchingData->heading = 'Confirmed Student List';
			$searchingData->uni_ref_no = $req->uni_ref_no;
			$searchingData->first_name = $req->first_name;
			$searchingData->last_name = $req->last_name;
			$searchingData->course_level = '';
			$searchingData->country = '';
			$searchingData->funding_source = '';
			$searchingData->total_commission = 0;
			$searchingData->intake_name = $list_code_info->intake ? $list_code_info->intake->name : '';
			$searchingData->agent_name = $list_code_info->agent_company ? $list_code_info->agent_company->name : '';
			$searchingData->agent_code = $list_code_info->agent_company ? $list_code_info->agent_company->agent_code : '';
			$searchingData->list_code = $list_code_info->list_code;

			if ($req->country_id) {
				$searchingData->country = model('Country')::find($req->country_id)->name;
				$qb->where('country_id', $req->country_id);
			}

			if ($req->intake_id) {
				$qb->where('intake_id', $req->intake_id);
			}

			if ($req->course_level_id) {
				$searchingData->course_level = model('CourseLevel')::find($req->course_level_id)->name;

				$qb->where('course_level_id', $req->course_level_id);
			}

			if ($req->submission_status_id) {
				$qb->where('submission_status_id', $req->submission_status_id);
			}

			if ($req->uni_ref_no) {
				$qb->where('uni_ref_no', $req->uni_ref_no);
			}

			if ($req->funding_source) {
				if ($req->funding_source == 'Sponsored') {
					$searchingData->funding_source = 'Sponsored';
				} else if ($req->funding_source == 'Self Funded') {
					$searchingData->funding_source = 'Self Funded';
				}

				$qb->where('funding_source', $req->funding_source);
			}

			if ($req->first_name) {
				$qb->where('first_name', 'like', "{$req->first_name}%")
					->orwhere('last_name', 'like', "{$req->first_name}%");
			}

			if ($req->last_name) {
				$qb->where('last_name', 'like', "{$req->last_name}%");
			}

			if ($req->start_date) {
				$date_range = explode('to', $req->start_date);

				$intake = model('UniversityIntake')::whereBetween(
					'start_date', [now()->parse(trim($date_range[0]))->toDateString(), now()->parse(trim($date_range[1]))->toDateString()]
				)->first();

				if ($intake) {
					$qb->where('intake_id', $intake->id);
				}
			}

			$qbd = $qb->orderBy('id', 'DESC')->get();

	        $result=[];

	        foreach($qbd as $row){

				$student=[];
				$student['id']= $row->id;
				$student['student_name']= $row->first_name.' '.$row->last_name;
				$student['first_name']= $row->first_name;
				$student['last_name']= $row->last_name;
				$student['student_dob'] = now()->parse($row->dob)->format('d M Y');
				$student['dob'] = $row->dob;
				$student['country_id']=$row->country_id;
				$student['student_code'] = $row->student_no;
				$student['funding_source']=$row->funding_source;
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
				$student['related_tagged_status']=$row->related_tagged_status;
				$student['related_student_enrollment_status']=$row->related_student_enrollment_status;
				$student['related_io_status']=$row->related_io_status;
				$student['programme_name']= $row->programme ? $row->programme->name : '';

				$searchingData->total_commission += $row->commission;
	            array_push($result, $student);

	        }

			$auth_user = model('User')::find($req->auth_id);
			info ($auth_user);
			$searchingData->generated_by = $auth_user->name;
			$searchingData->generated_at =  date("d M Y H:i:s a");

			$uniAgentCompany = model('UniAgentCompany')::where('agent_company_id', $auth_user->institute_id)->first();

			$university = model('University')::find($uniAgentCompany->uni_id);
			$searchingData->university = $university->name;

            return Excel::download(new StudentListExport($result, $searchingData), 'confirmed_student_list-'.date("d-m-Y-H:i:s").'.xlsx');
        } else if($name =="agency_list"){
            if(empty($args[0])){
                abort(404);
            }
			
			$searchingData = new \stdClass;
			$searchingData->agent_code = $req->agent_code;
			$searchingData->agent_name = $req->name;
			$searchingData->contact_email = $req->contact_email;
			$searchingData->region = '';
			$searchingData->country = '';
			$searchingData->acc_manager = '';
			$searchingData->status_name = '';
			$searchingData->signed_up = '';
			$searchingData->new = '';
			$searchingData->active = '';
			$searchingData->inactive = '';
			// $searchingData->generated_by = '';
			// $searchingData->generated_at = '';



			$agent_company_ids = model('UniAgentCompany')::where('uni_id', $args[0])->pluck('agent_company_id');
			$qb = model('AgentCompany')::with(
				'country', 'supervisor.user', 'uni_status', 'assigned_account_manager', 'region'
			)->whereIn('id', $agent_company_ids)
			->orderBy(
	            'id', 'DESC'
	        );


			// $qb=$auth_uni->agent_companies()->with(
			// 	'country', 'supervisor.user', 'uni_status', 'account_manager.user', 'region'
			// )->orderBy(
	        //     'id', 'DESC'
	        // );

			if($req->region_id){

				$region = model('Region')::find($req->region_id);
				$searchingData->region = $region->title;

				$region_country_ids=model('RegionsCountry')::where([
					'region_id'=>$req->region_id
				])->pluck('country_id');

				$qb->whereIn('country_id', $region_country_ids);

			}

			if($req->country_id){
				$country = model('Country')::find($req->country_id);
				$searchingData->country = $country->name;

				$qb->where('country_id', $req->country_id);
			}

			if($req->account_manager_id){
				$acc_manager = model('AgentAccountManager')::find($req->account_manager_id);
				$searchingData->acc_manager = $acc_manager->given_name. ' ' .$acc_manager->family_name;
				
				$qb->where('account_manager_id', $req->account_manager_id);
			}

			if($req->uni_status_id){
				$status = model('Status')::find($req->uni_status_id);
				$searchingData->status_name = $status->name;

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
				$searchingData->signed_up = 'Yes';
				$qb->whereNotNull('signed_up_at');
			}

			if ($req->signed_up_id == 2){
				$searchingData->signed_up = 'No';
				$qb->whereNull('signed_up_at');
			}

			if ($req->status == 'new'){
				$searchingData->new = 'Yes';
				$agent_status_pending = get_status('uni_agent_status_pending');
				$qb->where('uni_status_id', $agent_status_pending->id);
			}

			if ($req->status == 'active'){
				$searchingData->active = 'Yes';
				$status_active = get_status('uni_agent_status_approved');
				$qb->where('uni_status_id', $status_active->id);
			}

			if ($req->status == 'inactive'){
				$searchingData->inactive = 'Yes';
				$status_inactive = get_status('uni_agent_status_inactive');
				$status_suspended = get_status('uni_agent_status_suspended');
				$qb->whereIn('uni_status_id', [$status_inactive->id, $status_suspended->id]);
			}

			$result = $qb->get();

			$auth_user = model('User')::find($req->auth_id);
			$searchingData->generated_by = $auth_user->name;
			$searchingData->generated_at =  date("d M Y H:i:s a");

			$university = model('University')::find($auth_user->institute_id);
			$searchingData->university = $university->name;

            return Excel::download(new AgencyExport($result, $searchingData), 'agent company list-'.date("d-m-Y-H:i:s").'.xlsx');

        } else if ($name == "download_agent_country_territory_wise_report_list") {
			if(empty($args[0])){
                abort(404);
            }
			$searchingData = new \stdClass;
			if ($req->tab == 'agent_wise') {
				$searchingData->page_title = 'Agent Wise Report';
			} else if ($req->tab == 'country_wise') {
				$searchingData->page_title = 'Country Wise Report';
			} else if ($req->tab == 'territory_wise') {
				$searchingData->page_title = 'Territory Wise Report';
			}
			$searchingData->tab = $req->tab;
			$searchingData->col_number = $req->tab == 'agent_wise' ? 5 : 4;
			$searchingData->agent_code = $req->agent_code;
			$searchingData->agent_name = $req->agent_name;
			$searchingData->intake_year = $req->intake_year;
			$searchingData->intake_name = '';
			$searchingData->country = '';
			$searchingData->territory = '';
			$searchingData->acc_manager = '';
			$searchingData->grand_total_commission = 0;


			$cl_status_confirmed =get_status('cl_status_confirmed');
			$fo_status_completed =get_status('student_fo_status_completed');

			// $query = DB::table('agent_student_lists') 
			// 			->join('uni_intakes', 'agent_student_lists.intake_id', '=', 'uni_intakes.id')
			// 			->join('agent_companies', 'agent_student_lists.agent_company_id', '=', 'agent_companies.id')
			// 			->join('countries', 'agent_companies.country_id', '=', 'countries.id')
			// 			->join('territories', 'agent_companies.territory_id', '=', 'territories.id')
			// 			->join('users', 'agent_companies.account_manager_id', '=', 'users.id')
			// 			->join('uni_agent_company', 'agent_student_lists.agent_company_id', '=', 'uni_agent_company.agent_company_id')
			// 			->where('uni_agent_company.uni_id', $args[0])
			// 			->where('agent_student_lists.cl_status', $cl_status_confirmed->id)
			// 			->select(
			// 				'uni_intakes.name as intake_name', 'uni_intakes.id as intake_id',
			// 				'agent_student_lists.id as list_id',
			// 				'agent_student_lists.agent_company_id',
			// 				'agent_companies.name as agent_name', 'agent_companies.agent_code',
			// 				'users.name as account_manager_name',
			// 				'countries.name as country_name', 'countries.iso_3166_2 as country_code',
			// 				'territories.name as territory_name',
			// 			);

			$query = DB::table('agent_student_lists') 
					->join('uni_intakes', 'agent_student_lists.intake_id', '=', 'uni_intakes.id')
					->join('agent_companies', 'agent_student_lists.agent_company_id', '=', 'agent_companies.id')
					->join('territories', 'agent_companies.territory_id', '=', 'territories.id')
					->join('countries', 'agent_companies.country_id', '=', 'countries.id')
					->join('uni_agent_company', 'agent_student_lists.agent_company_id', '=', 'uni_agent_company.agent_company_id')
					->join('agent_students', 'agent_student_lists.id', '=', 'agent_students.list_id')
					->where('uni_agent_company.uni_id', $args[0])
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
				$intake = model('UniversityIntake')::find($req->intake_id);
				$searchingData->intake_name = $intake->name;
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
				$country = model('Country')::find($req->country_id);
				$searchingData->country = $country->name;
			}
						
			if ($req->territory_id) {
				$query = $query->where('territories.id', $req->territory_id);
				$territory = model('Territory')::find($req->territory_id);
				$searchingData->territory = $territory->name;
			}
						
			if ($req->account_manager_id) {
				$query = $query->where('users.id', $req->account_manager_id);
				$user = model('User')::find($req->account_manager_id);
				$searchingData->acc_manager = $user->name;
			}

        	$report_list = $query->get();

			if ($req->tab == 'country_wise') {
				foreach($report_list as $item) {
					$item->flag_url = flag_url($item->country_code);
				}
			}
			foreach($report_list as $item) {
				$searchingData->grand_total_commission += $item->total_commission;
			}


			$auth_user = model('User')::find($req->auth_id);
			$searchingData->generated_by = $auth_user->name;
			$searchingData->generated_at =  date("d M Y H:i:s a");

			$university = model('University')::find($auth_user->institute_id);
			$searchingData->university = $university->name;

            return Excel::download(new UniversityAgentStudentReport($report_list, $searchingData), "{$searchingData->page_title}-".date("d-m-Y-H:i:s").'.xlsx');

		} else if($name =="advanced_search_student_list"){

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

			$searchingData = new \stdClass;
			$searchingData->col_number = 14;
			$searchingData->uni_ref_no = $req->uni_ref_no;
			$searchingData->first_name = $req->first_name;
			$searchingData->last_name = $req->last_name;
			$searchingData->course_level = '';
			$searchingData->country = '';
			$searchingData->funding_source = '';
			$searchingData->tagged = '';
			$searchingData->verification_status = '';
			$searchingData->agent_status = '';
			$searchingData->student_status = '';
			$searchingData->io_status = '';
			$searchingData->total_commission = 0;
			$searchingData->intake_name = '';
			// $searchingData->agent_name = $req->agency_name;
			$searchingData->agent_name = '';
			$searchingData->agent_code = '';
			$searchingData->list_code = $req->list_code;

			if ($req->country_id) {
				$searchingData->country = model('Country')::find($req->country_id)->name;
				$qb->where('country_id', $req->country_id);
			}

			if ($req->intake_id) {
				$searchingData->intake_name = model('UniversityIntake')::find($req->intake_id)->name;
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
				$searchingData->course_level = model('CourseLevel')::find($req->course_level_id)->name;

				$qb->where('course_level_id', $req->course_level_id);
			}
			
			if ($req->agent_company_id) {
				$searchingData->agent_name = model('AgentCompany')::find($req->agent_company_id)->name;

				$qb->where('agent_company_id', $req->agent_company_id);
			}

			if ($req->submission_status_id) {
				$qb->where('submission_status_id', $req->submission_status_id);
			}

			if ($req->agent_tagged_status) {
				$qb->where('agent_tagged_status', $req->agent_tagged_status);
				$status = model('Status')::find($req->agent_tagged_status);
				$searchingData->agent_status = $status ? $status->name : '';
			}

			if ($req->student_enrollment_status) {
				$qb->where('student_enrollment_status', $req->student_enrollment_status);
				$status = model('Status')::find($req->student_enrollment_status);
				$searchingData->student_status = $status ? $status->name : '';
			}

			if ($req->io_status) {
				$qb->where('io_status', $req->io_status);
				$status = model('Status')::find($req->io_status);
				$searchingData->io_status = $status ? $status->name : '';
			}

			if ($req->uni_ref_no) {
				$qb->where('uni_ref_no', $req->uni_ref_no);
			}

			if ($req->funding_source) {
				if ($req->funding_source == 'Sponsored') {
					$searchingData->funding_source = 'Sponsored';
				} else if ($req->funding_source == 'Self Funded') {
					$searchingData->funding_source = 'Self Funded';
				}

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
				$searchingData->verification_status = 'Verified';
			}

			if ($req->verification_status == 'unverified') {
				$qb->whereNull('verified_at');
				$searchingData->verification_status = 'Unverified';
			}
			
			$agent_tagged_status = get_status('agent_tagged_status_confirmed');
			$agent_not_tagged_status = get_status('agent_tagged_status_not_tagged');

			if ($req->status == 'tagged') {
				$qb->where('agent_tagged_status', $agent_tagged_status->id);
				$searchingData->tagged = 'Yes';
			}

			if ($req->status == 'not_tagged') {
				$qb->where('agent_tagged_status', $agent_not_tagged_status->id);
				$searchingData->tagged = 'No';
			}
			
			if ($req->status == 'verified') {
				$qb->whereNotNull('verified_at');
				$searchingData->verification_status = 'Verified';
			}

			if ($req->status == 'unverified') {
				$qb->whereNull('verified_at');
				$searchingData->verification_status = 'Unverified';
			}

			$result = $qb->orderBy('id', 'DESC')->get();

			foreach($result as $row){

				$row->student_name =  $row->first_name.' '.$row->last_name;
				$row->dob = $row->dob ? dDate($row->dob) : '';
				$searchingData->total_commission += $row->commission;
				
	        }

			$auth_user = model('User')::find($req->auth_id);
			$searchingData->generated_by = $auth_user->name;
			$searchingData->generated_at =  date("d M Y H:i:s a");

			$university = model('University')::find($auth_user->institute_id);
			$searchingData->university = $university->name;

            return Excel::download(new AdvancedStudentExport($result, $searchingData), 'advanced_search_student_list-'.date("d-m-Y-H:i:s").'.xlsx');
        }
        
    }

}