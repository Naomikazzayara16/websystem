<?php

namespace Database\Seeders;

use App\Models\ParameterMaster;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ParameterMaster::create([
            'id' => 18,
            'parameter_master_name' => 'Task Type'
        ]);
        ParameterMaster::create([
            'id' => 19,
            'parameter_master_name' => 'Task Level'
        ]);
        ParameterMaster::create([
            'id' => 20,
            'parameter_master_name' => 'Task Category'
        ]);
        ParameterMaster::create([
            'id' => 21,
            'parameter_master_name' => 'Task Priority'
        ]);
        ParameterMaster::create([
            'id' => 22,
            'parameter_master_name' => 'Task Status'
        ]);
        // ParameterMaster::create([
        //     'id' => 23,
        //     'parameter_master_name' => 'Task Group By'
        // ]);
    }
}
