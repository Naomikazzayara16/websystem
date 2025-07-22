<?php

namespace Database\Seeders;

use App\Models\ParameterMaster;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LeadsParameterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ParameterMaster::create([
            'id' => 18,
            'parameter_master_name' => 'Leads Activity Type'
        ]);

        ParameterMaster::create([
            'id' => 19,
            'parameter_master_name' => 'Leads Activity Status'
        ]);
    }
}
