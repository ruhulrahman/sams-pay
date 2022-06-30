<?php

namespace App\Exports\University;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;


class AdvancedStudentExport implements FromView
{
    protected $student_list=[], $searchingData;

    public function __construct($result, $searchingData){
        $this->student_list=$result;
        $this->searchingData = $searchingData;
    }


    public function view(): View
    {
        return view('exports.university.advanced_search_student_list', [
            'students' => $this->student_list,
            'searchingData' => $this->searchingData,
        ]);
    }
}
