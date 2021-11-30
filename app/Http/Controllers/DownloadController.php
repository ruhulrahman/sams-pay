<?php

namespace App\Http\Controllers;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Agent\AgentStudentExport;
use App\Exports\University\IntakeWiseAgentExport;
use App\Exports\University\InternationalOfficeStudentExport;
use Carbon\Carbon;
use Illuminate\Http\Request;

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
				'country','course_level_data', 'submission_status'
			)->where(
				'agent_company_id', $args[0]
			);
            
            
            foreach($req->all() as $key=> $value){
                if($value == "null"){
                    $req->$key= NULL;
                }
            }

			if ($req->country_id) {
				$query->where('country_id', $req->country_id);
			}

			if ($req->course_level_id) {
				$query->where('course_level_id', $req->course_level_id);
			}

			if ($req->intake_id) {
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
            return Excel::download(new AgentStudentExport($studentList), 'students.xls');

        }elseif($name =="intake_wise_agent_list"){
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
			$searchingData->uni_ref_no = $req->uni_ref_no;
			$searchingData->list_id = $req->list_id;

	        /*Pagination insilization code*/

	        $qb=model('AgentStudentList')::with('agent_company', 'agent_company.account_manager')->where(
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

	        $qbd=$qb->get();

	        $result=[];

			$as_submitted_status=get_status('as_submission_submitted');

	        foreach($qbd as $row){

	        	$students = model('AgentStudent')::where([
					'intake_id'=>$args[0],
					'agent_company_id'=>$row->agent_company_id,
					'submission_status_id'=>$as_submitted_status->id
				])->first();

	        	$studentCount = model('AgentStudent')::where([
					'agent_company_id'=>$row->agent_company_id,
					'intake_id'=>$args[0],
					'submission_status_id'=>$as_submitted_status->id
				])->count();

	        	$verifiedStudents = model('BulkAgentStudent')::where([
					'agent_company_id' => $row->agent_company_id,
					'intake_id' => $args[0]
				])->WhereNotNull('verified_at')->get();
				
	        	$verifiedStudentsCount=$verifiedStudents->count();

				$auth_user = model('User')::find($req->auth_id);

	        	/* if(empty($students)){
	        		$students=[];
	        	} */

				$tmp=$row->toArray();
				$tmp['student_img']=default_avatar();
				$tmp['agent_name']=@$row->agent_company->name;
				$tmp['agent_code']=@$row->agent_company->agent_code;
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
				$tmp['generated_at'] = date("d-m-Y H:i:s");
				$tmp['generated_by'] = $auth_user ? $auth_user->name : '';
	            array_push($result, $tmp);

	        }

            return Excel::download(new IntakeWiseAgentExport($result, date("d M Y H:i:s a"), $auth_user->name, $searchingData), 'intake_wise_agents-'.date("d-m-Y-H:i:s").'.xlsx');

        }elseif($name =="international_office_student_list"){
            if(empty($args[0]) && empty($args[1])){
                abort(404);
            }


			$list_code_info=model('AgentStudentList')::where(
				'id', $args[0]
			)->first();

			if(empty($list_code_info)){
				abort(404);
			}


	        $qb=model('AgentStudent')::with('approval_status', 'course_level_data','related_tagged_status','related_student_enrollment_status','related_io_status')->where([
	            'agent_company_id' => $list_code_info->agent_company_id,
	            'list_id' => $args[0],
			])->orderBy(
	            'id', 'DESC'
	        )->get();

	        $result=[];

	        foreach($qb as $row){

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
				$student['related_tagged_status']=$row->related_tagged_status;
				$student['related_student_enrollment_status']=$row->related_student_enrollment_status;
				$student['related_io_status']=$row->related_io_status;
	            array_push($result, $student);

	        }

            return Excel::download(new InternationalOfficeStudentExport($result), 'international_office_student_list.xlsx');

        }
        
    }

}