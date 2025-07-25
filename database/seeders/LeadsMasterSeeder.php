<?php

namespace Database\Seeders;

use App\Models\ParameterMaster;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LeadsMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ParameterMaster::create([
            'id' => 25,
            'parameter_master_name' => 'Leads Document Type'
        ]);

        ParameterMaster::create([
            'id' => 26,
            'parameter_master_name' => 'Leads Notes Status'
        ]);
    }
}
