<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Session\Session;
use function Laravel\Prompts\select;

class DashboardProjectController extends Controller
{
    public function index(){

        // Total Projects and Total Tasks
        $totalProjects = Project::count();
        $totalTasks = Task::count();

        // Active Projects (status !=  Complete, status != Hold, status != Maintenance)
        $activeProjects = Project::whereHas('project_status', function($query) {
            $query->where('value1', '!=', 'Complete')
                  ->where('value1', '!=', 'Hold')
                  ->where('value1', '!=', 'Maintenance');
        })->count();

        // Finished Projects (Complete status)
        $finishedProjects = Project::whereHas('project_status', function($query) {
            $query->where('value1', 'Complete');
        })->count();

        // Active Tasks 
        $activeTasks = Task::whereHas('taskStatus', function($query) {
            $query->where('value1', '!=', 'Done');
        })->count();

        // Finished Tasks 
        $finishedTasks = Task::whereHas('taskStatus', function($query) {
            $query->where('value1', 'Done');
        })->count();

        // Project Type 
        $projectTypes = Project::select('type_project_id', DB::raw('COUNT(*) as total'))
            ->whereNotNull('type_project_id')
            ->groupBy('type_project_id')
            ->orderBy('total', 'desc')
            ->get();

        $projectTypeData = [];
        $projectTypeColors = [];
        
        foreach ($projectTypes as $type) {
            $typeDetail = DB::table('parameter_details')
                ->where('id', $type->type_project_id)
                ->first();
            if ($typeDetail) {
                $projectTypeData[] = [
                    'x' => $typeDetail->value1,
                    'y' => intval($type->total)
                ];
                $projectTypeColors[] = $typeDetail->value2;
            }
        }

        if (count(array_filter($projectTypeColors, fn($color) => !is_null($color) && !empty($color))) === 0) {
            $projectTypeColors = [];
        }

        $projectTypeDataJson = json_encode($projectTypeData);
        $projectTypeColorsJson = json_encode($projectTypeColors);

        // Project Category 
        $projectCategories = Project::select('category_project_id', DB::raw('COUNT(*) as total'))
            ->whereNotNull('category_project_id')
            ->groupBy('category_project_id')
            ->orderBy('total', 'desc')
            ->get();

        $projectCategoryData = [];
        $projectCategoryColors = [];
        
        
        foreach ($projectCategories as $category) {
            $categoryDetail = DB::table('parameter_details')
                ->where('id', $category->category_project_id)
                ->first();
            if ($categoryDetail) {
                $projectCategoryData[] = [
                    'x' => $categoryDetail->value1,
                    'y' => intval($category->total)
                ];
                $projectCategoryColors[] = $categoryDetail->value2;
            }
        }

        
        if (count(array_filter($projectCategoryColors, fn($color) => !is_null($color) && !empty($color))) === 0) {
            $projectCategoryColors = [];
        }

        $projectCategoryDataJson = json_encode($projectCategoryData);
        $projectCategoryColorsJson = json_encode($projectCategoryColors);

        // Project Status 
        $projectStatusMaster = config('constant.project_status_master');
        $allProjectStatuses = DB::table('parameter_details')
            ->where('parameter_master_id', $projectStatusMaster)
            ->orderBy('id')
            ->get();

        $projectStatusCounts = Project::select('status_project_id', DB::raw('COUNT(*) as total'))
            ->whereNotNull('status_project_id')
            ->groupBy('status_project_id')
            ->pluck('total', 'status_project_id');
            
        $projectStatusLabels = [];
        $projectStatusSeries = [];
        $projectStatusColors = [];
        
        foreach ($allProjectStatuses as $status) {
            $projectStatusLabels[] = $status->value1;
            $projectStatusSeries[] = intval($projectStatusCounts[$status->id] ?? 0); 
            $projectStatusColors[] = $status->value2;
        }
        
        if (count(array_filter($projectStatusColors, fn($color) => !is_null($color) && !empty($color))) === 0) {
            $projectStatusColors = [];
        }
        
        $projectStatusLabelsJson = json_encode($projectStatusLabels);
        $projectStatusSeriesJson = json_encode($projectStatusSeries);
        $projectStatusColorsJson = json_encode($projectStatusColors);

        // Task Status 
        $taskStatusMaster = config('constant.task_status_master'); 
        $allTaskStatuses = DB::table('parameter_details')
            ->where('parameter_master_id', $taskStatusMaster)
            ->orderBy('id')
            ->get();

        $taskStatusCounts = Task::select('status_id', DB::raw('COUNT(*) as total'))
            ->whereNotNull('status_id')
            ->groupBy('status_id')
            ->pluck('total', 'status_id');
            
        $taskStatusLabels = [];
        $taskStatusSeries = [];
        $taskStatusColors = [];
        
        foreach ($allTaskStatuses as $status) {
            $taskStatusLabels[] = $status->value1;
            $taskStatusSeries[] = intval($taskStatusCounts[$status->id] ?? 0); 
            $taskStatusColors[] = $status->value2;
        }
        
        if (count(array_filter($taskStatusColors, fn($color) => !is_null($color) && !empty($color))) === 0) {
            $taskStatusColors = [];
        }
        
        $taskStatusLabelsJson = json_encode($taskStatusLabels);
        $taskStatusSeriesJson = json_encode($taskStatusSeries);
        $taskStatusColorsJson = json_encode($taskStatusColors);

        // Tasks by Assignee 
        $allUsers = DB::table('users')
            ->select('guid', 'name')
            ->get();
            
        $userData = [];
        
        foreach ($allUsers as $user) {
            $taskCount = Task::where('assignee_guid', $user->guid)
                ->whereHas('taskStatus', function($query) {
                    $query->where('value1', '!=', 'Done');
                })
                ->count();
            
            $userData[] = [
                'name' => $user->name,
                'task_count' => $taskCount,
                'guid' => $user->guid
            ];
        }

        usort($userData, function($a, $b) {
            return $b['task_count'] - $a['task_count'];
        });
        
        $taskAssigneeLabels = [];
        $taskAssigneeSeries = [];
        $taskAssigneeColors = [];
        
        $defaultColors = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4', '#84cc16', '#f97316', '#ec4899', '#6366f1'];
        
        foreach ($userData as $index => $user) {
            $taskAssigneeLabels[] = $user['name'];
            $taskAssigneeSeries[] = $user['task_count'];
            $taskAssigneeColors[] = $defaultColors[$index % count($defaultColors)];
        }
        
        $taskAssigneeLabelsJson = json_encode($taskAssigneeLabels);
        $taskAssigneeSeriesJson = json_encode($taskAssigneeSeries);
        $taskAssigneeColorsJson = json_encode($taskAssigneeColors);


        return view('dashboard.dashboard-project.index', compact(
            'totalProjects',
            'totalTasks',
            'activeProjects', 
            'finishedProjects',
            'activeTasks',
            'finishedTasks',
            'projectTypeDataJson',
            'projectTypeColorsJson',
            'projectCategoryDataJson',
            'projectCategoryColorsJson',
            'projectStatusLabelsJson',
            'projectStatusSeriesJson',
            'projectStatusColorsJson',
            'taskStatusLabelsJson',
            'taskStatusSeriesJson',
            'taskStatusColorsJson',
            'taskAssigneeLabelsJson',
            'taskAssigneeSeriesJson',
            'taskAssigneeColorsJson'
        ));
    }
}