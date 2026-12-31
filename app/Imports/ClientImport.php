<?php

namespace App\Imports;

use App\Models\Client;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Illuminate\Support\Str;
class ClientImport implements ToModel, WithHeadingRow, WithUpserts
{
    
    public function model(array $row) : Client
    {
        return new Client([
            'cli_full_name' => $row['cli_full_name'],
            'cli_dni' => $row['cli_dni'],
            'cli_phone' => $row['cli_phone'],
            'cli_departament' => $row['cli_departament'],
            'cli_province' => $row['cli_province'],
            'cli_district' => $row['cli_district'],
            'cli_address' => $row['cli_address'],
            'cli_slug' => Str::slug($row['cli_full_name'] . '-' . $row['cli_dni']),
        ]);
    }

    public function uniqueBy(): string
    {
        return 'cli_dni';
    }


}
