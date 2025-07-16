<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RegionSeeder::class);
        $this->call(OfficeSeeder::class);
        $this->call(RoleSeeder::class);
        $this->call(PermissionSeeder::class);
        
        $this->call(ParameterMasterSeeder::class);
        $this->call(TaskSeeder::class);
        $this->call(ParameterDetailSeeder::class);
        $this->call(DepartmentSeeder::class);
        $this->call(DivisionSeeder::class);
        $this->call(PositionSeeder::class);
        $this->call(UserSeeder::class);

        // $this->call(CompanySeeder::class); 
        // $this->call(ClientSeeder::class); 
        // $this->call(NetworkSeeder::class); 
        // $this->call(LeadSeeder::class);    
        // $this->call(ProjectSeeder::class);
        $this->call(ProjectRelationMemberSeeder::class);
      
    }
}
