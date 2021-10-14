<?php

namespace App\Http\Controllers;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Agent\AgentStudentExport;

use Illuminate\Http\Request;

class DownloadController extends Controller{

    public function index(Request $req, $name){
        if($name == 'agent_students_export_excel'){
            return Excel::download(new AgentStudentExport, 'students.xlsx');
        }
        
    }

}