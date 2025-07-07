<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Board;
use App\Models\User;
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

    public function getData(Request $request)
    {
        $tasks = Task::with(['assignee', 'requester', 'subtasks'])
            ->where('board_guid', $request->board_id)
            ->whereNull('parent_task_guid')
            ->get();

        return DataTables::of($tasks)
            ->addIndexColumn()
            ->addColumn('has_subtasks', function ($task) {
                return $task->hasSubtasks();
            })
            ->addColumn('assignee_name', function ($task) {
                return $task->assignee ? $task->assignee->name : 'N/A';
            })
            ->addColumn('requester_name', function ($task) {
                return $task->requester ? $task->requester->name : 'N/A';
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
        $subtasks = Task::with(['developer', 'requester'])
            ->where('parent_task_guid', $taskId)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $subtasks
        ]);
    }

    public function insert(Request $request)
    {
        // \Log::info('=== Task Store Method Started ===');
        // \Log::info('Request Method: ' . $request->method());
        // \Log::info('Request URL: ' . $request->url());
        // \Log::info('Request Headers:', $request->headers->all());
        // \Log::info('Request Data:', $request->all());

        try {
            $permissions = session('permission_access');
            if (!$permissions || !isset($permissions['project-board']['is_create']) || $permissions['project-board']['is_create'] != 1) {
                throw new \Exception('You do not have permission to create tasks.');
            }

            DB::beginTransaction();
            // \Log::info('Started DB Transaction');

            $validated = $request->validate([
                'board_guid' => 'required|uuid|exists:boards,guid',
                'parent_task_guid' => 'nullable|uuid|exists:tasks,guid',
                'type' => 'required|in:In Scope,Revision,New Features',
                'level' => 'required|in:Minor,Moderate,Major',
                'features' => 'required|string',
                'task' => 'required|string',
                'category' => 'required|string',
                'start_date' => 'required|date',
                'due_date' => 'required|date|after_or_equal:start_date',
                'assignee_guid' => 'required|uuid|exists:users,guid',
                'priority' => 'required|in:low,medium,high',
                'percentage_progress' => 'nullable|integer|min:0|max:100',
                'status' => 'required|in:In progress,Review,Done',
                'requester_guid' => 'required|uuid|exists:users,guid',
                'request_date' => 'nullable|date'
            ]);

            // \Log::info('Validation passed', $validated);

            $task = new Task();
            $task->board_guid = $request->board_guid;
            $task->parent_task_guid = $request->parent_task_guid;
            $task->type = $request->type;
            $task->level = $request->level;
            $task->features = $request->features;
            $task->task = $request->task;
            $task->category = $request->category;
            $task->start_date = $request->start_date;
            $task->due_date = $request->due_date;
            $task->assignee_guid = $request->assignee_guid;
            $task->priority = $request->priority;
            $task->percentage_progress = $request->percentage_progress ?? 0;
            $task->status = $request->status ?? 'In progress';
            $task->requester_guid = $request->requester_guid;
            $task->request_date = $request->request_date ?? now();

            // \Log::info('Task model created with data:', $task->toArray());

            $task->save();
            // \Log::info('Task saved successfully with GUID: ' . $task->guid);

            DB::commit();
            // \Log::info('DB Transaction committed');

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Task created successfully',
                    'data' => $task
                ]);
            } else {
                return redirect()->route('task-index', ['id' => $task->board_guid])
                    ->with('success', 'Task created successfully');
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

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $task = Task::findOrFail($id);
            $task->type = $request->type;
            $task->level = $request->level;
            $task->features = $request->features;
            $task->task = $request->task;
            $task->category = $request->category;
            $task->start_date = $request->start_date;
            $task->due_date = $request->due_date;
            $task->assignee_guid = $request->assignee_guid;
            $task->priority = $request->priority;
            $task->percentage_progress = $request->percentage_progress;
            $task->status = $request->status;
            $task->requester_guid = $request->requester_guid;
            $task->request_date = $request->request_date;
            $task->save();

            DB::commit();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Task updated successfully',
                    'data' => $task
                ]);
            } else {
                return redirect()->route('task-index', ['id' => $task->board_guid])
                    ->with('success', 'Task updated successfully');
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
                'message' => 'Task deleted successfully'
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
            $task = Task::with(['assignee', 'requester'])->findOrFail($id);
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

    public function getUsers(Request $request)
    {
        $search = $request->search;
        $users = User::where('name', 'like', "%{$search}%")
            ->select('guid', 'name')
            ->take(10)
            ->get()
            ->map(function($user) {
                return [
                    'id' => $user->guid,
                    'text' => $user->name
                ];
            });
        
        return response()->json($users);
    }
} 