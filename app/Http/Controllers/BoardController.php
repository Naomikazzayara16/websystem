<?php

namespace App\Http\Controllers;

use App\Http\Requests\Board\EditBoardRequest;
use App\Models\Board;
use App\Models\ParameterDetail;
use App\Models\Project;
use App\Models\ProjectRelationMember;
use App\Models\User;

class BoardController extends Controller
{
    public function index()
    {
        $projects = Project::with('board')->orderBy('created_at', 'desc')->get();
        
        foreach ($projects as $project) {
            if (!$project->board) {
                Board::create([
                    'name' => $project->project_name . ' Board',
                    'project_guid' => $project->guid
                ]);
            }
        }

        $boards = Board::with('tasks', 'project')->orderBy('created_at', 'desc')->get();

        //DATA FOR DROPDOWN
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

        $users = User::where('status_user_id', config('constant.employee_status_active') )->get(); 

        $projectMember = ProjectRelationMember::with('project_member')->get();
        
        if(!session('type_ui'))
            session()->put('type_ui', 'kanban');

        return view('dashboard.project.board.index', compact('boards', 'taskType', 'taskLevel', 'taskCategory', 'taskPriority', 'taskStatus', 'users', 'projectMember'));
    }

    public function update(EditBoardRequest $request){
        $data = Board::where('guid', $request->input('guid'))->first();

        if($request->input('board_name')){
            $data->name = $request->input('board_name');
            $data->updated_by = $request->user()->guid;
            $data->save();
        }

        return redirect()->route('board-view-data')->with('success', 'Updated data successfully');
    }
} 