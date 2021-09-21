<?php

namespace App\Imports;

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

    public function model(array $row)
    {
        $now = now()->toDateTimeString();

        $insertArray = [
            'agent_ref_no' => 1,
            'first_name' => $row['first_name'],
            'last_name' => $row['last_name'],
            'start_date' => $row['start_date'],
            'uni_ref_no' => $row['uni_ref_no'],
            'intake_id' => $row['intake_id'],
            'uni_id' => $row['uni_id'],
            'verified_at' => $row['verified_at'],
            'duplicate_student_id' => $row['duplicate_student_id'],
            'created_at' => $now,
            'added_by' => 1,
        ];

        return new BulkAgentStudent($insertArray);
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
