<?php

namespace App\Imports;

use App\Models\office;
use App\Models\Region;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class OfficeImport implements ToModel, WithHeadingRow, WithValidation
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

        return new office([
            'code' => $row['code'],
            'office_name' => $row['office_name'],
            'address' => $row['address'],
            'city_id' => $city->id,
            'province_id' => $province->id,
            'country_id' => $country->id,
            'latitude' => $row['latitude'],
            'longitude' => $row['longitude'],
            'phone' => $row['phone'],
            'website' => $row['website'],
            'socmed1' => $row['socmed_1'],
            'socmed2' => $row['socmed_2'],
            'socmed3' => $row['socmed_3'],
        ]);
    }

    public function rules(): array
    {
        return [
            'code' => 'required',
            'office_name' => 'required',
            'country' => 'required',
            'province' => 'required',
            'city' => 'required',
            'address' => 'required',
            'phone' => 'required',
            'website' => 'nullable',
            'socmed_1' => 'nullable',
            'socmed_2' => 'nullable',
            'socmed_3' => 'nullable',
            'latitude' => 'required',
            'longitude' => 'required'
        ];
    }
}
