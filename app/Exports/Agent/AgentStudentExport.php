<?php

namespace App\Exports\Agent;
use App\Models\AgentStudent;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use phpDocumentor\Reflection\Types\Null_;

class AgentStudentExport implements FromView
{
    protected $agent_company_id=Null;

    public function __construct(int $agent_id){

        $this->agent_company_id = $agent_id;

    }


    public function view(): View
    {
        return view('exports.agent.student', [
            'students' => model('AgentStudent')::where('agent_company_id',$this->agent_company_id)->get()
        ]);
    }
}
