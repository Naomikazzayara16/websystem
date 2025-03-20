<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MainLeadsImport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Leads Data' => new LeadsImport(),
        ];
    }
}
