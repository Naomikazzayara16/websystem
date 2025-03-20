<?php

namespace App\Imports;

use App\Models\Network;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class NetworkImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Network([
            'network_name' => $row['name'],
            'phone_number' => $row['phone number'],
            'email' => $row['email']
        ]);
    }

    public function rules(): array
    {
        return [
            'network_name' => 'required',
            'email' => 'nullable | email'
        ];
    }
}
