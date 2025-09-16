<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Task;
use App\Models\ParameterDetail;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class DashboardController extends Controller
{
    public function index(){
        $currentUser = Auth::user();
        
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
                $query->whereIn('value1', ['Maintenance', 'Complate', 'Hold']);
            })->count();
            
        $totalProjects = Project::where('pic_guid', $currentUser->guid)->count();

        // Total Tasks KPI
        $activeTasks = Task::where('assignee_guid', $currentUser->guid)
            ->whereDoesntHave('task_status', function($query) {
                $query->where('value1', 'Done');
            })->count();
            
        $totalTasks = Task::where('assignee_guid', $currentUser->guid)->count();

        // Task Distribution Stack Bar Chart Data
        $task_statusMaster = config('constant.task_status_master'); 
        $task_statuses = ParameterDetail::where('parameter_master_id', $task_statusMaster)
            ->orderBy('order_number')
            ->get();

        $taskUserData = Task::where('assignee_guid', $currentUser->guid)
            ->with(['board.project', 'task_status'])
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

        foreach ($task_statuses as $status) {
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

            if (!empty($status->value3) && $status->value3 !== null) {
                $statusColors[] = $status->value3;
            } else {
                $statusColors = []; 
            }
        }

        $statusColors = $task_statuses->pluck('value3');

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
        $userTasks = Task::where('assignee_guid', $currentUser->guid)->with(['assignee', 'board.project', 'task_status','task_type','task_level','task_category','task_priority'])
                    ->whereHas('task_status', function($query) {
                        $query->where('value1', 'In Progress');
                    })
                    ->orderBy('due_date', 'asc')
                    ->take(10)
                    ->get();

        //Project Data for Dropdown
        $projects = $userTasks->pluck('board.project')->unique('guid')->values();

        return view('dashboard.index', compact(
            'totalLeads', 
            'totalDeals',
            'activeProjects',
            'totalProjects',
            'activeTasks', 
            'totalTasks',
            'taskDistributionData',
            'userTasks',
            'projects'
        ));
    }
}