<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Imports\DivisionImport;  

class MainDivisionImport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Division Data' => new DivisionImport(),
        ];
    }
}
