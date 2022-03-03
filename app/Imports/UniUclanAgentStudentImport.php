<?php

namespace App\Imports;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;
use Maatwebsite\Excel\Concerns\WithBatchInserts;

class UniUclanAgentStudentImport implements ToModel, SkipsEmptyRows, SkipsOnError, WithHeadingRow, WithChunkReading, WithBatchInserts
{
    use Importable, RemembersRowNumber;
    private $imported_list = [];
    private $matchEmailRows = [];
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row){

        $now = new Carbon;

        // if(isset($row['course_level']) && $row['course_level']){
        //     $country=model('Country')::where('name', $row['country'])->first();
        // }else{
        //     $country=NULL;
        // }

        if(isset($row['country'])){
            $country=model('Country')::where('name', $row['country'])->first();
        }else{
            $country=NULL;
        }

        if(isset($row['course_level']) && $row['course_level']){
            $course_level = model('CourseLevel')::where('name', $row['course_level'])->first();
        }else{
            $course_level=NULL;
        }
        

        // $intake=model('UniversityIntake')::whereMonth(
        //     'intake_month', $row['intake_month']
        // )->whereYear(
        //     'intake_month', $row['intake_year']
        // )->first();

        $agentCompany = model('AgentCompany')::where('agent_code', $row['agent_banner_code'])->first();

        $domicile = 0;

        $agent_student_exists=FALSE;

        if($agentCompany){

            $agent_student_exists=model('AgentStudent')::where([
                'uni_ref_no'=>$row['uni_ref_no'],
                //'agent_company_id'=>$agentCompany->id
            ])->whereMonth(
                'intake_month', $row['intake_month']
            )->whereYear(
                'intake_month', $row['intake_year']
            )->exists();

            if ($country) {
                $recruitmentMarket = model('RecruitmentMarket')::where([
                    'agent_company_id' => $agentCompany->id,
                    'country_id' => $country->id,
                ])->first();

                $domicile = $recruitmentMarket ? 1 : 0;
            }

        }

        $funding_source=empty($row['funding_source'])?'Self Funded':$row['funding_source'];

        if(empty($row['dob'])){
            $dob=NULL;
        }else{
            $parsed_excel_dob=parse_excel_date($row['dob']);
            if($parsed_excel_dob){
                $dob=$parsed_excel_dob->toDateTimeString();
            }else $dob=NULL;
        }

        $insertArray = [
            'agent_banner_code' => $row['agent_banner_code'],
            'agent_company_name' => $agentCompany ? $agentCompany->name : '',
            'match_agent_banner_code' => $agentCompany ? 1 : 0,
            'uni_ref_no' => $row['uni_ref_no'],
            'duplicate_uni_ref_no' =>$agent_student_exists,
            'first_name' => $row['first_name'],
            'last_name' => $row['last_name'],
            'dob' =>$dob,
            'funding_source'=>$funding_source,
            'country_id' => $country ? $country->id : NULL,
            'subject' => empty($row['subject'])?NULL:$row['subject'],
            'course_level' => empty($row['course_level'])?NULL:$row['course_level'],
            'tuition_fee' => empty($row['tuition_fee'])?NULL:$row['tuition_fee'],
            'course_level_id' => $course_level ? $course_level->id : NULL,
            'intake_month' => $row['intake_month'],
            'intake_year' => $row['intake_year'],
            'intake_id' =>NULL,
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
