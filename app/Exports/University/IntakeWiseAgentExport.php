<?php

namespace App\Exports\University;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;


class IntakeWiseAgentExport implements FromView
{
    protected $agent_list=[];

    public function __construct($result){
        $this->agent_list=$result;
    }


    public function view(): View
    {
        return view('exports.university.intake_wise_agent_list', [
            'agents' => $this->agent_list
        ]);
    }
}
