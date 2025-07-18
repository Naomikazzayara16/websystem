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
 
         if($request->input('search')){
            $search = strtolower($request->input('search'));

            $integration = $integration->whereHas('project_integration', function ($q) use ($search) {
                $q->whereRaw('LOWER(value1) LIKE ?', ["%{$search}%"]);
            });
         }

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
             'project_guid' => $request->input('project_guid_integration'),
             'project_development_id' => $request->input('project_integration'),
             'created_by' => $request->user()->guid
         ]);
 
        session()->flash('section', 'integration');
        return redirect()->route('project-view-page', ['guid' => $request->input('project_guid_integration')])->with('success', 'Created data successfully');
     }
 
     public function update(EditIntegrationrequest $request)
     {
         $data = ProjectRelationIntegration::where('project_guid', $request->input('project_guid_integration_edit'))->where('project_development_id', $request->input('project_development_past'))
                ->update([
                        'project_development_id' => $request->input('project_integration_edit'),
                    ]);
 
         session()->flash('section', 'integration');
        return redirect()->route('project-view-page', ['guid' => $request->input('project_guid_integration_edit')])->with('success', 'Updated data successfully');
     }
 
     public function destroy($project_guid, $project_development_id){
         $data = ProjectRelationIntegration::where('project_guid', $project_guid)->where('project_development_id', $project_development_id)->delete();
 
         session()->flash('section', 'integration');
         session()->flash('success', 'Deleted data successfully');

         return response()->json([
            'success' => true,
            'message' => 'Deleted data successfully'
        ]); 
     }
}
