<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\ProjectRelationMember;
use Illuminate\Http\Request;

class ProjectMemberController extends Controller
{
    public function getData(){
        
         $data = ProjectRelationMember::with(['project_member:name,guid,nik', 'project:guid,project_number'])
        ->get()
        ->map(function ($item) {
            return [
                'project_guid' => $item->project_guid,
                'project_number' => $item->project->project_number ?? null,
                'project_job_id' => $item->project_job_id,
                'pic_guid' => $item->pic_guid,
                'nik' => $item->project_member->nik ?? null,
                'is_main_member' => $item->is_main_member,
                'created_by' => $item->created_by,
                'updated_by' => $item->updated_by,
                'deleted_at' => $item->deleted_at,
            ];
        });

        return ResponseController::makeResponse($data, 200, 'success');
    }
}
