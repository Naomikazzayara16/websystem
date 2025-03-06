<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Imports\CompanyImport;  

class MainCompanyImport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Company Data' => new CompanyImport(),
        ];
    }
}
