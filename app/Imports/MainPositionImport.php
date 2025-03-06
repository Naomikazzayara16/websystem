<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Imports\PositionImport;  

class MainPositionImport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Position Data' => new PositionImport(),
        ];
    }
}
