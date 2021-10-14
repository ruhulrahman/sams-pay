<?php

namespace App\Exports\Agent;
use App\Models\AgentStudent;
use Maatwebsite\Excel\Concerns\FromCollection;

class AgentStudentExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function collection()
    {
        return AgentStudent::all();
    }
}
