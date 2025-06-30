<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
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
        // $Admin = User::create([
        //     'role_guid' => 'bd7f61fa-3e93-4373-a988-4b0e84864944',
        //     'office_guid' => '9c9e0522-6e07-4ea3-b832-40b66edc5986',
        //     'department_guid' => '8c7e7652-8910-4cde-bfe4-3ab97fca8511',
        //     'position_guid' => '36a9ce57-ae96-428e-a4b9-44c300ca7834',
        //     'name' => 'WIT.ID Admin',
        //     'email' => 'admindemo@wit.id',
        //     'password' => Hash::make('admindemo123*#'),
        //     'status_user_id' => 49,
        //     'status_type_id' => 52,
        //     'gender' => 'Laki-Laki'
        // ]);
        
        // $Admin->assignRole('Admin');

        $Admin = User::create(attributes: [
            'role_guid' => 'bd7f61fa-3e93-4373-a988-4b0e84864944',
            'office_guid' => '9c9e0522-6e07-4ea3-b832-40b66edc5986',
            'department_guid' => '8c7e7652-8910-4cde-bfe4-3ab97fca8511',
            'position_guid' => '36a9ce57-ae96-428e-a4b9-44c300ca7834',
            'name' => 'WIT.ID Admin',
            'email' => 'dummy@wit.id',
            'password' => Hash::make('12345678'),
            'status_user_id' => 49,
            'status_type_id' => 52,
            'gender' => 'Laki-Laki'
        ]);
        
        $Admin->assignRole('Admin');
    }
}
