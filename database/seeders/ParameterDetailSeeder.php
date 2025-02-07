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
            // Leave Type
            // ['guid' => 'f3d3e2ab-6a0d-44d6-9d6c-71f6e3d4f2e0', 'id' => 1, 'parameter_master_guid' => 'efd987cc-e64f-415b-b83a-2ff9be1e17de', 'parent_id' => null, 'value1' => 'Cuti Sakit', 'value2' => null, 'description' => null, 'order_number' => 1, 'status' => 'active'],
            // ['guid' => 'b7df4fa4-565d-47a9-8b9c-fd5073b5ef12', 'id' => 2, 'parameter_master_guid' => 'efd987cc-e64f-415b-b83a-2ff9be1e17de', 'parent_id' => null, 'value1' => 'Cuti Libur', 'value2' => null, 'description' => null, 'order_number' => 2, 'status' => 'active'],
            // ['guid' => 'decc2e7f-6ba4-4f64-910d-b1e6a0cf8f4e', 'id' => 3, 'parameter_master_guid' => 'efd987cc-e64f-415b-b83a-2ff9be1e17de', 'parent_id' => null, 'value1' => 'Cuti Nikah', 'value2' => null, 'description' => null, 'order_number' => 3, 'status' => 'active'],
            // ['guid' => '23d78c74-e29d-4f78-9344-4c82f8a0f731', 'id' => 4, 'parameter_master_guid' => 'efd987cc-e64f-415b-b83a-2ff9be1e17de', 'parent_id' => null, 'value1' => 'Personal Issue', 'value2' => null, 'description' => null, 'order_number' => 4, 'status' => 'active'],
            // ['guid' => 'd3f43150-96c5-472d-9c0b-8c1f17f7e8e5', 'id' => 5, 'parameter_master_guid' => 'efd987cc-e64f-415b-b83a-2ff9be1e17de', 'parent_id' => null, 'value1' => 'Work From Home', 'value2' => null, 'description' => null, 'order_number' => 5, 'status' => 'active'],
            // ['guid' => 'b2e3f47e-178e-4b5a-90b9-3e54b83c522c', 'id' => 6, 'parameter_master_guid' => 'efd987cc-e64f-415b-b83a-2ff9be1e17de', 'parent_id' => null, 'value1' => 'Work From Cafe', 'value2' => null, 'description' => null, 'order_number' => 6, 'status' => 'active'],
            // Leave Status Approval
            // ['guid' => 'e930fc64-bee8-46e4-b750-40863f14a82c', 'id' => 7, 'parameter_master_guid' => 'f12cf2b8-27be-4589-bb34-017602bb3f8b', 'parent_id' => null, 'value1' => 'Submitted', 'value2' => '#F5A609', 'description' => null, 'order_number' => 1, 'status' => 'active'],
            // ['guid' => 'c27c17c6-661f-451b-982e-d2825ffa6a27', 'id' => 8, 'parameter_master_guid' => 'f12cf2b8-27be-4589-bb34-017602bb3f8b', 'parent_id' => null, 'value1' => 'approved', 'value2' => '#319A6A', 'description' => null, 'order_number' => 2, 'status' => 'active'],
            // ['guid' => '9a34cbc7-6f8c-4e7d-b049-9cf245a0e7ce', 'id' => 9, 'parameter_master_guid' => 'f12cf2b8-27be-4589-bb34-017602bb3f8b', 'parent_id' => null, 'value1' => 'rejected', 'value2' => '#EE3C3B', 'description' => null, 'order_number' => 3, 'status' => 'active'],
            // Project Level
            // ['guid' => 'e1b6a328-bf72-4b87-bd86-d5d7f0f65729', 'id' => 10, 'parameter_master_guid' => 'd6c8f944-6f51-4697-98d0-74439030f163', 'parent_id' => null, 'value1' => 'Easy', 'value2' => '#2CCFFD', 'description' => null, 'order_number' => 1, 'status' => 'active'],
            // ['guid' => 'b3e573d6-3784-49d1-bd85-bf74084b0c65', 'id' => 11, 'parameter_master_guid' => 'd6c8f944-6f51-4697-98d0-74439030f163', 'parent_id' => null, 'value1' => 'Medium', 'value2' => '#3C76FA', 'description' => null, 'order_number' => 2, 'status' => 'active'],
            // ['guid' => 'a9c5a5d9-6f9d-4cb4-bf5d-d8ad0f9a7c68', 'id' => 12, 'parameter_master_guid' => 'd6c8f944-6f51-4697-98d0-74439030f163', 'parent_id' => null, 'value1' => 'Hard', 'value2' => '#8B5CF6', 'description' => null, 'order_number' => 3, 'status' => 'active'],
            // ['guid' => '9d8f30c2-1d78-4db8-9d6b-8028b8f1d2e9', 'id' => 13, 'parameter_master_guid' => 'd6c8f944-6f51-4697-98d0-74439030f163', 'parent_id' => null, 'value1' => 'Very Hard', 'value2' => '#EE3C3B', 'description' => null, 'order_number' => 4, 'status' => 'active'],
            // Project Status
            // ['guid' => '4f832c87-94d8-4a68-8e8b-d7f63bfb29c4', 'id' => 14, 'parameter_master_guid' => 'ec6ad057-9697-44bc-9777-fdc07d080c01', 'parent_id' => null, 'value1' => 'New', 'value2' => '#F5A609', 'description' => null, 'order_number' => 1, 'status' => 'active'],
            // ['guid' => 'ef3a1d1d-c1e5-44a7-b6ea-fb732f8a21f7', 'id' => 15, 'parameter_master_guid' => 'ec6ad057-9697-44bc-9777-fdc07d080c01', 'parent_id' => null, 'value1' => 'On Going', 'value2' => '#3C76FA', 'description' => null, 'order_number' => 2, 'status' => 'active'],
            // ['guid' => '4e9f35ae-1c8d-4d2e-92d5-1d87e2a3f2fc', 'id' => 16, 'parameter_master_guid' => 'ec6ad057-9697-44bc-9777-fdc07d080c01', 'parent_id' => null, 'value1' => 'Completed', 'value2' => '#319A6A', 'description' => null, 'order_number' => 3, 'status' => 'active'],
            // ['guid' => 'b13f3b70-2491-4a57-9cf7-95f7b30d6748', 'id' => 17, 'parameter_master_guid' => 'ec6ad057-9697-44bc-9777-fdc07d080c01', 'parent_id' => null, 'value1' => 'Postpone', 'value2' => '#EE3C3B', 'description' => null, 'order_number' => 4, 'status' => 'active'],
            // ['guid' => '58b9d0d6-d6b3-4d62-b6b3-d8d8e33a9a1a', 'id' => 18, 'parameter_master_guid' => 'ec6ad057-9697-44bc-9777-fdc07d080c01', 'parent_id' => null, 'value1' => 'Maintenance', 'value2' => '#2CCFFD', 'description' => null, 'order_number' => 5, 'status' => 'active'],
            // Project Checkpoint
            // ['guid' => '2b7e8d51-fdc4-44dc-9e02-51d8b7a0ea93', 'id' => 19, 'parameter_master_guid' => 'b9340217-3a0b-49d5-922e-546f0abe96b5', 'parent_id' => null, 'value1' => 'Not Started', 'value2' => '#9E9E9E', 'description' => null, 'order_number' => 1, 'status' => 'active'],
            // ['guid' => '4c89c042-d3b7-48ea-bf07-d6c3b5a4c062', 'id' => 20, 'parameter_master_guid' => 'b9340217-3a0b-49d5-922e-546f0abe96b5', 'parent_id' => null, 'value1' => 'In Progress', 'value2' => '#3C76FA', 'description' => null, 'order_number' => 2, 'status' => 'active'],
            // ['guid' => '15a0b6f2-7b68-4c62-b4de-f6db81e5728f', 'id' => 21, 'parameter_master_guid' => 'b9340217-3a0b-49d5-922e-546f0abe96b5', 'parent_id' => null, 'value1' => 'SIT', 'value2' => '#8B5CF6', 'description' => null, 'order_number' => 3, 'status' => 'active'],
            // ['guid' => 'c9b86534-9c2c-4ef8-a4d4-b636d6e9f863', 'id' => 22, 'parameter_master_guid' => 'b9340217-3a0b-49d5-922e-546f0abe96b5', 'parent_id' => null, 'value1' => 'UAT', 'value2' => '#8B5CF6', 'description' => null, 'order_number' => 4, 'status' => 'active'],
            // ['guid' => 'f28c5762-c7cf-40f7-80d5-1d638c01710e', 'id' => 23, 'parameter_master_guid' => 'b9340217-3a0b-49d5-922e-546f0abe96b5', 'parent_id' => null, 'value1' => 'BAST', 'value2' => '#8B5CF6', 'description' => null, 'order_number' => 5, 'status' => 'active'],
            // ['guid' => '7c7f5a6b-b9f2-43c3-b092-2e1b7475c715', 'id' => 24, 'parameter_master_guid' => 'b9340217-3a0b-49d5-922e-546f0abe96b5', 'parent_id' => null, 'value1' => 'Finished', 'value2' => '#319A6A', 'description' => null, 'order_number' => 6, 'status' => 'active'],
            // ['guid' => '3eaac68a-68e4-4c39-9a7b-530bf2f5b5a2', 'id' => 25, 'parameter_master_guid' => 'b9340217-3a0b-49d5-922e-546f0abe96b5', 'parent_id' => null, 'value1' => 'Canceled', 'value2' => '#424242', 'description' => null, 'order_number' => 7, 'status' => 'active'],
            // ['guid' => 'a0d28c9b-9d56-4d71-85c5-50e12a0f4828', 'id' => 26, 'parameter_master_guid' => 'b9340217-3a0b-49d5-922e-546f0abe96b5', 'parent_id' => null, 'value1' => 'On Hold', 'value2' => '#EE3C3B', 'description' => null, 'order_number' => 8, 'status' => 'active'],
            // Project TOP
            // ['guid' => '0e6f0754-cd67-4dc9-868d-6b1a92f432d4', 'id' => 27, 'parameter_master_guid' => '46967c8b-053c-4c82-89e7-f235781739d8', 'parent_id' => null, 'value1' => 'Full Payment', 'value2' => null, 'description' => null, 'order_number' => 1, 'status' => 'active'],
            // ['guid' => '57e4b3b4-918d-4f84-9c95-d8e8b0139ed6', 'id' => 28, 'parameter_master_guid' => '46967c8b-053c-4c82-89e7-f235781739d8', 'parent_id' => null, 'value1' => 'Monthly', 'value2' => null, 'description' => null, 'order_number' => 2, 'status' => 'active'],
            // ['guid' => 'de5f0b88-d77f-4b8f-9f54-0e2a5a438f64', 'id' => 29, 'parameter_master_guid' => '46967c8b-053c-4c82-89e7-f235781739d8', 'parent_id' => null, 'value1' => 'Annual', 'value2' => null, 'description' => null, 'order_number' => 3, 'status' => 'active'],
            // ['guid' => 'ba2ed273-0a3e-4c48-91b7-e35d7c7b0d34', 'id' => 30, 'parameter_master_guid' => '46967c8b-053c-4c82-89e7-f235781739d8', 'parent_id' => null, 'value1' => 'Term', 'value2' => null, 'description' => null, 'order_number' => 4, 'status' => 'active'],
            // ['guid' => 'fa98be2b-fd22-4b4a-a425-f71b4a8cf700', 'id' => 31, 'parameter_master_guid' => '46967c8b-053c-4c82-89e7-f235781739d8', 'parent_id' => null, 'value1' => 'Free', 'value2' => null, 'description' => null, 'order_number' => 5, 'status' => 'active'],
            // Project Job Employee
            // ['guid' => 'e6a635d6-c4dc-4a63-bc8a-4b5ad2deacb5', 'id' => 32, 'parameter_master_guid' => '0b61976c-6ee4-41ea-b89b-951c8e0d1c3e', 'parent_id' => null, 'value1' => 'Commercial', 'value2' => null, 'description' => null, 'order_number' => 1, 'status' => 'active'],
            // ['guid' => '6b9e5f9e-07fd-4eb9-b3d4-40e691fe7892', 'id' => 33, 'parameter_master_guid' => '0b61976c-6ee4-41ea-b89b-951c8e0d1c3e', 'parent_id' => null, 'value1' => 'Product Owner', 'value2' => null, 'description' => null, 'order_number' => 2, 'status' => 'active'],
            // ['guid' => 'cb00e3b4-2b5f-44d3-85ae-5079f30c6c6f', 'id' => 34, 'parameter_master_guid' => '0b61976c-6ee4-41ea-b89b-951c8e0d1c3e', 'parent_id' => null, 'value1' => 'Project Manager', 'value2' => null, 'description' => null, 'order_number' => 3, 'status' => 'active'],
            // ['guid' => 'c7d55b08-55dc-4b12-bde6-2b70e3f97de1', 'id' => 35, 'parameter_master_guid' => '0b61976c-6ee4-41ea-b89b-951c8e0d1c3e', 'parent_id' => null, 'value1' => 'Business Analyst', 'value2' => null, 'description' => null, 'order_number' => 4, 'status' => 'active'],
            // ['guid' => 'b9f60f93-0db7-496b-bc64-7d7e9d809c27', 'id' => 36, 'parameter_master_guid' => '0b61976c-6ee4-41ea-b89b-951c8e0d1c3e', 'parent_id' => null, 'value1' => 'System Analyst', 'value2' => null, 'description' => null, 'order_number' => 5, 'status' => 'active'],
            // ['guid' => '9ae5677a-703d-48f1-8b7a-5c3c78713f48', 'id' => 37, 'parameter_master_guid' => '0b61976c-6ee4-41ea-b89b-951c8e0d1c3e', 'parent_id' => null, 'value1' => 'Technical Writer', 'value2' => null, 'description' => null, 'order_number' => 6, 'status' => 'active'],
            // ['guid' => '3c59e038-cf61-4c4b-918b-0a84a31cbe8e', 'id' => 38, 'parameter_master_guid' => '0b61976c-6ee4-41ea-b89b-951c8e0d1c3e', 'parent_id' => null, 'value1' => 'UI/UX', 'value2' => null, 'description' => null, 'order_number' => 7, 'status' => 'active'],
            // ['guid' => '19c6c593-8052-4f68-b7da-d7a528e53673', 'id' => 39, 'parameter_master_guid' => '0b61976c-6ee4-41ea-b89b-951c8e0d1c3e', 'parent_id' => null, 'value1' => 'Backend', 'value2' => null, 'description' => null, 'order_number' => 8, 'status' => 'active'],
            // ['guid' => 'c7e99d73-33b1-4c73-b279-c56d6a0ea6c5', 'id' => 40, 'parameter_master_guid' => '0b61976c-6ee4-41ea-b89b-951c8e0d1c3e', 'parent_id' => null, 'value1' => 'Mobile App', 'value2' => null, 'description' => null, 'order_number' => 9, 'status' => 'active'],
            // ['guid' => '6ab6c8b2-d488-46c4-915f-161c5e89a420', 'id' => 41, 'parameter_master_guid' => '0b61976c-6ee4-41ea-b89b-951c8e0d1c3e', 'parent_id' => null, 'value1' => 'Frontend Dashboard', 'value2' => null, 'description' => null, 'order_number' => 10, 'status' => 'active'],
            // ['guid' => 'c549a7e1-4b37-43d8-9c11-d07a1a7e7554', 'id' => 42, 'parameter_master_guid' => '0b61976c-6ee4-41ea-b89b-951c8e0d1c3e', 'parent_id' => null, 'value1' => 'Frontend Website', 'value2' => null, 'description' => null, 'order_number' => 11, 'status' => 'active'],
            // ['guid' => '4f83d3e3-dc64-4703-87b4-15ea36b8e847', 'id' => 43, 'parameter_master_guid' => '0b61976c-6ee4-41ea-b89b-951c8e0d1c3e', 'parent_id' => null, 'value1' => 'DevOps', 'value2' => null, 'description' => null, 'order_number' => 12, 'status' => 'active'],
            // ['guid' => 'e4a7c2d7-0662-4b12-bb70-b7d15ac50d3e', 'id' => 44, 'parameter_master_guid' => '0b61976c-6ee4-41ea-b89b-951c8e0d1c3e', 'parent_id' => null, 'value1' => 'Quality Assurance', 'value2' => null, 'description' => null, 'order_number' => 13, 'status' => 'active'],
            // ['guid' => 'b8b1f917-e1a8-43d4-8a8b-d5b80f87a26f', 'id' => 45, 'parameter_master_guid' => '0b61976c-6ee4-41ea-b89b-951c8e0d1c3e', 'parent_id' => null, 'value1' => 'Installation Networking', 'value2' => null, 'description' => null, 'order_number' => 14, 'status' => 'active'],
            // Server Type
            // ['guid' => 'f8d2e4d5-d8f5-4519-9e9a-8f5b1b8c71c6', 'id' => 46, 'parameter_master_guid' => '5930fa48-0991-4fff-badc-555eb411b0eb', 'parent_id' => null, 'value1' => 'Development', 'value2' => '#2CCFFD', 'description' => null, 'order_number' => 1, 'status' => 'active'],
            // ['guid' => '3de7028d-8c96-4e1e-9f89-87cfc5f8399e', 'id' => 47, 'parameter_master_guid' => '5930fa48-0991-4fff-badc-555eb411b0eb', 'parent_id' => null, 'value1' => 'Staging', 'value2' => '#3C76FA', 'description' => null, 'order_number' => 2, 'status' => 'active'],
            // ['guid' => '3e4a4a34-29dc-4a1f-bf52-4b5d41575c46', 'id' => 48, 'parameter_master_guid' => '5930fa48-0991-4fff-badc-555eb411b0eb', 'parent_id' => null, 'value1' => 'Production', 'value2' => '#319A6A', 'description' => null, 'order_number' => 3, 'status' => 'active'],
            // Reimburse Approval
            // ['guid' => '15b9ca44-2686-495f-a866-6c2bc884b569', 'id' => 49, 'parameter_master_guid' => '41cfd51c-6691-40ba-9fcd-81bfcb1f7b7b', 'parent_id' => null, 'value1' => 'Waiting', 'value2' => null, 'description' => null, 'order_number' => 1, 'status' => 'active'],
            // ['guid' => '701b35c0-2be3-41dd-afef-7fc85b47fb69', 'id' => 50, 'parameter_master_guid' => '41cfd51c-6691-40ba-9fcd-81bfcb1f7b7b', 'parent_id' => null, 'value1' => 'Paid', 'value2' => null, 'description' => null, 'order_number' => 2, 'status' => 'active'],
            // Reimburse Status
            // ['guid' => '0dce38a1-9d72-432b-aa6e-03df1ad31130', 'id' => 51, 'parameter_master_guid' => 'a769e9df-fb15-4314-b052-245522a72d12', 'parent_id' => null, 'value1' => 'Request', 'value2' => null, 'description' => null, 'order_number' => 1, 'status' => 'active'],
            // ['guid' => 'f6f715da-3dcc-4e8d-a4fe-38cfb1587a90', 'id' => 52, 'parameter_master_guid' => 'a769e9df-fb15-4314-b052-245522a72d12', 'parent_id' => null, 'value1' => 'Accepted', 'value2' => null, 'description' => null, 'order_number' => 2, 'status' => 'active'],
            // ['guid' => '567a4f80-b082-4b14-83ca-778bc6780f67', 'id' => 53, 'parameter_master_guid' => 'a769e9df-fb15-4314-b052-245522a72d12', 'parent_id' => null, 'value1' => 'Rejected', 'value2' => null, 'description' => null, 'order_number' => 3, 'status' => 'active'],
            // Report Project Status Progress
            // ['guid' => 'f6f71zaa-3dcc-4e8d-a4fe-38cfb1587a90', 'id' => 54, 'parameter_master_guid' => 'a769eaxz-fb15-4314-b052-245522a72d12', 'parent_id' => null, 'value1' => 'Started', 'value2' => null, 'description' => null, 'order_number' => 1, 'status' => 'active'],
            // ['guid' => '567aaq10-b082-4b14-83ca-778bc6780f67', 'id' => 55, 'parameter_master_guid' => 'a769eaxz-fb15-4314-b052-245522a72d12', 'parent_id' => null, 'value1' => 'On Going', 'value2' => null, 'description' => null, 'order_number' => 2, 'status' => 'active'],
            // Report Project Status Intensity
            // ['guid' => 'f6f7111q-3dcc-4e8d-a4fe-38cfb1587a90', 'id' => 56, 'parameter_master_guid' => 'a76a5cxz-fb15-4314-b052-245522a72d12', 'parent_id' => null, 'value1' => 'High', 'value2' => null, 'description' => null, 'order_number' => 1, 'status' => 'active'],
            // ['guid' => '567a4ffx-b082-4b14-83ca-778bc6780f67', 'id' => 57, 'parameter_master_guid' => 'a76a5cxz-fb15-4314-b052-245522a72d12', 'parent_id' => null, 'value1' => 'Low', 'value2' => null, 'description' => null, 'order_number' => 2, 'status' => 'active'],

            //Employee Status
            ['id' => 57, 'parent_id' => null, 'value1' => 'Employee Status', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 1],
            ['id' => 58, 'parent_id' => 57, 'value1' => '-', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 1],
            ['id' => 59, 'parent_id' => 57, 'value1' => 'Full Time', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 2],
            ['id' => 60, 'parent_id' => 57, 'value1' => 'Part Time', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 3],
            ['id' => 61, 'parent_id' => 57, 'value1' => 'Freelance', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 4],
            ['id' => 62, 'parent_id' => 57, 'value1' => 'Internship', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 5],
            ['id' => 63, 'parent_id' => 57, 'value1' => 'Contract', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 6],

            //Employee Type
            ['id' => 64, 'parent_id' => null, 'value1' => 'Employee Type', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 2],
            ['id' => 65, 'parent_id' => 64, 'value1' => '-', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 1],
            ['id' => 66, 'parent_id' => 64, 'value1' => 'Top Management', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 2],
            ['id' => 67, 'parent_id' => 64, 'value1' => 'Middle Management', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 3],
            ['id' => 68, 'parent_id' => 64, 'value1' => 'First Line Management', 'value2' => null, 'value3' => null, 'description' => null, 'order_number' => 4],
        ];

        foreach ($parameterDetails as $parameterDetail) {
            ParameterDetail::create($parameterDetail);
        }
    }
}
