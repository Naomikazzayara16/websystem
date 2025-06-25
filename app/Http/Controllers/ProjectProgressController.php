<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectProgress\EditProgressRequest;
use App\Http\Requests\ProjectProgress\InsertProgressRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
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

     public function getDataTable(SearchRequest $request)
     {
         $progress = ProjectRelationProgress::where('project_guid', $request->input('guid'))->with('project')->orderBy('created_at', 'desc');
 
         $data = new DataTables;
 
         return $data::of($progress)
             ->addIndexColumn()
             ->make(true);
     }

    public function viewData($guid)
    {
        $data = ProjectRelationProgress::with('project')->where('guid', $guid)->first();

        return response()->json(["data" => $data]);
    }
 
     public function create(InsertProgressRequest $request)
     {
        ProjectRelationProgress::create([
             'project_guid' => $request->input('project_guid'),
             'progress' => $request->input('progress'),
             'issue' => $request->input('issue'),
             'change_request' => $request->input('change_request'),
             'notes' => $request->input('notes'),
             'created_by' => $request->user()->guid
         ]);
 
        return response()->json([
            'success' => true,
            'message' => 'Created data successfully'
        ]);
     }
 
     public function update(EditProgressRequest $request)
     {
         $data = ProjectRelationProgress::where('guid', $request->input('progress_guid'))->first();
 
         $data->progress = $request->input('progress');
         $data->issue = $request->input('issue');
         $data->change_request = $request->input('change_request');
         $data->notes = $request->input('notes');
         $data->save();
 
         return response()->json([
            'success' => true,
            'message' => 'Updated data successfully'
        ]);
     }
 
     public function destroy($guid){
         $data = ProjectRelationProgress::where('guid', $guid)->first();

         $data->delete();
 
        return response()->json([
            'success' => true,
            'message' => 'Deleted data successfully'
        ]);
     }
}
