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
            ['id' => 37, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'Web App', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 38, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'Mobile App', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 39, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'IT Procurement', 'value2' => null, 'description' => null, 'order_number' => 3],
            ['id' => 40, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'WMS', 'value2' => null, 'description' => null, 'order_number' => 4],
            ['id' => 41, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'Web & Mobile App', 'value2' => null, 'description' => null, 'order_number' => 5],
            ['id' => 42, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'IoT', 'value2' => null, 'description' => null, 'order_number' => 6],
            ['id' => 43, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'Infrastructure & Networking', 'value2' => null, 'description' => null, 'order_number' => 7],
            ['id' => 44, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'Website', 'value2' => null, 'description' => null, 'order_number' => 8],
            ['id' => 45, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'Consultant', 'value2' => null, 'description' => null, 'order_number' => 9],
            ['id' => 46, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'Branding', 'value2' => null, 'description' => null, 'order_number' => 10],
            ['id' => 47, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'Analysis', 'value2' => null, 'description' => null, 'order_number' => 11],
            ['id' => 48, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'Partnership', 'value2' => null, 'description' => null, 'order_number' => 12],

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
            ['id' => 65, 'parameter_master_id' => 15, 'parent_id' => null, 'value1' => 'No Deal', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 8],
            ['id' => 66, 'parameter_master_id' => 15, 'parent_id' => null, 'value1' => 'Hold', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 9],

            //Leads Category
            ['id' => 67, 'parameter_master_id' => 16, 'parent_id' => null, 'value1' => 'Web App', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 68, 'parameter_master_id' => 16, 'parent_id' => null, 'value1' => 'Mobile App', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 69, 'parameter_master_id' => 16, 'parent_id' => null, 'value1' => 'IT Procurement', 'value2' => null, 'description' => null, 'order_number' => 3],
            ['id' => 70, 'parameter_master_id' => 16, 'parent_id' => null, 'value1' => 'WMS', 'value2' => null, 'description' => null, 'order_number' => 4],
            ['id' => 71, 'parameter_master_id' => 16, 'parent_id' => null, 'value1' => 'Web & Mobile App', 'value2' => null, 'description' => null, 'order_number' => 5],
            ['id' => 72, 'parameter_master_id' => 16, 'parent_id' => null, 'value1' => 'IoT', 'value2' => null, 'description' => null, 'order_number' => 6],
            ['id' => 73, 'parameter_master_id' => 16, 'parent_id' => null, 'value1' => 'Infrastructure & Networking', 'value2' => null, 'description' => null, 'order_number' => 7],
            ['id' => 74, 'parameter_master_id' => 16, 'parent_id' => null, 'value1' => 'Website', 'value2' => null, 'description' => null, 'order_number' => 8],
            ['id' => 75, 'parameter_master_id' => 16, 'parent_id' => null, 'value1' => 'Consultant', 'value2' => null, 'description' => null, 'order_number' => 9],
            ['id' => 76, 'parameter_master_id' => 16, 'parent_id' => null, 'value1' => 'Branding', 'value2' => null, 'description' => null, 'order_number' => 10],
            ['id' => 77, 'parameter_master_id' => 16, 'parent_id' => null, 'value1' => 'Analysis', 'value2' => null, 'description' => null, 'order_number' => 11],
            ['id' => 78, 'parameter_master_id' => 16, 'parent_id' => null, 'value1' => 'Partnership', 'value2' => null, 'description' => null, 'order_number' => 12],
            ['id' => 79, 'parameter_master_id' => 16, 'parent_id' => null, 'value1' => 'Training', 'value2' => null, 'description' => null, 'order_number' => 13],
            ['id' => 80, 'parameter_master_id' => 16, 'parent_id' => null, 'value1' => 'Setup Setting', 'value2' => null, 'description' => null, 'order_number' => 14],

            //Leads Activity Type
            ['id' => 81, 'parameter_master_id' => 18, 'parent_id' => null, 'value1' => 'Meeting', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 82, 'parameter_master_id' => 18, 'parent_id' => null, 'value1' => 'Call', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 83, 'parameter_master_id' => 18, 'parent_id' => null, 'value1' => 'Follow Up', 'value2' => null, 'description' => null, 'order_number' => 3],
            ['id' => 84, 'parameter_master_id' => 18, 'parent_id' => null, 'value1' => 'Others', 'value2' => null, 'description' => null, 'order_number' => 4],

            //Leads Activity Status
            ['id' => 85, 'parameter_master_id' => 19, 'parent_id' => null, 'value1' => 'To Do', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 86, 'parameter_master_id' => 19, 'parent_id' => null, 'value1' => 'In Progress', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 87, 'parameter_master_id' => 19, 'parent_id' => null, 'value1' => 'Done', 'value2' => null, 'description' => null, 'order_number' => 3],

            //Leads Document Type
            ['id' => 88, 'parameter_master_id' => 25, 'parent_id' => null, 'value1' => 'NDA', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 89, 'parameter_master_id' => 25, 'parent_id' => null, 'value1' => 'PKS', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 90, 'parameter_master_id' => 25, 'parent_id' => null, 'value1' => 'Quotation', 'value2' => null, 'description' => null, 'order_number' => 3],

            //Leads Notes Type
            ['id' => 91, 'parameter_master_id' => 26, 'parent_id' => null, 'value1' => 'Important', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 92, 'parameter_master_id' => 26, 'parent_id' => null, 'value1' => 'Urgent', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 93, 'parameter_master_id' => 26, 'parent_id' => null, 'value1' => 'None', 'value2' => null, 'description' => null, 'order_number' => 3],

            //Project Status
            ['id' => 94, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'Training', 'value2' => null, 'description' => null, 'order_number' => 13],
            ['id' => 95, 'parameter_master_id' => 8, 'parent_id' => null, 'value1' => 'Setup Setting', 'value2' => null, 'description' => null, 'order_number' => 14],

            //Project Service
            ['id' => 96, 'parameter_master_id' => 9, 'parent_id' => null, 'value1' => 'Dashboard', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 97, 'parameter_master_id' => 9, 'parent_id' => null, 'value1' => 'Mobile', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 98, 'parameter_master_id' => 9, 'parent_id' => null, 'value1' => 'Infrastructure', 'value2' => null, 'description' => null, 'order_number' => 3],
            ['id' => 99, 'parameter_master_id' => 9, 'parent_id' => null, 'value1' => 'IoT', 'value2' => null, 'description' => null, 'order_number' => 4],

            //Project Integration
            ['id' => 100, 'parameter_master_id' => 10, 'parent_id' => null, 'value1' => 'Xendit', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 101, 'parameter_master_id' => 10, 'parent_id' => null, 'value1' => 'Flip', 'value2' => null, 'description' => null, 'order_number' => 2],

            //Project Activity Type
            ['id' => 102, 'parameter_master_id' => 17, 'parent_id' => null, 'value1' => 'Meeting', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 103, 'parameter_master_id' => 17, 'parent_id' => null, 'value1' => 'Visit', 'value2' => null, 'description' => null, 'order_number' => 2],

            //Task Type
            ['id' => 104, 'parameter_master_id' => 20, 'parent_id' => null, 'value1' => 'In Scope', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 105, 'parameter_master_id' => 20, 'parent_id' => null, 'value1' => 'Revision', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 106, 'parameter_master_id' => 20, 'parent_id' => null, 'value1' => 'New Featurea', 'value2' => null, 'description' => null, 'order_number' => 3],

            //Task Level
            ['id' => 107, 'parameter_master_id' => 21, 'parent_id' => null, 'value1' => 'Minor', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 108, 'parameter_master_id' => 21, 'parent_id' => null, 'value1' => 'Moderate', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 109, 'parameter_master_id' => 21, 'parent_id' => null, 'value1' => 'Major', 'value2' => null, 'description' => null, 'order_number' => 3],

            //Task Category
            ['id' => 110, 'parameter_master_id' => 22, 'parent_id' => null, 'value1' => 'Analysis', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 111, 'parameter_master_id' => 22, 'parent_id' => null, 'value1' => 'Design', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 112, 'parameter_master_id' => 22, 'parent_id' => null, 'value1' => 'Backend', 'value2' => null, 'description' => null, 'order_number' => 3],
            ['id' => 113, 'parameter_master_id' => 22, 'parent_id' => null, 'value1' => 'Frontend', 'value2' => null, 'description' => null, 'order_number' => 4],
            ['id' => 114, 'parameter_master_id' => 22, 'parent_id' => null, 'value1' => 'Mobile', 'value2' => null, 'description' => null, 'order_number' => 5],
            ['id' => 115, 'parameter_master_id' => 22, 'parent_id' => null, 'value1' => 'QA', 'value2' => null, 'description' => null, 'order_number' => 6],
            ['id' => 116, 'parameter_master_id' => 22, 'parent_id' => null, 'value1' => 'DevOps', 'value2' => null, 'description' => null, 'order_number' => 7],

            //Task Priority
            ['id' => 117, 'parameter_master_id' => 23, 'parent_id' => null, 'value1' => 'None', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 118, 'parameter_master_id' => 23, 'parent_id' => null, 'value1' => 'Low', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 119, 'parameter_master_id' => 23, 'parent_id' => null, 'value1' => 'Medium', 'value2' => null, 'description' => null, 'order_number' => 3],
            ['id' => 120, 'parameter_master_id' => 23, 'parent_id' => null, 'value1' => 'High', 'value2' => null, 'description' => null, 'order_number' => 4],
            ['id' => 121, 'parameter_master_id' => 23, 'parent_id' => null, 'value1' => 'Hold', 'value2' => null, 'description' => null, 'order_number' => 5],
            ['id' => 122, 'parameter_master_id' => 23, 'parent_id' => null, 'value1' => 'Cancel', 'value2' => null, 'description' => null, 'order_number' => 6],

            //Task Status
            ['id' => 123, 'parameter_master_id' => 24, 'parent_id' => null, 'value1' => 'Not Started', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 124, 'parameter_master_id' => 24, 'parent_id' => null, 'value1' => 'In Progress', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 125, 'parameter_master_id' => 24, 'parent_id' => null, 'value1' => 'Testing', 'value2' => null, 'description' => null, 'order_number' => 3],
            ['id' => 126, 'parameter_master_id' => 24, 'parent_id' => null, 'value1' => 'Done', 'value2' => null, 'description' => null, 'order_number' => 4],

            //Product Category
            ['id' => 127, 'parameter_master_id' => 27, 'parent_id' => null, 'value1' => 'Digital Services', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 128, 'parameter_master_id' => 27, 'parent_id' => null, 'value1' => 'Enterprise Services', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 129, 'parameter_master_id' => 27, 'parent_id' => null, 'value1' => 'Tech Support', 'value2' => null, 'description' => null, 'order_number' => 3],
            ['id' => 130, 'parameter_master_id' => 27, 'parent_id' => null, 'value1' => 'IoT Services', 'value2' => null, 'description' => null, 'order_number' => 4],

            //Product Type
            ['id' => 131, 'parameter_master_id' => 28, 'parent_id' => null, 'value1' => 'Basic', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 132, 'parameter_master_id' => 28, 'parent_id' => null, 'value1' => 'Advance', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 133, 'parameter_master_id' => 28, 'parent_id' => null, 'value1' => 'Enterprise', 'value2' => null, 'description' => null, 'order_number' => 3],

            //Product Commercial Category
            ['id' => 134, 'parameter_master_id' => 29, 'parent_id' => null, 'value1' => 'Product', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 135, 'parameter_master_id' => 29, 'parent_id' => null, 'value1' => 'Service', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 136, 'parameter_master_id' => 29, 'parent_id' => null, 'value1' => 'Maintennace', 'value2' => null, 'description' => null, 'order_number' => 3],

            //Product Commercial Type
            ['id' => 137, 'parameter_master_id' => 30, 'parent_id' => null, 'value1' => 'Basic', 'value2' => null, 'description' => null, 'order_number' => 1],
            ['id' => 138, 'parameter_master_id' => 30, 'parent_id' => null, 'value1' => 'Advance', 'value2' => null, 'description' => null, 'order_number' => 2],
            ['id' => 139, 'parameter_master_id' => 30, 'parent_id' => null, 'value1' => 'Enterprise', 'value2' => null, 'description' => null, 'order_number' => 3],

            // Leave Request Type
            ['id' => 93, 'parameter_master_id' => 31, 'parent_id'=> null, 'value1' => 'Personal Issue', 'value2'=>null,'value3'=>null, 'description'=> null, 'order_number' => 1],
            ['id' => 94, 'parameter_master_id' => 31, 'parent_id'=> null, 'value1' => 'Cuti Menikah', 'value2'=>null,'value3'=>null, 'description'=> null, 'order_number' => 2],
            ['id' => 95, 'parameter_master_id' => 31, 'parent_id'=> null, 'value1' => 'Cuti Sakit', 'value2'=>null,'value3'=>null, 'description'=> null, 'order_number' => 3],
            
            //Leave Request Status
            ['id' => 96, 'parameter_master_id' => 32, 'parent_id'=> null, 'value1' => 'Draft', 'value2'=>null,'value3'=>null, 'description'=> null, 'order_number' => 1],
            ['id' => 97, 'parameter_master_id' => 32, 'parent_id'=> null, 'value1' => 'Waiting', 'value2'=>null,'value3'=>null, 'description'=> null, 'order_number' => 2],
            ['id' => 98, 'parameter_master_id' => 32, 'parent_id'=> null, 'value1' => 'Finish', 'value2'=>null,'value3'=>null, 'description'=> null, 'order_number' => 3],
            ['id' => 99, 'parameter_master_id' => 32, 'parent_id'=> null, 'value1' => 'Rejected', 'value2'=>null,'value3'=>null, 'description'=> null, 'order_number' => 4],
        
            //Employee Config Type
            ['id' => 100, 'parameter_master_id' => 33, 'parent_id'=> null, 'value1' => 'Maximum Leave Days', 'value2'=>null,'value3'=>null, 'description'=> null, 'order_number' => 4],
        ];

        foreach ($parameterDetails as $parameterDetail) {
            ParameterDetail::create($parameterDetail);
        }
    }
}
