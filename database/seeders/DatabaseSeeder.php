<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\LeaveRequest;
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
        //MASTER DATA HR
        $this->call(RegionSeeder::class);
        $this->call(OfficeSeeder::class);
        $this->call(DepartmentSeeder::class);
        $this->call(DivisionSeeder::class);
        $this->call(PositionSeeder::class);

        //IAM
        $this->call(RoleSeeder::class);
        $this->call(PermissionSeeder::class);

        //EMPLOYEE
        
        //PARAMETER
        $this->call(ParameterMasterSeeder::class);
        $this->call(ParameterDetailSeeder::class);
        $this->call(TaskSeeder::class);
        $this->call(ProjectActivitySeeder::class);
        $this->call(LeadsParameterSeeder::class);
        
        $this->call(UserSeeder::class);
        $this->call(AttendanceSeeder::class);
        $this->call(LeaveRequestSeeder::class);
    }
}
