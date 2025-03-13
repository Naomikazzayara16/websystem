<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectProgress\EditProgressRequest;
use App\Http\Requests\ProjectProgress\InsertProgressRequest;
use App\Models\Project;
use App\Models\ProjectRelationProgress;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProjectProgressController extends Controller
{
    public function index($project_guid)
    {
        $data = Project::where('guid', $project_guid)->first();
        return view('dashboard.project.progress', compact('project_guid', 'data'));
    }

     public function getDataTable($project_guid)
     {
         $progress = ProjectRelationProgress::where('project_guid', $project_guid)->with('project')->orderBy('created_at', 'desc');
 
         $data = new DataTables;
 
         return $data::of($progress)
             ->addIndexColumn()
             ->make(true);
     }

    public function viewData($project_guid, $guid)
    {
        $data = ProjectRelationProgress::with('project')->where('guid', $guid)->first();

        return response()->json(["data" => $data]);
    }
 
     public function create($project_guid, InsertProgressRequest $request)
     {
        ProjectRelationProgress::create([
             'project_guid' => $project_guid,
             'progress' => $request->input('progress'),
             'issue' => $request->input('issue'),
             'change_request' => $request->input('change_request'),
             'notes' => $request->input('notes'),
             'created_by' => $request->user()->guid
         ]);
 
         return redirect()->route('project-list.progress.view.data', ['project_guid' => $project_guid])->with('success', 'created data successfully');
     }
 
     public function update($project_guid, EditProgressRequest $request)
     {
         $data = ProjectRelationProgress::where('guid', $request->input('guid'))->first();
 
         if (!$data) {
             return redirect()->route('project-list.progress.view.data', ['project_guid' => $project_guid])->with('errors', 'data not found');
         }
 
         $data->project_guid = $project_guid;
         $data->progress = $request->input('progress_edit');
         $data->issue = $request->input('issue_edit');
         $data->change_request = $request->input('change_request_edit');
         $data->notes = $request->input('notes_edit');
         $data->save();
 
         return redirect()->route('project-list.progress.view.data', ['project_guid' => $project_guid])->with('success', 'updated data successfully');
     }
 
     public function destroy($project_guid, $guid){
         $data = ProjectRelationProgress::where('guid', $guid)->first();

         $data->delete();
 
         return redirect()->route('project-list.progress.view.data', ['project_guid' => $project_guid])->with('success', 'deleted data successfully');
     }
}
