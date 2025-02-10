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
        DB::table('parameter_details')->truncate();
        DB::table('parameter_masters')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        ParameterMaster::create([
            'id' => 1,
            'parameter_master_name' => 'Leave Type'
        ]);
        ParameterMaster::create([
            'id' => 2,
            'parameter_master_name' => 'Leave Status Approval'
        ]);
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
            'parameter_master_name' => 'Project Checkpoint'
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
            'parameter_master_name' => 'Server Type'
        ]);
        ParameterMaster::create([
            'id' => 9,
            'parameter_master_name' => 'Reimburse Approval'
        ]);
        ParameterMaster::create([
            'id' => 10,
            'parameter_master_name' => 'Reimburse Status'
        ]);
        ParameterMaster::create([
            'id' => 11,
            'parameter_master_name' => 'Report Project Status Progress'
        ]);
        ParameterMaster::create([
            'id' => 12,
            'parameter_master_name' => 'Report Project Status Intensity'
        ]);
        ParameterMaster::create([
            'id' => 13,
            'parameter_master_name' => 'Employee Status'
        ]);
        ParameterMaster::create([
            'id' => 14,
            'parameter_master_name' => 'Employee Type'
        ]);
    }
}
