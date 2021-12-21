<?php

namespace App\Exports\Agent;
use App\Models\AgentStudent;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;


class ManageStudentExport implements FromView
{
    protected $student_list=[], $searchingData;

    public function __construct($result, $searchingData){
        $this->student_list=$result;
        $this->searchingData = $searchingData;
    }


    public function view(): View
    {
        return view('exports.agent.student', [
            'students' => $this->student_list,
            'searchingData' => $this->searchingData,
        ]);
    }
}
