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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class TaskController extends Controller
{
    public function index(IndexTaskRequest $request)
    {
        $board = Board::findOrFail($request->guid);
        $projectGuid = $board->project_guid;
        
        $projectRelationMembers = ProjectRelationMember::where('project_guid', $projectGuid)
            ->with(['project_member', 'project_job'])
            ->whereHas('project_member')
            ->get();
        
        $projectMembers = $projectRelationMembers->pluck('project_member');
        
        $tasks = Task::where('board_guid', $board->guid)->whereNull('parent_task_guid')->get();
        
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
        
        return view('dashboard.project.task.index', compact('board', 'projectMembers', 'projectRelationMembers', 'tasks', 'taskType', 'taskLevel', 'taskCategory', 'taskPriority', 'taskStatus'));
    }

    public function getDataTable(SearchRequest $request)
    {
        $boardGuid = $request->input('id');
        $search = $request->input('search');
        $groupBy = $request->input('groupBy');

        $query = Task::with(['assignee', 'task_type', 'task_level', 'task_category', 'task_priority', 'task_status'])
            ->where('board_guid', $boardGuid) 
            ->whereNull('parent_task_guid')
            ->orderBy('created_at', 'desc');

        // FILTERING
        if ($request->filled('type')) {
            $query->where('type_id', $request->input('type'));
        }

        if ($request->filled('level')) {
            $query->where('level_id', $request->input('level'));
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        if ($request->filled('assignee')) {
            $query->where('assignee_guid', $request->input('assignee'));
        }

        if ($request->filled('priority')) {
            $query->where('priority_id', $request->input('priority'));
        }

        if ($request->filled('status')) {
            $query->where('status_id', $request->input('status'));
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
                return $task->taskType ? $task->taskType->value1 : 'N/A';
            })
            ->addColumn('level', function ($task) {
                return $task->taskLevel ? $task->taskLevel->value1 : 'N/A';
            })
            ->addColumn('priority', function ($task) {
                return $task->taskPriority ? $task->taskPriority->value1 : 'N/A';
            })
            ->addColumn('status', function ($task) {
                return $task->taskStatus ? $task->taskStatus->value1 : 'N/A';
            })
            ->addColumn('category', function ($task) {
                return $task->taskCategory ? $task->taskCategory->value1 : 'N/A';
            })
            ->addColumn('type_id', function ($task) {
                return $task->type_id;
            })
            ->addColumn('level_id', function ($task) {
                return $task->level_id;
            })
            ->addColumn('priority_id', function ($task) {
                return $task->priority_id;
            })
            ->addColumn('status_id', function ($task) {
                return $task->status_id;
            })
            ->addColumn('category_id', function ($task) {
                return $task->category_id;
            })
            ->addColumn('actions', function ($task) {
                return ''; 
            })
            ->make(true);
    }

    //FOR DASHBOARD
    public function getDataTableV2(SearchRequest $request){
        $userTasks = Task::where('assignee_guid', $request->input('guid'))->with(['assignee', 'board.project', 'task_status', 'task_type', 'task_level', 'task_category', 'task_priority'])
            ->whereHas('task_status', function ($query) {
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
                $userTasks = $userTasks->sortBy(fn($task) => $task->task_status->value1);
            } elseif ($sortColumn === 'priority') {
                $userTasks = $userTasks->sortBy(fn($task) => $task->task_priority->value1);
            }elseif ($sortColumn === 'type') {
                $userTasks = $userTasks->sortBy(fn($task) => $task->task_type->value1);
            }elseif ($sortColumn === 'category') {
                $userTasks = $userTasks->sortBy(fn($task) => $task->task_category->value1);
            }elseif ($sortColumn === 'level') {
                $userTasks = $userTasks->sortBy(fn($task) => $task->task_level->value1);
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
                return $task->taskType ? $task->taskType->value1 : 'N/A';
            case 'level':
                return $task->taskLevel ? $task->taskLevel->value1 : 'N/A';
            case 'feature':
                return $task->feature ?: 'N/A';
            case 'task':
                return $task->task ?: 'N/A';
            case 'category':
                return $task->taskCategory ? $task->taskCategory->value1 : 'N/A';
            case 'priority':
                return $task->taskPriority ? $task->taskPriority->value1 : 'N/A';
            case 'status':
                return $task->taskStatus ? $task->taskStatus->value1 : 'N/A';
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
            'type' => $task->taskType ? $task->taskType->value1 : 'N/A',
            'level' => $task->taskLevel ? $task->taskLevel->value1 : 'N/A',
            'feature' => $task->feature,
            'task' => $task->task,
            'category' => $task->taskCategory ? $task->taskCategory->value1 : 'N/A',
            'start_date' => $task->start_date,
            'due_date' => $task->due_date,
            'assignee_name' => $task->assignee ? $task->assignee->name : 'N/A',
            'assignee_guid' => $task->assignee_guid,
            'priority' => $task->taskPriority ? $task->taskPriority->value1 : 'N/A',
            'percentage_progress' => $task->percentage_progress,
            'status' => $task->taskStatus ? $task->taskStatus->value1 : 'N/A',
            'requester_name' => $task->requester ?: 'N/A',
            'requester' => $task->requester,
            'request_date' => $task->request_date,
            'type_id' => $task->type_id,
            'level_id' => $task->level_id,
            'priority_id' => $task->priority_id,
            'status_id' => $task->status_id,
            'category_id' => $task->category_id,
            'parent_task_guid' => $task->parent_task_guid,
        ];
    }

    public function create(InsertTaskRequest $request)
    {
        DB::beginTransaction();

        $validated = $request->validated();

        $task = new Task();
        $task->board_guid = $validated['board_guid'];
        $task->parent_task_guid = $validated['parent_task_guid'] ?? null;
        $task->type_id = $validated['type_id'];
        $task->level_id = $validated['level_id'];
        $task->feature = $validated['feature'];
        $task->task = $validated['task'];
        $task->category_id = $validated['category_id'];
        $task->start_date = $validated['start_date'];
        $task->due_date = $validated['due_date'];
        $task->assignee_guid = $validated['assignee_guid'];
        $task->priority_id = $validated['priority_id'];
        $task->percentage_progress = $validated['percentage_progress'] ?? 0;
        $task->status_id = $validated['status_id'];
        $task->requester = $validated['requester'];
        $task->request_date = $validated['request_date'];

        $task->save();

        DB::commit();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'created data successfully',
                'data' => $task
            ]);
        } else {
            return redirect()->route('task-view-data', ['guid' => $task->board_guid])
                ->with('success', 'Created data successfully');
        }
    }

    public function update(EditTaskRequest $request, $guid)
    {
        DB::beginTransaction();

        $task = Task::findOrFail($guid);
        $validated = $request->validated();
        
        $task->type_id = $validated['type_id'];
        $task->level_id = $validated['level_id'];
        $task->feature = $validated['feature'];
        $task->task = $validated['task'];
        $task->category_id = $validated['category_id'];
        $task->start_date = $validated['start_date'];
        $task->due_date = $validated['due_date'];
        $task->assignee_guid = $validated['assignee_guid'];
        $task->priority_id = $validated['priority_id'];
        $task->percentage_progress = $validated['percentage_progress'];
        $task->status_id = $validated['status_id'];
        $task->requester = $validated['requester'];
        $task->request_date = $validated['request_date'];
        $task->save();

        DB::commit();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Updated data successfully',
                'data' => $task
            ]);
        } else {
            return redirect()->route('task-view-data', ['guid' => $task->board_guid])
                ->with('success', 'Updated data successfully');
        }
    }

    public function destroy($guid)
    {
        DB::beginTransaction();

        $task = Task::findOrFail($guid);
        $task->delete();

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Deleted data successfully'
        ]);
    }

}