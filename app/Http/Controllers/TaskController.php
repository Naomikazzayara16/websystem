<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Board;
use App\Models\ProjectRelationMember;
use App\Models\ParameterDetail;
use App\Http\Requests\Task\IndexTaskRequest;
use App\Http\Requests\Task\InsertTaskRequest;
use App\Http\Requests\Task\EditTaskRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Http\Requests\Task\EditTaskV2Request;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class TaskController extends Controller
{
    public function index($board_guid, IndexTaskRequest $request)
    {
        #region DROPDOWN DATA
        $taskType = ParameterDetail::where('parameter_master_id', config('constant.task_type_master'))
            ->orderBy('order_number', 'asc')
            ->get();
        
        $taskLevel = ParameterDetail::where('parameter_master_id', config('constant.task_level_master'))
            ->orderBy('order_number', 'asc')
            ->get();
        
        $taskCategory = ParameterDetail::where('parameter_master_id', config('constant.task_category_master'))
            ->orderBy('order_number', 'asc')
            ->get();
        
        $taskPriority = ParameterDetail::where('parameter_master_id', config('constant.task_priority_master'))
            ->orderBy('order_number', 'asc')
            ->get();
        
        $taskStatus = ParameterDetail::where('parameter_master_id', config('constant.task_status_master'))
            ->orderBy('order_number', 'asc')
            ->get();

        $board = Board::findOrFail($board_guid);
        $projectGuid = $board->project_guid;
        
        $projectRelationMembers = ProjectRelationMember::where('project_guid', $projectGuid)
            ->with(['project_member', 'project_job'])
            ->whereHas('project_member')
            ->get();
        
        $projectMembers = $projectRelationMembers->pluck('project_member');
        #endregion

        #region GET DATA MASTER TASK
        $taskList = Task::where('board_guid', $board_guid)->whereNull('parent_task_guid')->with(['type', 'status', 'priority', 'category', 'level', 'board', 'assignee'])->orderBy('start_date', 'asc');
        #endregion

        #region FILTER
        if ($request->input('assignee')) {
            $taskList = $taskList->where('assignee_guid', $request->input('assignee'));
        }

        if ($request->input('level')) {
            $taskList = $taskList->where('level_task_id', $request->input('level'));
        }

        if ($request->input('priority')) {
            $taskList = $taskList->where('priority_task_id', $request->input('priority'));
        }

        if ($request->input('status')) {
            $taskList = $taskList->where('status_task_id', $request->input('status'));
        }

        if ($request->input('type')) {
            $taskList = $taskList->where('type_task_id', $request->input('type'));
        }

        if ($request->input('category')) {
            $taskList = $taskList->where('category_task_id', $request->input('category'));
        }

        $listFilter = [
            'type' => $request->input('type'),
            'category' => $request->input('category'),
            'status' => $request->input('status'),
            'level' => $request->input('level'),
            'priority' => $request->input('priority'),
            'assignee' => $request->input('assignee'),
        ];
        #endregion

        $taskList = $taskList->orderBy('start_date', 'asc')->get();

        #region GROUPING
        $dataGroup = $request->input('group_by');
        if(!$dataGroup)
            $dataGroup = isset($_COOKIE['taskGroupBy']) && $_COOKIE['taskGroupBy'] != '' ? $_COOKIE['taskGroupBy'] : 'status'; //Take the group by name that is in the cookie, if there is none set the status as default

        if($dataGroup && $request->input('view') == 'kanban'){
            if($dataGroup == 'type'){

                $taskList = $taskType->map(function ($type) use ($taskList) {
                                    return [
                                        'title_group' => $type->value1,
                                        'guid' => $type->id,
                                        'list_data' => $taskList->where('type_task_id', $type->id)->values()
                                    ];
                                });
            }
            else if($dataGroup == 'status'){
                $taskList = $taskStatus->map(function ($status) use ($taskList) {
                                        return [
                                            'title_group' => $status->value1,
                                            'guid' => $status->id,
                                            'list_data' => $taskList->where('status_task_id', $status->id)->values()
                                        ];
                                    });
            }
            else if($dataGroup == 'level'){
                $taskList = $taskLevel->map(function ($level) use ($taskList) {
                                        return [
                                            'title_group' => $level->value1,
                                            'guid' => $level->id,
                                            'list_data' => $taskList->where('level_task_id', $level->id)->values()
                                        ];
                                    });
            }
            else if($dataGroup == 'category'){
                $taskList = $taskCategory->map(function ($category) use ($taskList) {
                                        return [
                                            'title_group' => $category->value1,
                                            'guid' => $category->id,
                                            'list_data' => $taskList->where('category_task_id', $category->id)->values()
                                        ];
                                    });
            }
            else if($dataGroup == 'start_date'){
                $taskList = $taskList->groupBy('start_date')->map(function ($group, $key) {
                                        return [
                                            'title_group' => Carbon::parse($key)->format('d M Y'),
                                            'guid' => null,
                                            'list_data' => $group->values()
                                        ];
                                    });
            }
            else if($dataGroup == 'due_date'){
                $taskList = $taskList->groupBy('due_date')->map(function ($group, $key) {
                                        return [
                                            'title_group' => Carbon::parse($key)->format('d M Y'),
                                            'guid' => null,
                                            'list_data' => $group->values()
                                        ];
                                    });
            }
            else if($dataGroup == 'feature'){
                $taskList = $taskList->groupBy('feature')->map(function ($group, $key) {
                                        return [
                                            'title_group' => $key,
                                            'guid' => $key,
                                            'list_data' => $group->values()
                                        ];
                                    });
            }
            else if($dataGroup == 'request_date'){
                $taskList = $taskList->groupBy('request_date')->map(function ($group, $key) {
                                        return [
                                            'title_group' => Carbon::parse($key)->format('d M Y'),
                                            'guid' => $key,
                                            'list_data' => $group->values()
                                        ];
                                    });
            }
            else if($dataGroup == 'priority'){
                $taskList = $taskPriority->map(function ($priority) use ($taskList) {
                                        return [
                                            'title_group' => $priority->value1,
                                            'guid' => $priority->id,
                                            'list_data' => $taskList->where('priority_task_id', $priority->id)->values()
                                        ];
                                    });
            }
            else if($dataGroup == 'assignee'){
                $taskList = $projectMembers->map(function ($member) use ($taskList) {
                                        return [
                                            'title_group' => $member->name,
                                            'guid' => $member->guid,
                                            'list_data' => $taskList->where('assignee_guid', $member->guid)->values()
                                        ];
                                    });
            }
            else if($dataGroup == 'request_by'){
                $taskList = $taskList->groupBy('requester')->map(function ($group, $key) {
                                        return [
                                            'title_group' => $key,
                                            'guid' => $key,
                                            'list_data' => $group->values()
                                        ];
                                    });
            }
        }
        #endregion
        
        #region GANTTCHART
        if($request->input('view') == 'ganttchart'){
            //Mapping for list task dan chart task
            $rowTask = [];
            $chartTask = [];

            foreach($taskList as $item){
                $start = strtotime($item->start_date);
                $end = strtotime($item->due_date . ' 23:59:59');

                // count difference days
                $diffDays = ($end - $start) / 86400;

                $rowTask['gstcid-' . $item->guid] = [
                    'id' => 'gstcid-' . $item->guid,
                    'label' => $item->task,
                    'title' => $item->task
                ];

                $chartTask['gstcid-' . $item->guid] = [
                    'id' => 'gstcid-' . $item->guid,
                    'label' => $item->task,
                    'rowId' => 'gstcid-' . $item->guid,
                    'time' => [
                        'start' => strtotime($item->start_date) * 1000,
                        'end' => strtotime($item->due_date . ' +1 day') * 1000,
                    ],
                    'style' => [
                        'background' => $item->status->value1 == 'Done' ? 'rgb(210 244 238 / 1)' : ($item->status->value1 != 'Done' && $diffDays >= 3 ? 'rgb(254 249 195 / 1)' : 'rgb(254 226 226 / 1)'),
                        'borderRadius' => '4px',
                        'color' => $item->status->value1 == 'Done' ? 'rgb(36 151 130 / 1)' : ($item->status->value1 != 'Done' && $diffDays >= 3 ? 'rgb(234 179 8 / 1)' : 'rgb(239 68 68 / 1)'),
                    ],
                ];
            }
        }
        #endregion

        if($request->input('view') == 'kanban')
            return view('dashboard.project.task.kanban', compact('board', 'projectMembers', 'projectRelationMembers', 'taskType', 'taskLevel', 'taskCategory', 'taskPriority', 'taskStatus', 'taskList', 'dataGroup', 'listFilter'));
        else if($request->input('view') == 'list')
            return view('dashboard.project.task.index', compact('board', 'projectMembers', 'projectRelationMembers', 'taskType', 'taskLevel', 'taskCategory', 'taskPriority', 'taskStatus', 'listFilter'));
        else if($request->input('view') == 'gallery')
            return view('dashboard.project.task.gallery', compact('board', 'projectMembers', 'projectRelationMembers', 'taskType', 'taskLevel', 'taskCategory', 'taskPriority', 'taskStatus', 'taskList', 'listFilter'));
        else if($request->input('view') == 'ganttchart')
            return view('dashboard.project.task.gantt', compact('board', 'projectMembers', 'projectRelationMembers', 'taskType', 'taskLevel', 'taskCategory', 'taskPriority', 'taskStatus', 'listFilter', 'rowTask', 'chartTask'));
        else if($request->input('view') == 'calendar')
            return view('dashboard.project.task.calendar', compact('board', 'projectMembers', 'projectRelationMembers', 'taskType', 'taskLevel', 'taskCategory', 'taskPriority', 'taskStatus', 'taskList', 'listFilter'));

    }

    public function getDataTable(SearchRequest $request)
    {
        $boardGuid = $request->input('id');
        $search = $request->input('search');
        $groupBy = $request->input('groupBy');

        if(!$groupBy && isset($_COOKIE['taskGroupBy']))
            $groupBy = $_COOKIE['taskGroupBy'];

        $query = Task::with(['assignee', 'type', 'level', 'category', 'priority', 'status'])
            ->where('board_guid', $boardGuid) 
            ->whereNull('parent_task_guid')
            ->orderBy('created_at', 'desc');

        // FILTERING
        if ($request->filled('type')) {
            $query->where('type_task_id', $request->input('type'));
        }

        if ($request->filled('level')) {
            $query->where('level_task_id', $request->input('level'));
        }

        if ($request->filled('category')) {
            $query->where('category_task_id', $request->input('category'));
        }

        if ($request->filled('assignee')) {
            $query->where('assignee_guid', $request->input('assignee'));
        }

        if ($request->filled('priority')) {
            $query->where('priority_task_id', $request->input('priority'));
        }

        if ($request->filled('status')) {
            $query->where('status_task_id', $request->input('status'));
        }

        if ($request->filled('requester')) {
            $query->where('requester', 'LIKE', '%' . $request->input('requester') . '%');
        }

        // SEARCH
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->whereRaw('LOWER(feature) LIKE ?', ['%' . strtolower($search) . '%'])
                  ->orWhereRaw('LOWER(task) LIKE ?', ['%' . strtolower($search) . '%']);
            });
        }

        // GROUPING
        if ($groupBy) {
            return $this->getGroupedData($query, $groupBy);
        }
        
        $data = new DataTables;

        return $data::of($query)
            ->addIndexColumn()
            ->addColumn('has_subtasks', function ($task) {
                return $task->hasSubtasks();
            })
            ->addColumn('assignee_name', function ($task) {
                return $task->assignee ? $task->assignee->name : 'N/A';
            })
            ->addColumn('requester_name', function ($task) {
                return $task->requester ?: 'N/A';
            })
            ->addColumn('type', function ($task) {
                return $task->type ? $task->type->value1 : 'N/A';
            })
            ->addColumn('level', function ($task) {
                return $task->level ? $task->level->value1 : 'N/A';
            })
            ->addColumn('priority', function ($task) {
                return $task->priority ? $task->priority->value1 : 'N/A';
            })
            ->addColumn('status', function ($task) {
                return $task->status ? $task->status->value1 : 'N/A';
            })
            ->addColumn('category', function ($task) {
                return $task->category ? $task->category->value1 : 'N/A';
            })
            ->addColumn('type_id', function ($task) {
                return $task->type_task_id;
            })
            ->addColumn('level_id', function ($task) {
                return $task->level_task_id;
            })
            ->addColumn('priority_id', function ($task) {
                return $task->priority_task_id;
            })
            ->addColumn('status_id', function ($task) {
                return $task->status_task_id;
            })
            ->addColumn('category_id', function ($task) {
                return $task->category_task_id;
            })
            ->addColumn('actions', function ($task) {
                return ''; 
            })
            ->make(true);
    }

    //FOR DASHBOARD
    public function getDataTableV2(SearchRequest $request){
        $userTasks = Task::where('assignee_guid', $request->input('guid'))->with(['assignee', 'board.project', 'status', 'type', 'level', 'category', 'priority'])
            ->whereHas('status', function ($query) {
                $query->where('value1', 'In Progress');
            })
            ->orderBy('due_date', 'asc')
            ->take(10);

        if($request->input('project')){
            $projectGuids = $request->input('project');

            $userTasks = $userTasks->whereHas('board.project', function ($q) use ($projectGuids) {
                $q->whereIn('guid', $projectGuids);
            });
        }

        $userTasks = $userTasks->get();

        //SORT BY
        $sortColumn = $request->input('column');
        $sortDirection = $request->input('direction');

         if ($sortColumn) {
            if ($sortColumn === 'project_name') {
                $userTasks = $userTasks->sortBy(fn($task) => $task->board->project->project_name);
            } elseif ($sortColumn === 'assignee_name') {
                $userTasks = $userTasks->sortBy(fn($task) => $task->assignee->name);
            } elseif ($sortColumn === 'status') {
                $userTasks = $userTasks->sortBy(fn($task) => $task->status->value1);
            } elseif ($sortColumn === 'priority') {
                $userTasks = $userTasks->sortBy(fn($task) => $task->priority->value1);
            }elseif ($sortColumn === 'type') {
                $userTasks = $userTasks->sortBy(fn($task) => $task->type->value1);
            }elseif ($sortColumn === 'category') {
                $userTasks = $userTasks->sortBy(fn($task) => $task->category->value1);
            }elseif ($sortColumn === 'level') {
                $userTasks = $userTasks->sortBy(fn($task) => $task->level->value1);
            }else {
                $userTasks = $userTasks->sortBy(fn($task) => $task->$sortColumn);
            }

            if ($sortDirection === 'desc') {
                $userTasks = $userTasks->reverse()->values();
            } else {
                $userTasks = $userTasks->values();
            }
        }
        //END

        $data = DataTables::of($userTasks)->addIndexColumn()->make(true);

        return $data;
    }
    //END

    public function viewData($guid)
    {
        $data = Task::where('guid', $guid)->with(['type', 'status', 'priority', 'category', 'level', 'board', 'assignee'])->first();


        return response()->json(['data' => $data]);
    }

    private function getGroupedData($query, $groupBy)
    {
        $tasks = $query->get();
        $grouped = [];

        foreach ($tasks as $task) {
            $groupValue = $this->getGroupValue($task, $groupBy);
            $groupKey = $groupValue ?: 'N/A';

            if (!isset($grouped[$groupKey])) {
                $grouped[$groupKey] = [
                    'group_name' => $groupKey,
                    'tasks' => []
                ];
            }

            $taskData = $this->formatTaskData($task);
            $grouped[$groupKey]['tasks'][] = $taskData;
        }

        return response()->json(['data' => array_values($grouped)]);
    }

    private function getGroupValue($task, $groupBy)
    {
        switch ($groupBy) {
            case 'type':
                return $task->type ? $task->type->value1 : 'N/A';
            case 'level':
                return $task->level ? $task->level->value1 : 'N/A';
            case 'feature':
                return $task->feature ?: 'N/A';
            case 'task':
                return $task->task ?: 'N/A';
            case 'category':
                return $task->category ? $task->category->value1 : 'N/A';
            case 'priority':
                return $task->priority ? $task->priority->value1 : 'N/A';
            case 'status':
                return $task->status ? $task->status->value1 : 'N/A';
            case 'assignee_name':
                return $task->assignee ? $task->assignee->name : 'N/A';
            case 'requester_name':
                return $task->requester ?: 'N/A';
            case 'start_date':
                return $task->start_date ? $this->formatDateForGrouping($task->start_date) : 'N/A';
            case 'due_date':
                return $task->due_date ? $this->formatDateForGrouping($task->due_date) : 'N/A';
            case 'request_date':
                return $task->request_date ? $this->formatDateForGrouping($task->request_date) : 'N/A';
            default:
                return 'N/A';
        }
    }

    private function formatDateForGrouping($date)
    {
        if (!$date) return 'N/A';

        $dateObj = new \DateTime($date);
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        return $dateObj->format('j') . ' ' . $months[$dateObj->format('n') - 1] . ' ' . $dateObj->format('Y');

    }

    private function formatTaskData($task)
    {
        return [
            'guid' => $task->guid,
            'type' => $task->type ? $task->type->value1 : 'N/A',
            'level' => $task->level ? $task->level->value1 : 'N/A',
            'feature' => $task->feature,
            'task' => $task->task,
            'category' => $task->category ? $task->category->value1 : 'N/A',
            'start_date' => $task->start_date,
            'due_date' => $task->due_date,
            'assignee_name' => $task->assignee ? $task->assignee->name : 'N/A',
            'assignee_guid' => $task->assignee_guid,
            'priority' => $task->priority ? $task->priority->value1 : 'N/A',
            'percentage_progress' => $task->percentage_progress,
            'status' => $task->status ? $task->status->value1 : 'N/A',
            'requester_name' => $task->requester ?: 'N/A',
            'requester' => $task->requester,
            'request_date' => $task->request_date,
            'type_id' => $task->type_task_id,
            'level_id' => $task->level_task_id,
            'priority_id' => $task->priority_task_id,
            'status_id' => $task->status_task_id,
            'category_id' => $task->category_task_id,
            'parent_task_guid' => $task->parent_task_guid,
        ];
    }

    public function create(InsertTaskRequest $request)
    {
        $data = Task::create([
            'board_guid' => $request->input('board_guid'),
            'parent_task_guid' => $request->input('parent_task_guid'),
            'type_task_id' => $request->input('type_id'),
            'level_task_id' => $request->input('level_id'),
            'category_task_id' => $request->input('category_id'),
            'priority_task_id' => $request->input('priority_id'),
            'status_task_id' => $request->input('status_id'),
            'feature' => $request->input('feature'),
            'task' => $request->input('task'),
            'start_date' => $request->input('start_date'),
            'due_date' => $request->input('due_date'),
            'assignee_guid' => $request->input('assignee_guid'),
            'percentage_progress' => $request->input('percentage_progress') ?? 0,
            'requester' => $request->input('requester'),
            'request_date' => $request->input('request_date'),
        ]);

        if($request->input('view') == 'kanban')
            return redirect()->route('task-view-data', ['board_guid' => $data->board_guid, 'view' => 'kanban'])->with('success', 'Created data successfully');
        else if($request->input('view') == 'list')
            return redirect()->route('task-view-data', ['board_guid' => $data->board_guid, 'view' => 'list'])->with('success', 'Created data successfully');
        else if($request->input('view') == 'gallery')
            return redirect()->route('task-view-data', ['board_guid' => $data->board_guid, 'view' => 'gallery'])->with('success', 'Created data successfully');
        else if($request->input('view') == 'calendar')
            return redirect()->route('task-view-data', ['board_guid' => $data->board_guid, 'view' => 'calendar'])->with('success', 'Created data successfully');
        else if($request->input('view') == 'ganttchart')
            return redirect()->route('task-view-data', ['board_guid' => $data->board_guid, 'view' => 'ganttchart'])->with('success', 'Created data successfully');
    }

    public function update(EditTaskRequest $request)
    {
        $task = Task::findOrFail($request->input('guid'));
        
        $task->type_task_id = $request->input('type_id_edit');
        $task->level_task_id = $request->input('level_id_edit');
        $task->feature = $request->input('feature_edit');
        $task->task = $request->input('task_edit');
        $task->category_task_id = $request->input('category_id_edit');
        $task->start_date = $request->input('start_date_edit');
        $task->due_date = $request->input('due_date_edit');
        $task->assignee_guid = $request->input('assignee_guid_edit');
        $task->priority_task_id = $request->input('priority_id_edit');
        $task->percentage_progress = $request->input('percentage_progress_edit');
        $task->status_task_id = $request->input('status_id_edit');
        $task->requester = $request->input('requester_edit');
        $task->request_date = $request->input('request_date_edit');
        $task->save();
        
        if($request->input('view') == 'kanban')
            return redirect()->route('task-view-data', ['board_guid' => $task->board_guid, 'view' => 'kanban'])->with('success', 'Updated data successfully');
        else if($request->input('view') == 'list')
            return redirect()->route('task-view-data', ['board_guid' => $task->board_guid, 'view' => 'list'])->with('success', 'Updated data successfully');
        else if($request->input('view') == 'gallery')
            return redirect()->route('task-view-data', ['board_guid' => $task->board_guid, 'view' => 'gallery'])->with('success', 'Updated data successfully');
        else if($request->input('view') == 'calendar')
            return redirect()->route('task-view-data', ['board_guid' => $task->board_guid, 'view' => 'calendar'])->with('success', 'Updated data successfully');
        else if($request->input('view') == 'ganttchart')
            return redirect()->route('task-view-data', ['board_guid' => $task->board_guid, 'view' => 'ganttchart'])->with('success', 'Updated data successfully');
    }

    //for ui canban
    public function updateV2(EditTaskV2Request $request)
    {
        $task = Task::findOrFail($request->input('guid'));
        
        $task->type_task_id =  $request->input('group_by') == 'type' ? $request->input('data') : $task->type_task_id;
        $task->level_task_id = $request->input('group_by') == 'level' ? $request->input('data') : $task->level_task_id;
        $task->feature = $request->input('group_by') == 'feature' ? $request->input('data') : $task->feature;
        $task->category_task_id = $request->input('group_by') == 'category' ? $request->input('data') : $task->category_task_id;
        $task->start_date = $request->input('group_by') == 'start_date' ? $request->input('data') : $task->start_date;
        $task->due_date = $request->input('group_by') == 'due_date' ? $request->input('data') : $task->due_date;
        $task->assignee_guid = $request->input('group_by') == 'assignee' ? $request->input('data') : $task->assignee_guid;
        $task->priority_task_id = $request->input('group_by') == 'priority' ? $request->input('data') : $task->priority_task_id;
        $task->status_task_id = $request->input('group_by') == 'status' ? $request->input('data') : $task->status_task_id;
        $task->requester = $request->input('group_by') == 'request_by' ? $request->input('data') : $task->requester;
        $task->request_date = $request->input('group_by') == 'request_date' ? $request->input('data') : $task->request_date;
        $task->save();

        #region UPDATE CARD
        $taskList = Task::where('board_guid', $task->board_guid)->with(['type', 'status', 'priority', 'category', 'level', 'board', 'assignee']);

        if($request->input('group_by') == 'type')
            $taskList = $taskList->where('type_task_id', $task->type_task_id)->get();
        else if($request->input('group_by') == 'status')
            $taskList = $taskList->where('status_task_id', $task->status_task_id)->get();
        else if($request->input('group_by') == 'priority')
            $taskList = $taskList->where('priority_task_id', $task->priority_task_id)->get();
        else if($request->input('group_by') == 'category')
            $taskList = $taskList->where('category_task_id', $task->category_task_id)->get();
        else if($request->input('group_by') == 'level')
            $taskList = $taskList->where('level_task_id', $task->level_task_id)->get();
        else if($request->input('group_by') == 'assignee')
            $taskList = $taskList->where('assignee_guid', $task->assignee_guid)->get();
        else if($request->input('group_by') == 'feature')
            $taskList = $taskList->where('feature', $task->feature)->get();
        else if($request->input('group_by') == 'start_date')
            $taskList = $taskList->where('start_date', $task->start_date)->get();
        else if($request->input('group_by') == 'due_date')
            $taskList = $taskList->where('due_date', $task->due_date)->get();
        else if($request->input('group_by') == 'request_by')
            $taskList = $taskList->where('requester', $task->requester)->get();
        else if($request->input('group_by') == 'request_date')
            $taskList = $taskList->where('request_date', $task->request_date)->get();


        #region RENDER HTML FOR UPDATE CABAN
        $html = view('dashboard.project.task.partials.kanban_list', [
                    'tasks' => $taskList,
                    'board' => $task->board,
                ])->render();
        #endregion
        #endregion

        return response()->json([
            'data' => $html,
            'code' => 200,
            'message' => 'Updated data successfully',
        ]);
    }

    public function destroy($guid)
    {
        $task = Task::findOrFail($guid);
        $task->delete();

        session()->flash('success', 'Deleted data successfully');
       return response()->json([
            'success' => true,
            'message' => 'Deleted data successfully'
        ]);
    }

}