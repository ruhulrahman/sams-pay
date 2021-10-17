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
        $now = new Carbon;

        $country = model('Country')::where('name', $row['country'])->first();
        $course_level = model('CourseLevel')::where('name', $row['course_level'])->first();
        $intake = model('UniversityIntake')::whereMonth('intake_month', $row['intake_month'])
                                            ->whereYear('intake_month', $row['intake_year'])
                                            ->first();
        if (!$intake) {
            $insertArray = [
                'uni_ref_no' => $row['uni_ref_no'],
                'first_name' => $row['given_name'],
                'last_name' => $row['family_name'],
                'dob' => $now->parse($row['dob'])->toDateTimeString(),
                'country_id' => $country->id,
                'subject' => $row['subject'],
                'course_level' => $row['course_level'],
                'tuition_fee' => $row['tuition_fee'],
                'course_level_id' => $course_level->id,
                'intake_month' => '',
                'intake_year' => $row['intake_year'],
                'intake_id' => '',
                'country_name' => $country->name,
                'nationality' => $country->citizenship,
            ];

            array_push($this->imported_list, $insertArray);
        } else {
            $insertArray = [
                'uni_ref_no' => $row['uni_ref_no'],
                'first_name' => $row['given_name'],
                'last_name' => $row['family_name'],
                'dob' => $now->parse($row['dob'])->toDateTimeString(),
                'country_id' => $country->id,
                'subject' => $row['subject'],
                'course_level' => $row['course_level'],
                'tuition_fee' => $row['tuition_fee'],
                'course_level_id' => $course_level->id,
                'intake_month' => $intake->intake_month,
                'intake_year' => $row['intake_year'],
                'intake_id' => cn($intake, 'id', null),
                'country_name' => $country->name,
                'nationality' => $country->citizenship,
            ];

            array_push($this->imported_list, $insertArray);
        }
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
