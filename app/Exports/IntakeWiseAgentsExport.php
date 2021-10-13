<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;

class IntakeWiseAgentsExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function export()
    {
        return Excel::download(new UsersExport, 'users.xlsx');
    }
}
