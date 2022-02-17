<?php

namespace App\Exports\University;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;


class UniversityAgentStudentReport implements FromView
{
    protected $listData=[], $searchingData;

    public function __construct($result, $searchingData){
        $this->listData = $result;
        $this->searchingData = $searchingData;
    }


    public function view(): View
    {
        return view('exports.university.agent_student_report', [
            'listData' => $this->listData,
            'searchingData' => $this->searchingData,
        ]);
    }
}
