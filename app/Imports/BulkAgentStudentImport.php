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
use DB;

class BulkAgentStudentImport implements ToModel, SkipsEmptyRows, SkipsOnError, WithHeadingRow, WithChunkReading, WithBatchInserts
{
    use Importable, RemembersRowNumber;
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $now = now()->toDateTimeString();

        // DB::table('users')->insert[
        //     'agent_ref_no' => $row['agent_ref_no'],
        //     'first_name' => $row['first_name'],
        //     'last_name' => $row['last_name'],
        //     'start_date' => $row['start_date'],
        //     'uni_ref_no' => $row['uni_ref_no'],
        //     'intake_id' => 1,
        //     'uni_id' => 1,
        //     'created_at' => $now,
        //     'added_by' => 1,
        // ];

        DB::table('bulk_agent_students')->insert(
             array(
                'agent_ref_no' => $row['agent_ref_no'],
                'first_name' => $row['first_name'],
                'last_name' => $row['last_name'],
                'start_date' => $row['start_date'],
                'uni_ref_no' => $row['uni_ref_no'],
                'intake_id' => 1,
                'uni_id' => 1,
                'created_at' => $now,
                'added_by' => 1,
             )
        );
        // return new BulkAgentStudent($insertArray);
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
