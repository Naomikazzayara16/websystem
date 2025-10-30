<?php

namespace Database\Seeders;

use App\Models\User;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $Admin = User::create([
            'role_guid' => 'bd7f61fa-3e93-4373-a988-4b0e84864944',
            'office_guid' => '9c9e0522-6e07-4ea3-b832-40b66edc5986',
            'department_guid' => '8c7e7652-8910-4cde-bfe4-3ab97fca8511',
            'position_guid' => '36a9ce57-ae96-428e-a4b9-44c300ca7834',
            'name' => 'WIT.ID Admin',
            'email' => 'admindemo@wit.id',
            'password' => Hash::make('admindemo123*#'),
            'status_user_id' => 49,
            'status_type_id' => 52,
            'gender' => 'Laki-Laki'
        ]);

        $SuperAdmin = User::create([
            'role_guid' => '191f864a-32d3-4441-a4d7-43b7f590b538',
            'office_guid' => '9c9e0522-6e07-4ea3-b832-40b66edc5986',
            'department_guid' => '8c7e7652-8910-4cde-bfe4-3ab97fca8511',
            'position_guid' => '36a9ce57-ae96-428e-a4b9-44c300ca7834',
            'name' => 'WIT.ID Super Admin',
            'email' => 'superadmindemo@wit.id',
            'password' => Hash::make('m'),
            'status_user_id' => 49,
            'status_type_id' => 52,
            'gender' => 'Laki-Laki'
        ]);

        $User = User::create([
            'role_guid' => '2c2ce088-92f3-4ffa-b81d-9a1dd17a9076',
            'office_guid' => '9c9e0522-6e07-4ea3-b832-40b66edc5986',
            'department_guid' => '8c7e7652-8910-4cde-bfe4-3ab97fca8511',
            'position_guid' => '36a9ce57-ae96-428e-a4b9-44c300ca7834',
            'name' => 'WIT.ID User',
            'email' => 'userdemo@wit.id',
            'password' => Hash::make('admindemo123*#'),
            'status_user_id' => 49,
            'status_type_id' => 52,
            'gender' => 'Laki-Laki'
        ]);
        $SuperAdmin->assignRole('Super Admin');
        $Admin->assignRole('Admin');
        $User->assignRole('User');
    }
}