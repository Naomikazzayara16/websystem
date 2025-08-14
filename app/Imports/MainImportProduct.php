<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MainImportProduct implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Product Data' => new ProductImport(),
        ];
    }
}
