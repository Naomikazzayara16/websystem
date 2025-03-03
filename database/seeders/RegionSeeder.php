<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //COUNTRY
        Region::create([
            'id' => 1,
            'type' => 'country',
            'region_name' => 'Indonesia'
        ]);


        //CITY
        Region::create([
            'id' => 2,
            'type' => 'city',
            'region_name' => 'Bandung'
        ]);

        Region::create([
            'id' => 3,
            'type' => 'city',
            'region_name' => 'Jakarta'
        ]);

        Region::create([
            'id' => 4,
            'type' => 'city',
            'region_name' => 'Surabaya'
        ]);

        //PROVICE
        Region::create([
            'id' => 5,
            'type' => 'province',
            'region_name' => 'DKI Jakarta'
        ]);

        Region::create([
            'id' => 6,
            'type' => 'province',
            'region_name' => 'Jawa Barat'
        ]);

        Region::create([
            'id' => 7,
            'type' => 'province',
            'region_name' => 'Jawa Timur'
        ]);
    }
}
