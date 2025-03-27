<?php

namespace App\Http\Controllers;

use App\Http\Requests\Project\EditProjectRequest;
use App\Http\Requests\Project\InsertProjectRequest;
use App\Models\File;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class ProjectController extends Controller
{
    public function index(){
        return view('dashboard.project.index');
    }

    public function getDataTable(){
        $project = Project::with('project_type', 'project_status', 'project_top', 'project_category', 'project_pic', 'project_pic.position', 'project_commercial', 'project_commercial.position', 'company', 'client', 'office', 'project_pm', 'project_pm.position')->orderBy('created_at', 'desc');

        $data = new DataTables;

        return $data::of($project)
            ->addIndexColumn()
            ->make(true);
    }

    public function create(InsertProjectRequest $request)
    {
        $data = Project::create([
                'project_number' => $request->input('project_number'),
                'leads_guid' => $request->input('leads_guid'),
                'project_name' => $request->input('project_name'),
                'type_project_id' => $request->input('project_type'),
                'category_project_id' => $request->input('project_category'),
                'status_project_id' => $request->input('project_status'),
                'top_project_id' => $request->input('project_top'),
                'office_guid' => $request->input('office_guid'),
                'company_guid' => $request->input('company_guid'),
                'client_guid' => $request->input('client_guid'),
                'start_date' => $request->input('start_date'),
                'due_date' => $request->input('due_date'),
                'end_date' => $request->input('end_date'),
                'description' => $request->input('end_date'),
                'commercial_guid' => $request->input('commercial_guid'),
                'pic_guid' => $request->input('pic_guid'),
                'pm_guid' => $request->input('pm_guid'),
                'created_by' => $request->user()->guid
            ]);

            $fileData = $request->file('url_image');
            if($fileData){
                $fileSize = $fileData->getSize();
    
                $path = 'files/project/';
                $source_name = $fileData->hashName();
                $save_name = 'project' . '-' . $request->input('project_name') . '.' . $fileData->extension();
                $url = asset('storage/' . $path . $save_name);
    
                File::create([
                    'type' => 'project',
                    'source_name' => $source_name,
                    'save_name' => $save_name,
                    'path' => $path,
                    'size' => $fileSize,
                    'extension' => $fileData->extension(),
                    'references_guid' => $data->guid,
                    'url' => $url,
                    'created_by' => $request->user()->guid
                ]);
    
                $fileData->storeAs($path, $save_name, 'public');
    
                $data->url_image = $url;
                $data->save();
            }

        return redirect()->route('project-list.view.data')->with('success', 'created data successfully');
    }

    public function viewData($guid){

        $data = Project::where('guid', $guid)->with('project_type', 'project_status', 'project_top', 'project_category', 'project_pic', 'project_commercial', 'company', 'client', 'office', 'project_pm', 'project_platform', 'project_member', 'project_integration')->first();
       
        return response()->json(['data' => $data]);
    }

    public function viewDataV2($guid){

        $data = Project::where('guid', $guid)->with('project_type', 'project_status', 'project_top', 'project_category', 'project_pic', 'project_commercial', 'company', 'client', 'office', 'project_pm', 'project_progress')->first();
       
        return view('dashboard.project.detail', compact('data'));
    }

    public function edit($guid){

        $progress = Project::where('guid', $guid)->first();
        return view('dashboard.project.edit', compact('progress', 'guid'));
    }

    public function update(EditProjectRequest $request){

        $data = Project::where('guid', $request->input('guid'))->first();

        $data->project_number = $request->input('project_number');
        $data->leads_guid = $request->input('leads_guid');
        $data->project_name = $request->input('project_name');
        $data->office_guid = $request->input('office_guid');
        $data->company_guid = $request->input('company_guid');
        $data->client_guid = $request->input('client_guid');
        $data->commercial_guid = $request->input('commercial_guid');
        $data->pic_guid = $request->input('pic_guid');
        $data->pm_guid = $request->input('pm_guid');
        $data->type_project_id = $request->input('project_type');
        $data->category_project_id = $request->input('project_category');
        $data->status_project_id = $request->input('project_status');
        $data->top_project_id = $request->input('project_top');
        $data->start_date = $request->input('start_date');
        $data->due_date = $request->input('due_date');
        $data->end_date = $request->input('end_date');
        $data->progress = $request->input('progress');
        $data->description = $request->input('description');

        $fileData = $request->file('url_image');
        if($fileData){
            $fileSize = $fileData->getSize();

            $path = 'files/project/';
            $source_name = $fileData->hashName();
            $save_name = 'project' . '-' . $request->input('project_name') . '.' . $fileData->extension();
            $url = asset('storage/' . $path . $save_name);

            $file = File::where('references_guid', $request->input('guid'))->first();
            if(isset($file)){
                $file->source_name = $source_name;
                $file->save_name = $save_name;
                $file->size = $fileSize;
                $file->path = $path;
                $file->url = $url;
                $file->updated_by = $request->user()->guid;

                if (Storage::disk('public')->exists($path . $save_name)) {
                    Storage::disk('public')->delete($path . $save_name);
                }

                $fileData->storeAs($path, $save_name, 'public');
                $file->save();
            }
            else{
    
                File::create([
                    'type' => 'project',
                    'source_name' => $source_name,
                    'save_name' => $save_name,
                    'path' => $path,
                    'size' => $fileSize,
                    'extension' => $fileData->extension(),
                    'references_guid' => $data->guid,
                    'url' => $url,
                    'created_by' => $request->user()->guid
                ]);
    
                $fileData->storeAs($path, $save_name, 'public');
            }

            $data->url_image = $url;
        }

        $data->save();

        return redirect()->route('project-list.view.data')->with('success', 'Updated data successfully');
    }

    public function destroy($guid){
        $data = Project::where('guid', $guid)->first();

        if(!$data){
            return redirect()->route('project-list.view.data')->with('errors', 'data not found');
        }

        $data->delete();

        return redirect()->route('project-list.view.data')->with('success', 'deleted data successfully');
    }
}
