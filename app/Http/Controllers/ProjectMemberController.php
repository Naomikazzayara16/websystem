<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectMember\EditMemberRequest;
use App\Http\Requests\ProjectMember\InsertMemberRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\ParameterDetail;
use App\Models\Project;
use App\Models\ProjectRelationMember;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProjectMemberController extends Controller
{
    public function index($project_guid)
    {
        $data = Project::where('guid', $project_guid)->first();
        return view('dashboard.project.member', compact('project_guid', 'data'));
    }

     public function getDataTable(SearchRequest $request)
     {
         $member = ProjectRelationMember::where('project_guid', $request->input('guid'))->with('project', 'project_member', 'project_job')->orderBy('created_at', 'desc');
 
         $data = new DataTables;
 
         return $data::of($member)
             ->addIndexColumn()
             ->make(true);
     }

    public function viewData($project_guid, $pic_guid)
    {
        $data = ProjectRelationMember::with('project', 'project_member', 'project_job')
                ->where('project_guid', $project_guid)
                ->where('pic_guid', $pic_guid)->first();

        return response()->json(["data" => $data]);
    }
 
     public function create(InsertMemberRequest $request)
     {
        ProjectRelationMember::create([
             'project_guid' => $request->input('project_guid'),
             'project_job_id' => $request->input('project_job'),
             'pic_guid' => $request->input('pic_guid'),
             'is_main_member' => filter_var($request->input('is_main_member'), FILTER_VALIDATE_BOOLEAN),
             'created_by' => $request->user()->guid
         ]);
 
        return response()->json([
            'success' => true,
            'message' => 'Created data successfully'
        ]); 
     }
 
     public function update(EditMemberRequest $request)
     {
        $updated = ProjectRelationMember::where('project_guid', $request->input('project_guid'))
            ->where('pic_guid', $request->input('pic_guid_past'))
            ->update([
                'project_job_id' => $request->input('project_job'),
                'pic_guid' => $request->input('pic_guid'),
                'is_main_member' => filter_var($request->input('is_main_member'), FILTER_VALIDATE_BOOLEAN),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Updated data successfully'
        ]); 
     }
 
     public function destroy($project_guid, $pic_guid){
         $data = ProjectRelationMember::where('project_guid', $project_guid)
                ->where('pic_guid', $pic_guid)
                ->delete();
 
         return response()->json([
            'success' => true,
            'message' => 'Deleted data successfully'
        ]); 
     }
}
