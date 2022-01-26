<?php

namespace App\Exports\Agent;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;


class StudentSubmittedListExport implements FromView
{
    protected $student_list=[], $searchingData;

    public function __construct($result, $searchingData){
        $this->student_list=$result;
        $this->searchingData = $searchingData;
    }


    public function view(): View
    {
        return view('exports.agent.agent_submitted_student_list', [
            'students' => $this->student_list,
            'searchingData' => $this->searchingData,
        ]);
    }
}
