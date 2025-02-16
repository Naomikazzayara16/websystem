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
        $Admin = User::create([
            'role_guid' => 'bd7f61fa-3e93-4373-a988-4b0e84864944',
            'name' => 'WIT.ID Admin',
            'email' => 'admindemo@wit.id',
            'password' => Hash::make('admindemo123*#'),
            'status_user_id' => 58,
            'status_type_id' => 63
        ]);
        
        $Admin->assignRole('Admin');
    }
}
