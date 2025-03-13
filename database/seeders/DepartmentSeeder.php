<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Department::create([
            'guid' => '87ef5817-e5a0-46a8-b862-a9d8ed7f185e',
            'code' => 'DEP-1',
            'department_name' => 'Finance',
        ]);

        Department::create([
            'guid' => '2037e615-a3a9-4b0f-a9ae-a8bcbd829068',
            'code' => 'DEP-2',
            'department_name' => 'Marketing',
        ]);

        Department::create([
            'guid' => '06c2a184-3ed0-4b37-a957-a1a69ab08ac7',
            'code' => 'DEP-3',
            'department_name' => 'Infrastructure',
        ]);

        Department::create([
            'guid' => '8c7e7652-8910-4cde-bfe4-3ab97fca8511',
            'code' => 'DEP-4',
            'department_name' => 'Operational',
        ]);

        Department::create([
            'guid' => 'b0cc7d8e-e7d8-48ff-aff7-654e268638cd',
            'code' => 'DEP-5',
            'department_name' => 'Technology',
        ]);

        Department::create([
            'guid' => 'a05f24b5-3f82-4f23-b500-bff7b684e4da',
            'code' => 'DEP-6',
            'department_name' => 'Freelance',
        ]);

        Department::create([
            'guid' => '25709cce-53e5-4f13-b27c-883444f06889',
            'code' => 'DEP-7',
            'department_name' => 'Intenship',
        ]);
    }
}
