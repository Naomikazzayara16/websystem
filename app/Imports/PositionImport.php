<?php

namespace App\Imports;

use App\Models\Position;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class PositionImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Position([
            'code' => $row['code'],
            'position_name' => $row['position_name'],
            'description' => $row['description']
        ]);
    }

    public function rules(): array
    {
        return [
            'code' => 'nullable | unique:positions,code',
            'position_name' => 'required',
            'description' => 'nullable'
        ];
    }
}
