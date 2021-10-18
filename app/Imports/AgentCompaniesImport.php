<?php

namespace App\Imports;

use Carbon\Carbon;
use App\Models\AgentCompany;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;
use Maatwebsite\Excel\Concerns\WithBatchInserts;

class AgentCompaniesImport implements ToModel, SkipsEmptyRows, SkipsOnError, WithHeadingRow, WithChunkReading, WithBatchInserts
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

        $matchEmailRows = AgentCompany::where('email', $row['email'])->first();

        $country = model('Country')::where('name', $row['country_name'])->first();
        $regionalCountry = model('RegionsCountry')::where('country_id', $country->id)->first();
        $supervisor = '';
        if($regionalCountry){
            $supervisor = model('RegionalSupervisorSetting')::where('region_id', $regionalCountry->region_id)->first();
        }

        if(empty($row['banner_code'])){
            $banner_code_exists=FALSE;
        }else{
            $banner_code_exists=AgentCompany::where('agent_code', $row['banner_code'])->exists();
        }

        $user = model('User')::where('email', $row['email'])->first();

        $insertArray = [
            'country_id' => $country->id,
            'supervisor_id' => $supervisor ? $supervisor->id : 0,
            'agent_mobile_country_id' => $country->id,
            'contact_number_country_id' => $country->id,
            'name' => $row['name'],
            'email' => $row['email'],
            'agent_mobile' => empty($row['agent_mobile'])?NULL:$row['agent_mobile'],
            'contact_person' => $row['contact_person'],
            'contact_email' => $row['contact_email'],
            'contact_number' => $row['contact_number'],
            'created_at' => $now,
            'duplicate_item' => ($matchEmailRows || $banner_code_exists || $user) ? 1 : 0,
            'country_name' => $country->name,
            'calling_code' => $country->calling_code,
            'agent_code'=>empty($row['banner_code'])?NULL:$row['banner_code'],
            'agreement_expiry'=>$row['agreement_expiry']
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
