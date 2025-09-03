<?php

namespace Database\Seeders;

use App\Models\ParameterMaster;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductCommercialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ParameterMaster::create([
            'id' => 29,
            'parameter_master_name' => 'Product Commercial Category'
        ]);

        ParameterMaster::create([
            'id' => 30,
            'parameter_master_name' => 'Product Commercial Status'
        ]);
    }
}
