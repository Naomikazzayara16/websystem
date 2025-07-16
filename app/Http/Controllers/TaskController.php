<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Board;
use App\Models\ProjectRelationMember;
use App\Models\ParameterDetail;
use App\Http\Requests\Task\InsertTaskRequest;
use App\Http\Requests\Task\EditTaskRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class TaskController extends Controller
{
    public function index(Request $request)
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

        $query = Task::with(['assignee', 'taskType', 'taskLevel', 'taskCategory', 'taskPriority', 'taskStatus'])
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
                  ->orWhereRaw('LOWER(task) LIKE ?', ['%' . strtolower($search) . '%'])
                  ->orWhereRaw('LOWER(category) LIKE ?', ['%' . strtolower($search) . '%']);
            });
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
                return '
                    <div class="flex gap-2">
                        <button class="edit-task flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-yellow-100 text-yellow-500 hover:text-yellow-500 hover:bg-yellow-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-yellow-500/20 dark:hover:text-yellow-500" data-task-id="' . $task->guid . '">
                            <i data-lucide="pencil" class="size-4"></i>
                        </button>
                        <button class="delete-task flex items-center justify-center transition-all duration-200 ease-linear rounded-md size-8 bg-red-100 text-red-500 hover:text-red-500 hover:bg-red-200 dark:bg-zink-600 dark:text-zink-200 dark:hover:bg-red-500/20 dark:hover:text-red-500" data-task-id="' . $task->guid . '">
                            <i data-lucide="trash-2" class="size-4"></i>
                        </button>
                    </div>
                ';
            })
            ->rawColumns(['actions'])
            ->make(true);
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
                ->with('success', 'created data successfully');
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
                'message' => 'updated data successfully',
                'data' => $task
            ]);
        } else {
            return redirect()->route('task-view-data', ['guid' => $task->board_guid])
                ->with('success', 'updated data successfully');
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
            'message' => 'deleted data successfully'
        ]);
    }

}