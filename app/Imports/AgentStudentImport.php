<?php

namespace App\Imports;

use Carbon\Carbon;
use App\Models\AgentStudent;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;
use Maatwebsite\Excel\Concerns\WithBatchInserts;

class AgentStudentImport implements ToModel, SkipsEmptyRows, SkipsOnError, WithHeadingRow, WithChunkReading, WithBatchInserts
{
    use Importable, RemembersRowNumber;
    private $imported_list = [];
    private $matchEmailRows = [];
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $now = now()->toDateTimeString();

        $matchEmailRows = AgentStudent::where('email', $row['email'])->first();

        $insertArray = [
            'uni_ref_no' => $row['uni_ref_no'],
            'nationality_id' => $row['nationality_id'],
            'first_name' => $row['first_name'],
            'last_name' => $row['last_name'],
            'email' => $row['email'],
            'duplicate_item' => $matchEmailRows ? 1 : 0,
            'dob' => $row['dob'],
            'mobile' => $row['mobile'],
            'gender' => $row['gender'],
            'passport_no' => $row['passport_no'],
            'intake_id' => $row['intake_id'],
            'course_level_id' => $row['course_level_id'],
            'subject_name' => $row['subject_name'],
            'tuition_fee' => $row['tuition_fee'],
            'progression' => $row['progression'],
            'commission_type' => $row['commission_type']
        ];

        array_push($this->imported_list, $insertArray);

        // foreach($insertArray as $item) {
        //     $matchEmailRows = AgentCompany::where('email', $item['email'])->first();
        // }

        // array_push($this->duplicate_list, $$matchEmailRows);

        // return new AgentCompany($insertArray);
    }

    public function getImportedRows()
    {
        return $this->imported_list;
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
