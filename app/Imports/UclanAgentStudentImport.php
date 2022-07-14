<?php

namespace App\Imports;

use Carbon\Carbon;
use App\Models\AgentStudent;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;

class UclanAgentStudentImport implements ToModel, SkipsEmptyRows, SkipsOnError, WithHeadingRow, WithChunkReading, WithBatchInserts
{
    use Importable, RemembersRowNumber;
    private $imported_list = [];
    private $matchEmailRows = [];
    private $agentCompany;

    public function __construct($agentCompany = NULL)
    {
        $this->agentCompany = $agentCompany;
    }

    public function model(array $row){

        $now = new Carbon;

        if(isset($row['country'])){
            $country = model('Country')::where('name', $row['country'])->first();
        }else{
            $country=NULL;
        }
        // $course_level = model('CourseLevel')::where('name', $row['course_level'])->first();

        /* $intake = model('UniversityIntake')::whereMonth(
            'intake_month', $row['intake_month']
        )->whereYear(
            'intake_month', $row['intake_year'
        ])->first(); */
        $domicile = 0;

        if ($country) {
            $recruitmentMarket = model('RecruitmentMarket')::where([
                'agent_company_id' => $this->agentCompany->id,
                'country_id' => $country->id,
            ])->first();

            $domicile = $recruitmentMarket ? 1 : 0;
        }

        if(empty($row['dob'])){
            $dob=NULL;
        }else{
            $parsed_excel_dob=parse_excel_date($row['dob']);
            if($parsed_excel_dob){
                $dob=$parsed_excel_dob->toDateTimeString();
            }else $dob=NULL;
        }

        if(isset($row['student_id'])){
            $uni_ref_no=$row['student_id'];
        }elseif(isset($row['uni_ref_no'])){
            $uni_ref_no=$row['uni_ref_no'];
        }else{
            $uni_ref_no=NULL;
        }

        $insertArray = [
            'uni_ref_no'=>$uni_ref_no,
            'first_name' => $row['first_name'],
            'last_name' => $row['last_name'],
            'dob' => $dob,
            'country_id' => $country ? $country->id : NULL,
            'subject' => '',
            // 'course_level' => $row['course_level'],
            // 'tuition_fee' => $row['tuition_fee'],
            // 'course_level_id' => $course_level ? $course_level->id : NULL,
            'intake_month' => $row['intake_month'],
            'intake_year' => $row['intake_year'],
            // 'funding_source' => $row['funding_source'],
            'intake_id' => NULL,
            'country_name' => $country ? $country->name : NULL,
            'nationality' => $country ? $country->citizenship : NULL,
            'domicile' => $domicile,
        ];

        array_push($this->imported_list, $insertArray);
                                            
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
