<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectIntegration\EditIntegrationrequest;
use App\Http\Requests\ProjectIntegration\InsertIntegrationrequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\Project;
use App\Models\ProjectRelationIntegration;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProjectIntegrationController extends Controller
{
    public function index($project_guid)
    {
        $data = Project::where('guid', $project_guid)->first();
        return view('dashboard.project.integration', compact('project_guid', 'data'));
    }

     public function getDataTable(SearchRequest $request)
     {
         $integration = ProjectRelationIntegration::where('project_guid', $request->input('guid'))->with('project', 'project_integration')->orderBy('created_at', 'desc');
 
         $data = new DataTables;
 
         return $data::of($integration)
             ->addIndexColumn()
             ->make(true);
     }

    public function viewData($project_guid, $project_development_id)
    {
        $data = ProjectRelationIntegration::with('project', 'project_integration')->where('project_guid', $project_guid)->where('project_development_id', $project_development_id)->first();

        return response()->json(["data" => $data]);
    }
 
     public function create(InsertIntegrationrequest $request)
     {
        ProjectRelationIntegration::create([
             'project_guid' => $request->input('project_guid'),
             'project_development_id' => $request->input('project_development'),
             'created_by' => $request->user()->guid
         ]);
 
        return response()->json([
            'success' => true,
            'message' => 'Created data successfully'
        ]); 
     }
 
     public function update(EditIntegrationrequest $request)
     {
         $data = ProjectRelationIntegration::where('project_guid', $request->input('project_guid'))->where('project_development_id', $request->input('project_development_past'))
                ->update([
                        'project_development_id' => $request->input('project_development'),
                    ]);
 
         return response()->json([
            'success' => true,
            'message' => 'Updated data successfully'
        ]); 
     }
 
     public function destroy($project_guid, $project_development_id){
         $data = ProjectRelationIntegration::where('project_guid', $project_guid)->where('project_development_id', $project_development_id)->delete();
 
         return response()->json([
            'success' => true,
            'message' => 'Deleted data successfully'
        ]); 
     }
}
