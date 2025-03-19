<?php

namespace App\Imports;

use App\Models\Client;
use App\Models\Company;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ClientImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $company = Company::where('company_name', $row['company_name'])->first();

        return new Client([
            'code' => $row['code'],
            'company_guid' => $company->guid,
            'client_name' => $row['client_name'],
            'phone_number' => $row['phone'],
            'email' =>  $row['email'],
            'npwp' =>  $row['npwp'],
            'id_card' =>  $row['id_card']
        ]);
    }

    public function rules(): array
    {
        return [
            'code' => 'required | unique:clients,code',
            'client_name' => 'required',
            'company_name' => 'required | exists:companies,company_name',
            'email' => 'nullable | unique:clients,email'
        ];
    }
}
