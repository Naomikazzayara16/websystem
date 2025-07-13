<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Board;
use App\Models\User;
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
        $board = Board::findOrFail($request->id);
        $users = User::orderBy('name')->get(); 
        $tasks = Task::where('board_guid', $board->guid)->whereNull('parent_task_guid')->get();
        return view('dashboard.project.task.index', compact('board', 'users', 'tasks'));
    }

    public function getData(SearchRequest $request)
    {
        $boardGuid = $request->input('id');
        $search = $request->input('search');

        $query = Task::with(['assignee'])
            ->where('board_guid', $boardGuid) 
            ->whereNull('parent_task_guid')
            ->orderBy('created_at', 'desc');

        // FILTERING
        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('level')) {
            $query->where('level', $request->input('level'));
        }

        if ($request->filled('assignee')) {
            $query->where('assignee_guid', $request->input('assignee'));
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->input('priority'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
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

    public function getSubtasks($taskId)
    {
        $subtasks = Task::with(['assignee'])
            ->where('parent_task_guid', $taskId)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $subtasks
        ]);
    }

    public function insert(InsertTaskRequest $request)
    {
        // \Log::info('=== Task Store Method Started ===');
        // \Log::info('Request Method: ' . $request->method());
        // \Log::info('Request URL: ' . $request->url());
        // \Log::info('Request Headers:', $request->headers->all());
        // \Log::info('Request Data:', $request->all());

        try {
            DB::beginTransaction();
            // \Log::info('Started DB Transaction');

            $validated = $request->validated();

            // \Log::info('Validation passed', $validated);

            $task = new Task();
            $task->board_guid = $validated['board_guid'];
            $task->parent_task_guid = $validated['parent_task_guid'] ?? null;
            $task->type = $validated['type'];
            $task->level = $validated['level'];
            $task->feature = $validated['feature'];
            $task->task = $validated['task'];
            $task->category = $validated['category'];
            $task->start_date = $validated['start_date'];
            $task->due_date = $validated['due_date'];
            $task->assignee_guid = $validated['assignee_guid'];
            $task->priority = $validated['priority'];
            $task->percentage_progress = $validated['percentage_progress'] ?? 0;
            $task->status = $validated['status'] ?? 'In progress';
            $task->requester = $validated['requester'];
            $task->request_date = $validated['request_date'];

            // \Log::info('Task model created with data:', $task->toArray());

            $task->save();
            // \Log::info('Task saved successfully with GUID: ' . $task->guid);

            DB::commit();
            // \Log::info('DB Transaction committed');

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'created data successfully',
                    'data' => $task
                ]);
            } else {
                return redirect()->route('task-index', ['id' => $task->board_guid])
                    ->with('success', 'created data successfully');
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            } else {
                return redirect()->back()
                    ->withErrors($e->errors())
                    ->withInput();
            }
        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create task: ' . $e->getMessage()
                ], 500);
            } else {
                return redirect()->back()
                    ->with('error', 'Failed to create task: ' . $e->getMessage())
                    ->withInput();
            }
        }
    }

    public function update(EditTaskRequest $request, $id)
    {
        try {
            DB::beginTransaction();

            $task = Task::findOrFail($id);
            $validated = $request->validated();
            
            $task->type = $validated['type'];
            $task->level = $validated['level'];
            $task->feature = $validated['feature'];
            $task->task = $validated['task'];
            $task->category = $validated['category'];
            $task->start_date = $validated['start_date'];
            $task->due_date = $validated['due_date'];
            $task->assignee_guid = $validated['assignee_guid'];
            $task->priority = $validated['priority'];
            $task->percentage_progress = $validated['percentage_progress'];
            $task->status = $validated['status'];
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
                return redirect()->route('task-index', ['id' => $task->board_guid])
                    ->with('success', 'updated data successfully');
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            } else {
                return redirect()->back()
                    ->withErrors($e->errors())
                    ->withInput();
            }
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update task: ' . $e->getMessage()
                ], 500);
            } else {
                return redirect()->back()
                    ->with('error', 'Failed to update task: ' . $e->getMessage())
                    ->withInput();
            }
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $task = Task::findOrFail($id);
            $task->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'deleted data successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete task: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $task = Task::with(['assignee'])->findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $task
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch task: ' . $e->getMessage()
            ], 404);
        }
    }

    // public function getUsers(Request $request)
    // {
    //     $search = $request->search;
    //     $users = User::where('name', 'like', "%{$search}%")
    //         ->select('guid', 'name')
    //         ->take(10)
    //         ->get()
    //         ->map(function($user) {
    //             return [
    //                 'id' => $user->guid,
    //                 'text' => $user->name
    //             ];
    //         });
        
    //     return response()->json($users);
    // }
} 