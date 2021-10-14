<?php

namespace App\Exports\Agent;
use App\Models\AgentStudent;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class AgentStudentExport implements FromView
{
    protected $agent_company_id;

    public function __construct(int $agent_id){

        $this->agent_company_id = $agent_id;

    }


    public function view(): View
    {
        return view('exports.agent.student', [
            'students' => model('AgentStudent')::where('agent_company_id',$agent_company_id)->get()
        ]);
    }
}
