<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ResponseController;
use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function getData(){

        $data = Project::with(['office:guid,code,office_name', 'company:guid,code,company_name', 'client:guid,code,client_name', 'project_pm:guid,nik,name', 'project_commercial:guid,nik,name', 'project_pic:guid,nik,name', 'project_type:id,code,icon,value1,value2,value3', 'project_category:id,code,icon,value1,value2,value3', 'project_status:id,code,icon,value1,value2,value3', 'project_top:id,code,icon,value1,value2,value3'])
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($item) {
            return [
                'guid' => $item->guid,
                'project_number' => $item->project_number,
                'project_name' => $item->project_name,
                'leads_guid' => $item->leads_guid,
                'office_guid' => $item->office_guid,
                'company_guid' => $item->company_guid,
                'client_guid' => $item->client_guid,
                'commercial_guid' => $item->commercial_guid,
                'office_guid' => $item->office_guid,
                'pm_guid' => $item->pm_guid,
                'pic_guid' => $item->pic_guid,
                'type_project_id' => $item->type_project_id,
                'category_project_id' => $item->category_project_id,
                'top_project_id' => $item->top_project_id,
                'status_project_id' => $item->status_project_id,
                'start_date' => $item->start_date,
                'due_date' => $item->due_date,
                'end_date' => $item->end_date,
                'progress' => $item->progress,
                'office' => $item->office,
                'company' => $item->company,
                'client' => $item->client,
                'project_pic' => $item->project_pic,
                'project_pm' => $item->project_pm,
                'project_commercial' => $item->project_commercial,
                'project_type' => $item->project_type ? collect($item->project_type)->only(['code', 'icon', 'value1', 'value2', 'value3']) : null,
                'project_category' => $item->project_category ? collect($item->project_category)->only(['code', 'icon', 'value1', 'value2', 'value3']) : null,
                'project_status' => $item->project_status ? collect($item->project_status)->only(['code', 'icon', 'value1', 'value2', 'value3']) : null,
                'project_top' => $item->project_top ? collect($item->project_top)->only(['code', 'icon', 'value1', 'value2', 'value3']) : null,
                'description' => $item->description,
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
