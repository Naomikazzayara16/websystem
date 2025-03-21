<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MainNetworkImport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Network Data' => new NetworkImport(),
        ];
    }
}