<?php

namespace App\Exports\Agent;
use App\Models\AgentStudent;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;


class AgentStudentExport implements FromView
{
    protected $student_list=[];

    public function __construct($studentList){
        dd($studentList);
        array_push($this->student_list, $studentList);
    }


    public function view(): View
    {
        return view('exports.agent.student', [
            'students' => $this->student_list
        ]);
    }
}
