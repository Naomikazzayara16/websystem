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
        // Super Admin
        $superAdmin = User::create([
            'role_guid' => '191f864a-32d3-4441-a4d7-43b7f590b538',
            'name' => 'WIT.ID Super Admin',
            'email' => 'superadmin@wit.id',
            'password' => Hash::make('empatTH3010*#'),
            'status_user_id' => 58,
            'status_type_id' => 65
        ]);
        
        $superAdmin->assignRole('Super Admin');
    }
}
