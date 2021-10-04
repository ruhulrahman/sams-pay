<?php

namespace App\Imports;

use Carbon\Carbon;
use App\Models\BulkAgentStudent;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;
use Maatwebsite\Excel\Concerns\WithBatchInserts;

class BulkAgentStudentImport implements ToModel, SkipsEmptyRows, SkipsOnError, WithHeadingRow, WithChunkReading, WithBatchInserts
{
    use Importable, RemembersRowNumber;
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    private $imported_list = [];

    public function model(array $row)
    {
        $now = new Carbon;
        $intake = model('UniversityIntake')::whereMonth('start_date', $row['start_month'])
                                            ->whereYear('start_date', $row['start_year'])
                                            ->first();

        $agentCompany = model('AgentCompany')::where('agent_code', $row['agent_ref_no'])->first();

        if (!$intake) {
            $insertArray = [
                    'agent_ref_no' => $row['agent_ref_no'],
                    'first_name' => $row['first_name'],
                    'last_name' => $row['last_name'],
                    'last_name' => $row['last_name'],
                    'start_date' => NULL,
                    'uni_ref_no' => $row['uni_ref_no'],
                    'intake_id' => NULL,
                    'agent_company_id' => $agentCompany ? $agentCompany->id : NULL,
                    'uni_id' => 0,
                    'created_at' => now()->toDateTimeString(),
                    'added_by' => 0,
            ];
            array_push($this->imported_list, $insertArray);
        } else {
            $insertArray = [
                'agent_ref_no' => $row['agent_ref_no'],
                'first_name' => $row['first_name'],
                'last_name' => $row['last_name'],
                'last_name' => $row['last_name'],
                'start_date' => $intake->start_date,
                'uni_ref_no' => $row['uni_ref_no'],
                'intake_id' => $intake->id,
                'agent_company_id' => $agentCompany ? $agentCompany->id : NULL,
                'uni_id' => 0,
                'created_at' => now()->toDateTimeString(),
                'added_by' => 0,
            ];
            array_push($this->imported_list, $insertArray);
        }
    }

    public function export_data(){

        // foreach($this->imported_list as $key=>$row){

        //     $this->imported_list[$key]['intake_id']= $list_info->intake_id;
        //     $this->imported_list[$key]['uni_id']= $auth_user->institute_id;
        //     $this->imported_list[$key]['added_by']= $auth_user->id;

        // }

        return [
            'data_array'=> $this->imported_list
        ];
    }
    
    public function onError(\Throwable $e)
    {
        return res_msg('Excel file import failed!', 403);
    }

    public function batchSize(): int
    {
        return 100;
    }

    public function chunkSize(): int
    {
        return 100;
    }
}
