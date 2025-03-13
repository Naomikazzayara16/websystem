<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectPlatform\EditProjectPlatformRequest;
use App\Http\Requests\ProjectPlatform\InsertProjectPlatformRequest;
use App\Models\Project;
use App\Models\ProjectRelationPlatform;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProjectPlatformController extends Controller
{
    public function index($project_guid)
    {
        $data = Project::where('guid', $project_guid)->first();
        return view('dashboard.project.platform', compact('project_guid', 'data'));
    }

     public function getDataTable($project_guid)
     {
         $platform = ProjectRelationPlatform::where('project_guid', $project_guid)->with('project', 'project_platform')->orderBy('created_at', 'desc');
 
         $data = new DataTables;
 
         return $data::of($platform)
             ->addIndexColumn()
             ->make(true);
     }

    public function viewData($project_guid, $project_platform_id)
    {
        $data = ProjectRelationPlatform::with('project', 'project_platform')->where('project_guid', $project_guid)->where('project_platform_id', $project_platform_id)->first();

        return response()->json(["data" => $data]);
    }
 
     public function create($project_guid, InsertProjectPlatformRequest $request)
     {
        ProjectRelationPlatform::create([
             'project_guid' => $project_guid,
             'project_platform_id' => $request->input('project_platform_id'),
             'created_by' => $request->user()->guid
         ]);
 
         return redirect()->route('project-list.platform.view.data', ['project_guid' => $project_guid])->with('success', 'created data successfully');
     }
 
     public function update($project_guid, EditProjectPlatformRequest $request)
     {
         $data = ProjectRelationPlatform::where('project_guid', $project_guid)->where('project_platform_id', $request->input('project_platform_id_past'))->first();
 
         if (!$data) {
             return redirect()->route('project-list.platform.view.data', ['project_guid' => $project_guid])->with('errors', 'data not found');
         }
 
         $data->project_guid = $project_guid;
         $data->project_platform_id = $request->input('project_platform_id_edit');
         $data->save();
 
         return redirect()->route('project-list.platform.view.data', ['project_guid' => $project_guid])->with('success', 'updated data successfully');
     }
 
     public function destroy($project_guid, $project_platform_id){
         $data = ProjectRelationPlatform::where('project_guid', $project_guid)->where('project_platform_id', $project_platform_id)->delete();
 
         return redirect()->route('project-list.platform.view.data', ['project_guid' => $project_guid])->with('success', 'deleted data successfully');
     }
}
