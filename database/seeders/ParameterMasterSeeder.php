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
            'parameter_master_name' => 'Project Platform'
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
            'parameter_master_name' => 'Leads Detail Type'
        ]);
        ParameterMaster::firstOrCreate(
            ['id' => 31],
            ['parameter_master_name' => 'Reimbursement Category']
        );
        ParameterMaster::firstOrCreate(
            ['id' => 32],
            ['parameter_master_name' => 'Reimbursement Type']
        );
        ParameterMaster::firstOrCreate(
            ['id' => 33],
            ['parameter_master_name' => 'Reimbursement Status']
        );
        ParameterMaster::firstOrCreate(
            ['id' => 34],
            ['parameter_master_name' => 'Reimbursement Detail Status']
        );
        ParameterMaster::firstOrCreate(
            ['id' => 35],
            ['parameter_master_name' => 'Inventory Status']
        );
        ParameterMaster::firstOrCreate(
            ['id' => 36],
            ['parameter_master_name' => 'Inventory Category']
        );
        ParameterMaster::firstOrCreate(
            ['id' => 37],
            ['parameter_master_name' => 'Inventory Vendor']
        );
    }
}
