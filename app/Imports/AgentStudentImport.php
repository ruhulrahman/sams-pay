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

        $insertArray = [
            'uni_ref_no' => $row['uni_ref_no'],
            'first_name' => $row['given_name'],
            'last_name' => $row['family_name'],
            'dob' => $now->parse($row['dob'])->toDateTimeString(),
            'country_id' => $country->id,
            'subject' => $row['subject'],
            'country_name' => $country->name,
            'nationality' => $country->citizenship,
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
