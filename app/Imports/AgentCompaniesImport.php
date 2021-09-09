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
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $country = model('Country')::where('name', $row['country_name'])->first();
        $regionalCountry = model('RegionsCountry')::where('country_id', $country->id)->first();
        $supervisor = model('RegionalSupervisorSetting')::where('region_id', $regionalCountry->region_id)->first();

        return new AgentCompany([
            'country_id' => $country->id,
            'supervisor_id' => $supervisor->id,
            'agent_mobile_country_id' => $country->id,
            'contact_number_country_id' => $country->id,
            'name' => $row['name'],
            'email' => $row['email'],
            'agent_mobile' => $row['agent_mobile'],
            'contact_person' => $row['contact_person'],
            'contact_number' => $row['contact_number'],
            'created_at' => Carbon::now()
        ]);
    }

    public function onError(\Throwable $e)
    {
        return res_msg('Excel file import failed!', 403);
    }

    public function batchSize(): int
    {
        return 1000;
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
