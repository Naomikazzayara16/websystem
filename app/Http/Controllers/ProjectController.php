<?php

namespace App\Http\Controllers;

use App\Http\Requests\Project\EditDetailProjectRequest;
use App\Http\Requests\Project\EditProjectRequest;
use App\Http\Requests\Project\InsertProjectRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\Client;
use App\Models\Company;
use App\Models\File;
use App\Models\Lead;
use App\Models\Office;
use App\Models\ParameterDetail;
use App\Models\Project;
use App\Models\ProjectActivity;
use App\Models\User;
use App\Models\Board;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class ProjectController extends Controller
{
    public function index(){
        $services = ParameterDetail::where('parameter_master_id', config('constant.project_service_master'))->orderBy('order_number', 'asc')->get();
        $integrations = ParameterDetail::where('parameter_master_id', config('constant.project_integration_master'))->orderBy('order_number', 'asc')->get();
        $types = ParameterDetail::where('parameter_master_id', config('constant.project_type_master'))->orderBy('order_number', 'asc')->get();
        $categories = ParameterDetail::where('parameter_master_id', config('constant.project_category_master'))->orderBy('order_number', 'asc')->get();
        $status = ParameterDetail::where('parameter_master_id', config('constant.project_status_master'))->orderBy('order_number', 'asc')->get();
        $tops = ParameterDetail::where('parameter_master_id', config('constant.project_top_master'))->orderBy('order_number', 'asc')->get();
        $jobs = ParameterDetail::where('parameter_master_id', config('constant.project_job_master'))->orderBy('order_number', 'asc')->get();
        $leads = Lead::select('leads_name', 'guid')->get();
        $offices = Office::select('office_name', 'guid')->get();
        $companies = Company::select('company_name', 'guid')->get();
        $clients = Client::with('company')->select('client_name', 'guid', 'company_guid')->get();
        $users = User::where('status_user_id', config('constant.employee_status_active'))->select('name', 'guid')->orderBy('name', 'asc')->get();

        return view('dashboard.project.index', compact('services', 'integrations', 'leads', 'types', 'categories', 'status', 'tops', 'offices', 'companies', 'clients', 'users', 'jobs'));
    }

    public function getDataTable(SearchRequest $request){
        $project = Project::with('project_type', 'project_status', 'project_top', 'project_category', 'project_pic', 'project_pic.position', 'project_commercial', 'project_commercial.position', 'company', 'client', 'office', 'project_pm', 'project_pm.position')->orderBy('created_at', 'desc');


        if ($request->input('search')) {
            $project = $project->whereRaw('LOWER(project_name) LIKE ?', ['%' . strtolower($request->input('search')) . '%']);
        }

        if ($request->input('pm')) {
            $project = $project->where('pm_guid', $request->input('pm'));
        }

        if ($request->input('client')) {
            $project = $project->where('client_guid', $request->input('client'));
        }

        if ($request->input('office')) {
            $project = $project->where('office_guid', $request->input('office'));
        }

        if ($request->input('status')) {
            $project = $project->where('status_project_id', $request->input('status'));
        }

        if ($request->input('type')) {
            $project = $project->where('type_project_id', $request->input('type'));
        }

        if ($request->input('category')) {
            $project = $project->where('category_project_id', $request->input('category'));
        }
        
        $data = new DataTables;

        return $data::of($project)
            ->addIndexColumn()
            ->make(true);
    }

    public function viewData($guid){

        $data = Project::where('guid', $guid)->with('project_type', 'project_status', 'project_top', 'project_category', 'project_pic', 'project_commercial', 'company', 'client', 'office', 'project_pm', 'project_service', 'project_member', 'project_integration')->first();
        return response()->json(['data' => $data]);
    }

    public function viewPage($guid){
        $data = Project::where('guid', $guid)->with('project_type', 'project_status', 'project_top', 'project_category', 'project_pic', 'project_commercial', 'company', 'client', 'office', 'project_pm', 'project_service', 'project_member', 'project_integration')->first();
        $status = ParameterDetail::where('parameter_master_id', config('constant.project_status_master'))->orderBy('order_number', 'asc')->get();
        $clients = Client::with('company')->select('client_name', 'guid', 'company_guid')->get();
        $users = User::where('status_user_id', config('constant.employee_status_active'))->select('name', 'guid')->orderBy('name', 'asc')->get();
        $types = ParameterDetail::where('parameter_master_id', config('constant.project_type_master'))->orderBy('order_number', 'asc')->get();
        $services = ParameterDetail::where('parameter_master_id', config('constant.project_service_master'))->orderBy('order_number', 'asc')->get();
        $integrations = ParameterDetail::where('parameter_master_id', config('constant.project_integration_master'))->orderBy('order_number', 'asc')->get();
        $jobs = ParameterDetail::where('parameter_master_id', config('constant.project_job_master'))->orderBy('order_number', 'asc')->get();
        $type_activities = ParameterDetail::where('parameter_master_id', config('constant.project_activity_type_master'))->orderBy('order_number', 'asc')->get();
        $activities = ProjectActivity::where('project_guid', $guid)->with('type')->get();

       if(session('section') == null || session('section') == 'activity'){
         session()->flash('section', 'activity');
       }
        return view('dashboard.project.detail', compact('data', 'status', 'clients', 'users', 'types', 'type_activities', 'activities', 'jobs', 'integrations', 'services'));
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
                'description' => $request->input('description'),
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

            Board::create([
                'name' => $data->project_name . ' Board',
                'project_guid' => $data->guid
            ]);

        return redirect()->route('project-view-data')->with('success', 'created data successfully');
    }

    public function update(EditProjectRequest $request){

        $data = Project::where('guid', $request->input('guid'))->first();

        $data->project_number = $request->input('project_number_edit');
        $data->leads_guid = $request->input('leads_guid_edit');
        $data->project_name = $request->input('project_name_edit');
        $data->office_guid = $request->input('office_guid_edit');
        $data->company_guid = $request->input('company_guid_edit');
        $data->client_guid = $request->input('client_guid_edit');
        $data->commercial_guid = $request->input('commercial_guid_edit');
        $data->pic_guid = $request->input('pic_guid_edit');
        $data->pm_guid = $request->input('pm_guid_edit');
        $data->type_project_id = $request->input('project_type_edit');
        $data->category_project_id = $request->input('project_category_edit');
        $data->status_project_id = $request->input('project_status_edit');
        $data->top_project_id = $request->input('project_top_edit');
        $data->start_date = $request->input('start_date_edit');
        $data->due_date = $request->input('due_date_edit');
        $data->end_date = $request->input('end_date_edit');
        $data->progress = $request->input('progress') / 100;
        $data->description = $request->input('description_edit');

        $fileData = $request->file('url_image_edit');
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

        $data->updated_by = $request->user()->guid;
        $data->save();

        return redirect()->route('project-view-data')->with('success', 'Updated data successfully');
    }

    public function updateDetail(EditDetailProjectRequest $request){

        $data = Project::where('guid', $request->input('guid'))->first();

        $data->status_project_id = $request->input('project_status') ?? $data->status_project_id;
        $data->type_project_id = $request->input('project_type') ?? $data->type_project_id;
        $data->description = $request->input('description') ?? $data->description;
        $data->client_guid = $request->input('client_guid') ?? $data->client_guid;
        $data->pic_guid = $request->input('pic_guid') ?? $data->pic_guid;
        $data->commercial_guid = $request->input('commercial_guid') ?? $data->commercial_guid;
        $data->pm_guid = $request->input('pm_guid') ?? $data->pm_guid;
        $data->start_date = $request->input('start_date') ?? $data->start_date;
        $data->due_date = $request->input('due_date') ?? $data->due_date;


        $data->updated_by = $request->user()->guid;
        $data->save();

        return redirect()->route('project-view-page', ['guid' => $data->guid])->with('success', 'Updated data successfully');
    }

    public function destroy($guid){
        $data = Project::where('guid', $guid)->first();

        if(!$data){
            return redirect()->route('project-view-data')->with('errors', 'data not found');
        }

        $data->delete();

        return redirect()->route('project-view-data')->with('success', 'deleted data successfully');
    }
}
