<?php

namespace App\Imports;

use App\Models\Client;
use App\Models\Company;
use App\Models\Region;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class CompanyImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {

        $city = Region::where('region_name', $row['city'])->first();
        if($city == null){
            $city = Region::create([
                'type' => 'city',
                'region_name' => $row['city']
            ]);
        }

        $province = Region::where('region_name', $row['province'])->first();
        if($province == null){
            $province = Region::create([
                'type' => 'province',
                'region_name' => $row['province']
            ]);
        }

        $country = Region::where('region_name', $row['country'])->first();
        if($country == null){
            $country = Region::create([
                'type' => 'country',
                'region_name' => $row['country']
            ]);
        }

        return new Company([
            'code' => $row['code'],
            'company_name' => $row['company_name'],
            'institute' => $row['institute'],
            'address' => $row['address'],
            'city_id' => $city->id,
            'province_id' => $province->id,
            'country_id' => $country->id,
            'email' => $row['email'],
            'phone_number' => $row['phone_number'],
            'npwp' => $row['npwp'],
            'url_website' => $row['website'],
            'url_legal' => $row['url_legal'],
        ]);
    }

    public function rules(): array
    {
        return [
            'code' => 'required | unique:companies,code',
            'company_name' => 'required | string',
            'institute'=> 'required | string',
            'address' => 'required' ,
            'email' => 'nullable | unique:companies,email',
            'phone_number' => 'nullable',
            'city' => 'required',
            'province' => 'required',
            'country' => 'required'
        ];
    }
}
