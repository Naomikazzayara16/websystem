<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectIntegration\EditIntegrationrequest;
use App\Http\Requests\ProjectIntegration\InsertIntegrationrequest;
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

     public function getDataTable($project_guid)
     {
         $integration = ProjectRelationIntegration::where('project_guid', $project_guid)->with('project', 'project_integration')->orderBy('created_at', 'desc');
 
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
 
     public function create($project_guid, InsertIntegrationrequest $request)
     {
        ProjectRelationIntegration::create([
             'project_guid' => $project_guid,
             'project_development_id' => $request->input('project_development_id'),
             'created_by' => $request->user()->guid
         ]);
 
         return redirect()->route('project-list.integration.view.data', ['project_guid' => $project_guid])->with('success', 'created data successfully');
     }
 
     public function update($project_guid, EditIntegrationrequest $request)
     {
         $data = ProjectRelationIntegration::where('project_guid', $project_guid)->where('project_development_id', $request->input('project_development_id_past'))->first();
 
         if (!$data) {
             return redirect()->route('project-list.integration.view.data', ['project_guid' => $project_guid])->with('errors', 'data not found');
         }
 
         $data->project_guid = $project_guid;
         $data->project_development_id = $request->input('project_development_id_edit');
         $data->save();
 
         return redirect()->route('project-list.integration.view.data', ['project_guid' => $project_guid])->with('success', 'updated data successfully');
     }
 
     public function destroy($project_guid, $project_development_id){
         $data = ProjectRelationIntegration::where('project_guid', $project_guid)->where('project_development_id', $project_development_id)->delete();
 
         return redirect()->route('project-list.integration.view.data', ['project_guid' => $project_guid])->with('success', 'deleted data successfully');
     }
}
