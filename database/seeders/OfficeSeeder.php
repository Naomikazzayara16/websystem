<?php

namespace Database\Seeders;

use App\Models\Office;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OfficeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Office::create([
            "guid" => "9c9e0522-6e07-4ea3-b832-40b66edc5986",
            'code' => "WITBDG",
            "office_name" => "WIT Bandung",
            "country_id" => 1,
            "province_id" => 6,
            "city_id" => 2,
            "address" => "Jl. Sukakarya II No.40",
            "phone" => "0222000289",
            "latitude" => "-6.914744",
            "longitude" => "107.609810"
        ]);
    }
}
