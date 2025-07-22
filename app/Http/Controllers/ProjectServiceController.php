<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectService\EditProjectServiceRequest;
use App\Http\Requests\ProjectService\InsertProjectServiceRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\Project;
use App\Models\ProjectRelationService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProjectServiceController extends Controller
{
    public function index($project_guid)
    {
        $data = Project::where('guid', $project_guid)->first();
        return view('dashboard.project.service', compact('project_guid', 'data'));
    }

     public function getDataTable(SearchRequest $request)
     {
         $service = ProjectRelationService::where('project_guid', $request->input('guid'))->with('project', 'service')->orderBy('created_at', 'desc');

         if($request->input('search')){
            $search = strtolower($request->input('search'));

            $service = $service->whereHas('service', function ($q) use ($search) {
                $q->whereRaw('LOWER(value1) LIKE ?', ["%{$search}%"]);
            });
         }
 
 
         $data = new DataTables;
 
         return $data::of($service)
             ->addIndexColumn()
             ->make(true);
     }

    public function viewData($project_guid, $project_service_id)
    {
        $data = ProjectRelationService::with('project', 'service')->where('project_guid', $project_guid)->where('project_service_id', $project_service_id)->first();

        return response()->json(["data" => $data]);
    }
 
     public function create(InsertProjectServiceRequest $request)
     {
        ProjectRelationService::create([
             'project_guid' => $request->input('project_guid_service'),
             'description' => $request->input('description_service'),
             'project_service_id' => $request->input('project_service'),
             'created_by' => $request->user()->guid
         ]);
 
        session()->flash('section', 'service');
        return redirect()->route('project-view-page', ['guid' => $request->input('project_guid_service')])->with('success', 'Created data successfully');
     }
 
     public function update(EditProjectServiceRequest $request)
     {
         $data = ProjectRelationService::where('project_guid', $request->input('project_guid_service_edit'))->where('project_service_id', $request->input('project_service_past'))
                ->update([
                        'description' => $request->input('description_service_edit'),
                        'project_service_id' => $request->input('project_service_edit'),
                    ]);
 
         session()->flash('section', 'service');
        return redirect()->route('project-view-page', ['guid' => $request->input('project_guid_service_edit')])->with('success', 'Updated data successfully');
     }
 
     public function destroy($project_guid, $project_service_id){
         $data = ProjectRelationService::where('project_guid', $project_guid)->where('project_service_id', $project_service_id)->delete();

         session()->flash('section', 'service');
         session()->flash('success', 'Deleted data successfully');
 
         return response()->json([
            'success' => true,
            'message' => 'Deleted data successfully'
        ]); 
     }
}
