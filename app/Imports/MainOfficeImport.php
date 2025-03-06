<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Imports\OfficeImport;  

class MainOfficeImport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Office Data' => new OfficeImport(),
        ];
    }
}
