<?php

namespace App\Exports\University;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;


class InternationalOfficeStudentExport implements FromView
{
    protected $student_list=[];

    public function __construct($result){
        $this->student_list=$result;
    }


    public function view(): View
    {
        return view('exports.university.international_office_student_list', [
            'students' => $this->student_list
        ]);
    }
}
