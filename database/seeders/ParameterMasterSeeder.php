<?php

namespace Database\Seeders;

use App\Models\ParameterMaster;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ParameterMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        // DB::table('parameter_details')->truncate();
        DB::table('parameter_masters')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        ParameterMaster::create([
            'id' => 3,
            'parameter_master_name' => 'Project Level'
    ]);
        ParameterMaster::create([
            'id' => 4,
            'parameter_master_name' => 'Project Status'
        ]);
        ParameterMaster::create([
            'id' => 5,
            'parameter_master_name' => 'Project Type'
        ]);
        ParameterMaster::create([
            'id' => 6,
            'parameter_master_name' => 'Project TOP'
        ]);
        ParameterMaster::create([
            'id' => 7,
            'parameter_master_name' => 'Project Job Employee'
        ]);
        ParameterMaster::create([
            'id' => 8,
            'parameter_master_name' => 'Project Category'
        ]);
        ParameterMaster::create([
            'id' => 9,
            'parameter_master_name' => 'Project Service'
        ]);
        ParameterMaster::create([
            'id' => 10,
            'parameter_master_name' => 'Project Development'
        ]);
        ParameterMaster::create([
            'id' => 13,
            'parameter_master_name' => 'Employee Status'
        ]);
        ParameterMaster::create([
            'id' => 14,
            'parameter_master_name' => 'Employee Type'
        ]);
        ParameterMaster::create([
            'id' => 15,
            'parameter_master_name' => 'Leads Status'
        ]);
        ParameterMaster::create([
            'id' => 16,
            'parameter_master_name' => 'Leads Category'
        ]);
        ParameterMaster::create([
            'id' => 17,
            'parameter_master_name' => 'Project Activity Type'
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
