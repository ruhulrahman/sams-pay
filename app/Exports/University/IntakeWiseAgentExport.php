<?php

namespace App\Exports\University;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;


class IntakeWiseAgentExport implements FromView
{
    protected $agent_list=[], $generated_at, $generated_by, $searchingData;

    public function __construct($result, $generated_at, $generated_by, $searchingData){
        $this->agent_list = $result;
        $this->generated_at = $generated_at;
        $this->generated_by = $generated_by;
        $this->searchingData = $searchingData;
    }


    public function view(): View
    {
        return view('exports.university.intake_wise_agent_list', [
            'agents' => $this->agent_list,
            'generated_at' => $this->generated_at,
            'generated_by' => $this->generated_by,
            'searchingData' => $this->searchingData,
        ]);
    }
}
