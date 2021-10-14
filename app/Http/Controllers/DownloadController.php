<?php

namespace App\Http\Controllers;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Agent\AgentStudentExport;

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
            return Excel::download(new AgentStudentExport($studentList), 'students.xlsx');
        }
        
    }

}