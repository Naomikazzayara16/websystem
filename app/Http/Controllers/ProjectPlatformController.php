<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectPlatform\EditProjectPlatformRequest;
use App\Http\Requests\ProjectPlatform\InsertProjectPlatformRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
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

     public function getDataTable(SearchRequest $request)
     {
         $platform = ProjectRelationPlatform::where('project_guid', $request->input('guid'))->with('project', 'project_platform')->orderBy('created_at', 'desc');
 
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
 
     public function create(InsertProjectPlatformRequest $request)
     {
        ProjectRelationPlatform::create([
             'project_guid' => $request->input('project_guid_platform'),
             'project_platform_id' => $request->input('project_platform'),
             'created_by' => $request->user()->guid
         ]);
 
        session()->flash('section', 'platform');
        return redirect()->route('project-view-page', ['guid' => $request->input('project_guid_platform')])->with('success', 'Created data successfully');
     }
 
     public function update(EditProjectPlatformRequest $request)
     {
         $data = ProjectRelationPlatform::where('project_guid', $request->input('project_guid_platform_edit'))->where('project_platform_id', $request->input('project_platform_past'))
                ->update([
                        'project_platform_id' => $request->input('project_platform_edit'),
                    ]);
 
         session()->flash('section', 'platform');
        return redirect()->route('project-view-page', ['guid' => $request->input('project_guid_platform_edit')])->with('success', 'Updated data successfully');
     }
 
     public function destroy($project_guid, $project_platform_id){
         $data = ProjectRelationPlatform::where('project_guid', $project_guid)->where('project_platform_id', $project_platform_id)->delete();
 
         return response()->json([
            'success' => true,
            'message' => 'Deleted data successfully'
        ]); 
     }
}
