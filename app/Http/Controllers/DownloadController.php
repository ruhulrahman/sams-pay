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
            return Excel::download(new AgentStudentExport($args[0]), 'students.xlsx');
        }
        
    }

}