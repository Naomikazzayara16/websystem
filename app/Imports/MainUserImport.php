<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Imports\UserImport;  

class MainUserImport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Employee Data' => new UserImport(),
        ];
    }
}
