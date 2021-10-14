<?php

namespace App\Exports\Agent;
use App\Models\AgentStudent;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class AgentStudentExport implements FromView
{

    public function view(): View
    {
        return view('exports.agent.student', [
            'students' => AgentStudent::all()
        ]);
    }
}
