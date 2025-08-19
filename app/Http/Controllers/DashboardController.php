<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Permission;
use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use App\Models\ParameterDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Session\Session;

use function Laravel\Prompts\select;

class DashboardController extends Controller
{
    public function index(){
        $currentUser = Auth::user()->load('roles'); 
        $currentUserName = $currentUser->name ?? 'Guest';
        $currentUserRole = $currentUser->roles->first()->name ?? 'N/A';
        
        // Total Leads KPI
        $allUserLeads = Lead::where('pic_guid', $currentUser->guid)->get();
        
        $dealLeads = Lead::where('pic_guid', $currentUser->guid)
            ->whereHas('status', function($query) {
                $query->where('value1', 'Deal');
            })->get();
        
        $totalDeals = $dealLeads->count();
        $totalLeads = $allUserLeads->count();

        // Total Projects KPI
        $activeProjects = Project::where('pic_guid', $currentUser->guid)
            ->whereDoesntHave('project_status', function($query) {
                $query->whereIn('value1', ['Completed', 'Maintenance', 'Hold']);
            })->count();
            
        $totalProjects = Project::where('pic_guid', $currentUser->guid)->count();

        // Total Tasks KPI
        $activeTasks = Task::where('assignee_guid', $currentUser->guid)
            ->whereDoesntHave('taskStatus', function($query) {
                $query->where('value1', 'Done');
            })->count();
            
        $totalTasks = Task::where('assignee_guid', $currentUser->guid)->count();

        // Task Distribution Stack Bar Chart Data
        $taskStatusMaster = config('constant.task_status_master'); // Should be 24
        $taskStatuses = ParameterDetail::where('parameter_master_id', $taskStatusMaster)
            ->orderBy('id')
            ->get();

        $taskUserData = Task::where('assignee_guid', $currentUser->guid)
            ->with(['board.project', 'taskStatus'])
            ->get();

        $projects = $taskUserData->groupBy('board.project.guid')
            ->map(function($tasks, $projectGuid) {
                $project = $tasks->first()->board->project;
                return [
                    'guid' => $project->guid,
                    'name' => $project->project_name,
                    'task_count' => $tasks->count()
                ];
            }); 

        $seriesData = [];
        $statusColors = [];

        foreach ($taskStatuses as $status) {
            $seriesItem = [
                'name' => $status->value1,
                'data' => []
            ];
    
            foreach ($projects as $project) {
                $tasksForThisProject = $taskUserData->filter(function($task) use ($project) {
                    return $task->board->project->guid === $project['guid'];
                });
                
                $taskCount = $tasksForThisProject->filter(function($task) use ($status) {
                    return $task->status_id === $status->id;
                })->count();
                
                $seriesItem['data'][] = $taskCount;
            }
            
            $seriesData[] = $seriesItem;

            if (!empty($status->value2) && $status->value2 !== null) {
                $statusColors[] = $status->value2;
            } else {
                $statusColors = []; 
            }
        }

        $projectNames = $projects->pluck('name')->toArray();

        $taskDistributionData = [
            'series' => $seriesData,
            'categories' => $projectNames,
            'colors' => $statusColors,
            'seriesJson' => json_encode($seriesData),
            'categoriesJson' => json_encode($projectNames),
            'colorsJson' => json_encode($statusColors),
            'isEmpty' => empty($projectNames),
            'emptyMessage' => 'No tasks assigned to you'
        ];

        // Task Data for Table
        $userTasks = Task::where('assignee_guid', $currentUser->guid)
            ->with([
                'board.project', 
                'taskStatus',
                'taskType',
                'taskLevel',
                'taskCategory',
                'taskPriority'
            ])
            ->whereHas('taskStatus', function($query) {
                $query->where('value1', 'In Progress');
            })
            ->orderBy('due_date', 'asc')
            ->take(10)
            ->get();

        $tasksTableData = $userTasks->map(function ($task) use ($currentUser) {
            return [
                'id' => $task->id,
                'project_name' => $task->board->project->project_name ?? 'N/A',
                'feature_name' => $task->feature ?? 'N/A',
                'task_name' => $task->task ?? 'N/A',
                'type' => $task->taskType->value1 ?? 'N/A',
                'level' => $task->taskLevel->value1 ?? 'N/A',
                'category' => $task->taskCategory->value1 ?? 'N/A',
                'start_date' => $task->start_date ? $task->start_date->format('d M Y') : 'N/A',
                'due_date' => $task->due_date ? $task->due_date->format('d M Y') : 'N/A',
                'assignee_name' => $currentUser->name,
                'priority' => $task->taskPriority->value1 ?? 'N/A',
                'progress' => ($task->percentage_progress ?? 0) . '%',
                'status' => $task->taskStatus->value1 ?? 'N/A',
                'requester_name' => $task->requester ?? 'N/A',
                'request_date' => $task->created_at ? $task->created_at->format('d M Y') : 'N/A'
            ];
        })->toArray();

        return view('dashboard.index', compact(
            'totalLeads', 
            'totalDeals',
            'activeProjects',
            'totalProjects',
            'activeTasks', 
            'totalTasks',
            'taskDistributionData',
            'tasksTableData',
            'currentUserName',
            'currentUserRole'
        ));
    }
}