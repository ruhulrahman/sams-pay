<?php

namespace App\Exports\University;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;


class AgencyExport implements FromView
{
    protected $agent_list=[], $searchingData;

    public function __construct($result, $searchingData){
        $this->agent_list = $result;
        $this->searchingData = $searchingData;
    }


    public function view(): View
    {
        return view('exports.university.agency_list', [
            'agents' => $this->agent_list,
            'searchingData' => $this->searchingData,
        ]);
    }
}
