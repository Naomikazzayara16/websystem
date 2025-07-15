<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use App\Models\ProjectRelationMember;
use App\Models\ParameterDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectRelationMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('project_relation_members')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $projects = Project::all();
        if ($projects->isEmpty()) {
            $this->command->info('No projects found. Please run ProjectSeeder first.');
            return;
        }

        $users = User::all();
        if ($users->isEmpty()) {
            $this->command->info('No users found. Please run UserSeeder first.');
            return;
        }
        
        $projectJobs = ParameterDetail::where('parameter_master_id', 7)->get();
        
        if ($projectJobs->isEmpty()) {
            $this->command->info('No project jobs found. Please run ParameterDetailSeeder first.');
            return;
        }
        
        try {
            $userPool = $users->all(); 
            shuffle($userPool); 
            $userPool = collect($userPool); 
            $userIndex = 0;
            $totalUsers = count($userPool);
            
            foreach ($projects as $project) {
                $memberCount = min(rand(2, 4), $totalUsers);
                $selectedUsers = collect();
       
                for ($i = 0; $i < $memberCount; $i++) {
                    $selectedUser = $userPool[($userIndex + $i) % $totalUsers];
                    $selectedUsers->push($selectedUser);
                }
                
                $userIndex = ($userIndex + $memberCount) % $totalUsers;

                foreach ($selectedUsers as $index => $user) {
                    $projectJob = $projectJobs->random();
                    
                    ProjectRelationMember::create([
                        'project_guid' => $project->guid,
                        'project_job_id' => $projectJob->id,
                        'pic_guid' => $user->guid,
                        'is_main_member' => $index === 0 ? 1 : 0,
                        'created_by' => 'seeder',
                        'updated_by' => 'seeder'
                    ]);
                }
            }

        } catch (\Exception $e) {
            $this->command->error('Error seeding project relation members: ' . $e->getMessage());
        }
    }
}
