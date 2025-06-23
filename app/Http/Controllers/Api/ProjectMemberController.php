<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProjectRelationMember;
use Illuminate\Http\Request;

class ProjectMemberController extends Controller
{
    public function getData(){
        
         $data = ProjectRelationMember::with(['project_member:name,guid,nik', 'project:guid,project_number,project_name', 'project_job:id,value1'])
        ->get()
        ->map(function ($item) {
            return [
                'project_guid' => $item->project_guid,
                'project_number' => $item->project->project_number ?? null,
                'project_name' => $item->project->project_name,
                'pic_guid' => $item->pic_guid ?? null,
                'nik' => $item->project_member->nik ?? null,
                'name' => $item->project_member->name ?? null,
                'project_job' => $item->project_job->value1,
                'is_main_member' => $item->is_main_member,
                'created_by' => $item->created_by,
                'updated_by' => $item->updated_by,
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
                'deleted_at' => $item->deleted_at,
            ];
        });

        return ResponseController::makeResponse($data, 200, 'success');
    }
}
