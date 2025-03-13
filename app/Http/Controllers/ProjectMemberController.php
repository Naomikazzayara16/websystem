<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectMember\EditMemberRequest;
use App\Http\Requests\ProjectMember\InsertMemberRequest;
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

     public function getDataTable($project_guid)
     {
         $member = ProjectRelationMember::where('project_guid', $project_guid)->with('project', 'project_member', 'project_job')->orderBy('created_at', 'desc');
 
         $data = new DataTables;
 
         return $data::of($member)
             ->addIndexColumn()
             ->make(true);
     }

    public function viewData($project_guid, $project_job_id, $pic_guid)
    {
        $data = ProjectRelationMember::with('project', 'project_member', 'project_job')
                ->where('project_guid', $project_guid)
                ->where('project_job_id', $project_job_id)
                ->where('pic_guid', $pic_guid)->first();

        return response()->json(["data" => $data]);
    }
 
     public function create($project_guid, InsertMemberRequest $request)
     {
        ProjectRelationMember::create([
             'project_guid' => $project_guid,
             'project_job_id' => $request->input('project_job_id'),
             'pic_guid' => $request->input('pic_guid'),
             'is_main_member' => filter_var($request->input('is_main_member'), FILTER_VALIDATE_BOOLEAN),
             'created_by' => $request->user()->guid
         ]);
 
         return redirect()->route('project-list.member.view.data', ['project_guid' => $project_guid])->with('success', 'created data successfully');
     }
 
     public function update($project_guid, EditMemberRequest $request)
     {
        $updated = ProjectRelationMember::where('project_guid', $project_guid)
            ->where('project_job_id', $request->input('project_job_id_past'))
            ->where('pic_guid', $request->input('pic_guid_past'))
            ->update([
                'project_job_id' => $request->input('project_job_id_edit'),
                'pic_guid' => $request->input('pic_guid_edit'),
                'is_main_member' => filter_var($request->input('is_main_member_edit'), FILTER_VALIDATE_BOOLEAN),
            ]);
 
         return redirect()->route('project-list.member.view.data', ['project_guid' => $project_guid])->with('success', 'updated data successfully');
     }
 
     public function destroy($project_guid, $project_job_id, $pic_guid){
         $data = ProjectRelationMember::where('project_guid', $project_guid)
                ->where('project_job_id', $project_job_id)
                ->where('pic_guid', $pic_guid)
                ->delete();
 
         return redirect()->route('project-list.member.view.data', ['project_guid' => $project_guid])->with('success', 'deleted data successfully');
     }
}
