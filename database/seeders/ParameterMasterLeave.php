<?php

namespace Database\Seeders;

use App\Models\ParameterMaster;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ParameterMasterLeave extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ParameterMaster::create([
            'id' => 31,
            'parameter_master_name' => 'Leave Type'
        ]);

        ParameterMaster::create([
            'id' => 32,
            'parameter_master_name' => 'Leave Status'
        ]);
        
        ParameterMaster::create([
            'id' => 33,
            'parameter_master_name' => 'Configuration Employee'
        ]);
    }
}
