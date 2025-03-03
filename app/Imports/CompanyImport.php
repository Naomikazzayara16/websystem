<?php

namespace App\Imports;

use App\Models\Client;
use App\Models\Company;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class CompanyImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    protected static $company = null;
    public function model(array $row)
    {
        if ($row['company_name'] != null) {
            self::$company = Company::firstOrCreate(
                ['code' => $row['code']],
                [
                    'company_name' => $row['company_name'],
                    'institute' => $row['institute'],
                    'address' => $row['address'],
                    'email' => $row['email'],
                    'phone_number' => $row['phone_number']
                ]
            );
        }

        if ($row['client_code'] != null) {
            Client::firstOrCreate(
                ['code' => $row['client_code']],
                [
                    'company_guid' => self::$company->guid ?? null,
                    'client_name' => $row['client_name'],
                    'email' => $row['client_email'],
                    'phone_number' => !empty($row['client_phone']) || $row['client_phone'] != null ? $row['client_phone'] : null
                ]
            );
        }

        return self::$company;
    }
}
