<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MainClientImport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Client Data' => new ClientImport(),
        ];
    }
}
