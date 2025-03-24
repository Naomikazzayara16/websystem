<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MainProjectImport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Project Data' => new ProjectImport(),
        ];
    }
}
