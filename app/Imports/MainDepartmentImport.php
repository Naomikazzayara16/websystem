<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Imports\DepartmentImport;  

class MainDepartmentImport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Example' => new DepartmentImport(),
        ];
    }
}
