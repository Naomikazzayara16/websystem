<?php

namespace Database\Seeders;

use App\Models\ParameterMaster;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ParameterMasterNewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ParameterMaster::where('id', 9)->update([
            'parameter_master_name' => 'Project Service',
        ]);

        ParameterMaster::where('id', 16)->update([
            'parameter_master_name' => 'Leads Category',
        ]);

        ParameterMaster::create([
            'id' => 18,
            'parameter_master_name' => 'Leads Activity Type'
        ]);

        ParameterMaster::create([
            'id' => 19,
            'parameter_master_name' => 'Leads Activity Status'
        ]);
        ParameterMaster::create([
            'id' => 20,
            'parameter_master_name' => 'Task Type'
        ]);
        ParameterMaster::create([
            'id' => 21,
            'parameter_master_name' => 'Task Level'
        ]);
        ParameterMaster::create([
            'id' => 22,
            'parameter_master_name' => 'Task Category'
        ]);
        ParameterMaster::create([
            'id' => 23,
            'parameter_master_name' => 'Task Priority'
        ]);
        ParameterMaster::create([
            'id' => 24,
            'parameter_master_name' => 'Task Status'
        ]);
        ParameterMaster::create([
            'id' => 25,
            'parameter_master_name' => 'Leads Document Type'
        ]);

        ParameterMaster::create([
            'id' => 26,
            'parameter_master_name' => 'Leads Notes Status'
        ]);

        ParameterMaster::create([
            'id' => 27,
            'parameter_master_name' => 'Product Category'
        ]);

        ParameterMaster::create([
            'id' => 28,
            'parameter_master_name' => 'Product Type'
        ]);

        ParameterMaster::create([
            'id' => 29,
            'parameter_master_name' => 'Product Commercial Category'
        ]);

        ParameterMaster::create([
            'id' => 30,
            'parameter_master_name' => 'Product Commercial Status'
        ]);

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
