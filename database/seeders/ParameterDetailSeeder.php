<?php

namespace Database\Seeders;

use App\Models\ParameterDetail;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ParameterDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('parameter_details')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $parameterDetails = [
            //Project Level
            ['id' => 10, 'parameter_master_id' => 3, 'parent_id' => null, 'value1' => 'Easy', 'value2' => '#2CCFFD', 'description' => null, 'order_number' => 1],
            ['id' => 11, 'parameter_master_id' => 3, 'parent_id' => null, 'value1' => 'Medium', 'value2' => '#3C76FA', 'description' => null, 'order_number' => 2],
            ['id' => 12, 'parameter_master_id' => 3, 'parent_id' => null, 'value1' => 'Hard', 'value2' => '#8B5CF6', 'description' => null, 'order_number' => 3],
            ['id' => 13, 'parameter_master_id' => 3, 'parent_id' => null, 'value1' => 'Very Hard', 'value2' => '#EE3C3B', 'description' => null, 'order_number' => 4],

            //Project Status
            ['id' => 14, 'parameter_master_id' => 4, 'parent_id' => null, 'value1' => 'Not Started', 'value2' => '#F5A609', 'description' => null, 'order_number' => 1],
            ['id' => 15, 'parameter_master_id' => 4, 'parent_id' => null, 'value1' => 'Analysis and Design', 'value2' => '#3C76FA', 'description' => null, 'order_number' => 2],
            ['id' => 16, 'parameter_master_id' => 4, 'parent_id' => null, 'value1' => 'On Going', 'value2' => '#3C76FA', 'description' => null, 'order_number' => 3],
            ['id' => 17, 'parameter_master_id' => 4, 'parent_id' => null, 'value1' => 'Finished', 'value2' => '#319A6A', 'description' => null, 'order_number' => 4],
            ['id' => 18, 'parameter_master_id' => 4, 'parent_id' => null, 'value1' => 'UAT', 'value2' => '#319A6A', 'description' => null, 'order_number' => 5],
            ['id' => 19, 'parameter_master_id' => 4, 'parent_id' => null, 'value1' => 'BAST', 'value2' => '#319A6A', 'description' => null, 'order_number' => 6],
            ['id' => 20, 'parameter_master_id' => 4, 'parent_id' => null, 'value1' => 'Maintenance', 'value2' => '#319A6A', 'description' => null, 'order_number' => 7],
            ['id' => 21, 'parameter_master_id' => 4, 'parent_id' => null, 'value1' => 'Complete', 'value2' => '#319A6A', 'description' => null, 'order_number' => 8],
            ['id' => 22, 'parameter_master_id' => 4, 'parent_id' => null, 'value1' => 'Cancel', 'value2' => '#EE3C3B', 'description' => null, 'order_number' => 9],
            ['id' => 23, 'parameter_master_id' => 4, 'parent_id' => null, 'value1' => 'Hold', 'value2' => '#2CCFFD', 'description' => null, 'order_number' => 20],

            //Project TYPE
            ['id' => 24, 'parameter_master_id' => 5, 'parent_id' => null, 'value1' => 'Project', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 25, 'parameter_master_id' => 5, 'parent_id' => null, 'value1' => 'Product', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 26, 'parameter_master_id' => 5, 'parent_id' => null, 'value1' => 'Infrastructure', 'value2' => null, 'description' => null, 'order_number' => 3],
            ['id' => 27, 'parameter_master_id' => 5, 'parent_id' => null, 'value1' => 'MaaS', 'value2' => null, 'description' => null, 'order_number' => 4],
            ['id' => 28, 'parameter_master_id' => 5, 'parent_id' => null, 'value1' => 'Procurement', 'value2' => null, 'description' => null, 'order_number' => 5],

            //Project TOP
            ['id' => 29, 'parameter_master_id' => 6, 'parent_id' => null, 'value1' => 'Monthly', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 30, 'parameter_master_id' => 6, 'parent_id' => null, 'value1' => 'Annual', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 31, 'parameter_master_id' => 6, 'parent_id' => null, 'value1' => 'Termin', 'value2' => null, 'description' => null, 'order_number' => 3],

            //Project Job Employee
            ['id' => 32, 'parameter_master_id' => 7, 'parent_id' => null, 'value1' => 'Analysist', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 33, 'parameter_master_id' => 7, 'parent_id' => null, 'value1' => 'UI/UX', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 34, 'parameter_master_id' => 7, 'parent_id' => null, 'value1' => 'Back End', 'value2' => null, 'description' => null, 'order_number' => 3],
            ['id' => 35, 'parameter_master_id' => 7, 'parent_id' => null, 'value1' => 'Front End', 'value2' => null, 'description' => null, 'order_number' => 4],
            ['id' => 36, 'parameter_master_id' => 7, 'parent_id' => null, 'value1' => 'Mobile', 'value2' => null, 'description' => null, 'order_number' => 5],

            //Project Category
            ['id' => 37, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'Website', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 38, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'Mobile', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 39, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'IT Procurement', 'value2' => null, 'description' => null, 'order_number' => 3],
            ['id' => 40, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'WMS', 'value2' => null, 'description' => null, 'order_number' => 4],
            ['id' => 41, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'Leisure & Park', 'value2' => null, 'description' => null, 'order_number' => 5],
            ['id' => 42, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'IoT', 'value2' => null, 'description' => null, 'order_number' => 6],

            //Project Platform
            ['id' => 43, 'parameter_master_id' => 9, 'parent_id' => null, 'value1' => 'Dashboard', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 44, 'parameter_master_id' => 9, 'parent_id' => null, 'value1' => 'Mobile', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 45, 'parameter_master_id' => 9, 'parent_id' => null, 'value1' => 'Infrastructure', 'value2' => null, 'description' => null, 'order_number' => 3],
            ['id' => 46, 'parameter_master_id' => 9, 'parent_id' => null, 'value1' => 'IoT', 'value2' => null, 'description' => null, 'order_number' => 4],

            //Project Integration
            ['id' => 47, 'parameter_master_id' => 10, 'parent_id' => null, 'value1' => 'Xendit', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 48, 'parameter_master_id' => 10, 'parent_id' => null, 'value1' => 'Flip', 'value2' => null, 'description' => null, 'order_number' => 2],

            //Employee Status
            ['id' => 49, 'parameter_master_id' => 13, 'parent_id' => null, 'value1' => 'Active', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 1],
            ['id' => 50, 'parameter_master_id' => 13, 'parent_id' => null, 'value1' => 'Not Active', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 2],

            //Employee Type
            ['id' => 51, 'parameter_master_id' => 14, 'parent_id' => null, 'value1' => 'Founder', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 1],
            ['id' => 52, 'parameter_master_id' => 14, 'parent_id' => null, 'value1' => 'Tetap', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 2],
            ['id' => 53, 'parameter_master_id' => 14, 'parent_id' => null, 'value1' => 'Contract', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 3],
            ['id' => 54, 'parameter_master_id' => 14, 'parent_id' => null, 'value1' => 'Probation', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 4],
            ['id' => 56, 'parameter_master_id' => 14, 'parent_id' => null, 'value1' => 'Magang', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 5],
            ['id' => 57, 'parameter_master_id' => 14, 'parent_id' => null, 'value1' => 'Resign', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 6],

            //Leads Status
            ['id' => 58, 'parameter_master_id' => 15, 'parent_id' => null, 'value1' => 'Hot Call', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 1],
            ['id' => 59, 'parameter_master_id' => 15, 'parent_id' => null, 'value1' => 'Warm Call', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 2],
            ['id' => 60, 'parameter_master_id' => 15, 'parent_id' => null, 'value1' => 'Cold Call', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 3],
            ['id' => 61, 'parameter_master_id' => 15, 'parent_id' => null, 'value1' => 'Not Started', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 4],
            ['id' => 62, 'parameter_master_id' => 15, 'parent_id' => null, 'value1' => 'Pitching', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 5],
            ['id' => 63, 'parameter_master_id' => 15, 'parent_id' => null, 'value1' => 'Follow Up', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 6],
            ['id' => 64, 'parameter_master_id' => 15, 'parent_id' => null, 'value1' => 'Deal', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 7],

            //Leads Detail Type
            ['id' => 65, 'parameter_master_id' => 16, 'parent_id' => null, 'value1' => 'Scope of Work', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 1],
            ['id' => 66, 'parameter_master_id' => 16, 'parent_id' => null, 'value1' => 'Price', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 2],
            ['id' => 67, 'parameter_master_id' => 16, 'parent_id' => null, 'value1' => 'Document', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 3],
            ['id' => 68, 'parameter_master_id' => 16, 'parent_id' => null, 'value1' => 'Fee Marketing', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 4],
        ];

        foreach ($parameterDetails as $parameterDetail) {
            ParameterDetail::create($parameterDetail);
        }
    }
}
