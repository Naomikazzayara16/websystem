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

        Office::create([
            "guid" => "8538919c-317d-4da0-8072-c5fa3adfa61d",
            'code' => "WITJKT",
            "office_name" => "WIT Jakarta",
            "country_id" => 1,
            "province_id" => 5,
            "city_id" => 3,
            "address" => "Rukan Permata Senayan, Blok B26, Grogol Utara, Kec. Kby. Lama, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12210",
            "phone" => "+62222000289",
            "latitude" => "0",
            "longitude" => "0"
        ]);

        Office::create([
            "guid" => "cce04c5e-1ae7-4b3b-b246-ffeb5b9b5d54",
            'code' => "WITSBY",
            "office_name" => "WIT Surabaya",
            "country_id" => 1,
            "province_id" => 7,
            "city_id" => 4,
            "address" => "Jl. Arief Rahman Hakim No.187, Keputih, Kec. Sukolilo, Jawa, Timur, Surabaya, Jawa Timur 60117",
            "phone" => "+62222000289",
            "latitude" => "0",
            "longitude" => "0"
        ]);
    }
}
