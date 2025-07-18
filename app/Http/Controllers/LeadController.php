<?php

namespace App\Http\Controllers;

use App\Http\Requests\Leads\EditLeadsRequest;
use App\Http\Requests\Leads\InsertLeadsRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\Client;
use App\Models\Company;
use App\Models\Lead;
use App\Models\LeadsActivity;
use App\Models\LeadsNote;
use App\Models\Network;
use App\Models\Office;
use App\Models\ParameterDetail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class LeadController extends Controller
{
    public function index()
    {
        $total = Lead::count();

        //LEADS SETIAP OFFICE
        $summaryOffices = Office::all();

        $leadCounts = Lead::select('office_guid', DB::raw('count(*) as total'))
            ->groupBy('office_guid')
            ->pluck('total', 'office_guid');
        $summaryOffices = $summaryOffices->map(function ($office) use ($leadCounts) {
            $office->total_leads = $leadCounts[$office->guid] ?? 0;
            return $office;
        });
        //END

        //DATA CHART TYPE
        $leads_type = ParameterDetail::where('parameter_master_id', config('constant.project_type_master'))->withCount('leads_type')->get();

        $typeLabels = $leads_type->pluck('value1');
        $typeData = $leads_type->pluck('leads_type_count');
        //END

        //DATA CHART CATEGORY
        $leads_category = ParameterDetail::where('parameter_master_id', config('constant.project_category_master'))->withCount('leads_category')->get();

        $categoryLabels = $leads_category->pluck('value1');
        $categoryData = $leads_category->pluck('leads_category_count');
        //END
        
        //DATA CHART STATUS
        $leads_status = ParameterDetail::where('parameter_master_id', config('constant.leads_status_master'))->withCount('leads_status')->get();

        $statusLabels = $leads_status->pluck('value1');
        $statusData = $leads_status->pluck('leads_status_count');
        //END

        //DATA FOR DROPDOWN
        $types = ParameterDetail::where('parameter_master_id', config('constant.project_type_master'))->orderBy('order_number', 'asc')->get();
        $categories = ParameterDetail::where('parameter_master_id', config('constant.project_category_master'))->orderBy('order_number', 'asc')->get();
        $status = ParameterDetail::where('parameter_master_id', config('constant.leads_status_master'))->orderBy('order_number', 'asc')->get();
        $tops = ParameterDetail::where('parameter_master_id', config('constant.project_top_master'))->orderBy('order_number', 'asc')->get();
        $leads = Lead::select('leads_name', 'guid')->get();
        $offices = Office::select('office_name', 'guid')->get();
        $companies = Company::select('company_name', 'guid')->get();
        $clients = Client::with('company')->select('client_name', 'guid', 'company_guid', 'email')->get();
        $users = User::where('status_user_id', config('constant.employee_status_active'))->select('name', 'guid')->orderBy('name', 'asc')->get();
        $networks = Network::select('network_name', 'guid')->orderBy('network_name', 'asc')->get();
        //END

        return view('dashboard.marketing.leads.index', compact('total', 'summaryOffices', 'typeLabels', 'typeData', 'categoryLabels', 'categoryData', 'statusLabels', 'statusData', 'types', 'categories', 'status', 'offices', 'companies', 'clients', 'users', 'tops', 'networks'));
    }

    public function getDataTable(SearchRequest $request)
    {
        $leads = Lead::with('type', 'status', 'top', 'category', 'pic', 'pic.position', 'network', 'company', 'client', 'office', 'sender')->orderBy('created_at', 'desc');

        if ($request->input('search')) {
            $leads = $leads->whereRaw('LOWER(leads_name) LIKE ?', ['%' . strtolower($request->input('search')) . '%']);
        }

        if ($request->input('pic')) {
            $leads = $leads->where('pic_guid', $request->input('pic'));
        }

        if ($request->input('client')) {
            $leads = $leads->where('client_guid', $request->input('client'));
        }

        if ($request->input('office')) {
            $leads = $leads->where('office_guid', $request->input('office'));
        }

        if ($request->input('status')) {
            $leads = $leads->where('status_leads_id', $request->input('status'));
        }

        if ($request->input('type')) {
            $leads = $leads->where('type_leads_id', $request->input('type'));
        }

        if ($request->input('category')) {
            $leads = $leads->where('category_leads_id', $request->input('category'));
        }

        $data = new DataTables;

        return $data::of($leads)
            ->addIndexColumn()
            ->make(true);
    }

    public function create(InsertLeadsRequest $request)
    {
        $price = str_replace('.', '', $request->input('price'));
        $price = str_replace(',', '.', $price);

        $data = Lead::create([
            'leads_number' => $request->input('leads_number'),
            'leads_name' => $request->input('leads_name'),
            'type_leads_id' => $request->input('leads_type'),
            'category_leads_id' => $request->input('leads_category'),
            'status_leads_id' => $request->input('leads_status'),
            'top_leads_id' => $request->input('leads_top'),
            'office_guid' => $request->input('office_guid'),
            'company_guid' => $request->input('company_guid'),
            'client_guid' => $request->input('client_guid'),
            'description' => $request->input('description'),
            'network_guid' => $request->input('network_guid'),
            'pic_guid' => $request->input('pic_guid'),
            'client_email' => $request->input('client_email'),
            'price' => $price,
            'quotation_number' => $request->input('quotation_number'),
            'sender_guid' => $request->input('sender_guid'),
            'quotation_publish' => $request->input('quotation_publish'),
            'portofolio_publish' => $request->input('portofolio_publish'),
            'created_by' => $request->user()->guid
        ]);

        return redirect()->route('leads-view-data')->with('success', 'created data successfully');
    }

    public function dropDownData()
    {

        $data = Lead::all();

        return response()->json(['data' => $data]);
    }

    public function viewData($guid)
    {

        $data = Lead::where('guid', $guid)->with('type', 'status', 'top', 'category', 'pic', 'network', 'company', 'client', 'office', 'sender')->first();

        return response()->json(['data' => $data]);
    }

    public function viewPage($guid){
        $data = Lead::where('guid', $guid)->with('type', 'status', 'top', 'category', 'pic', 'network', 'company', 'client', 'office', 'sender')->first();
        $statusActivity = ParameterDetail::where('parameter_master_id', config('constant.leads_activity_status_master'))->orderBy('order_number', 'asc')->get();
        $status = ParameterDetail::where('parameter_master_id', config('constant.leads_status_master'))->orderBy('order_number', 'asc')->get();
        $categories = ParameterDetail::where('parameter_master_id', config('constant.project_activity_master'))->orderBy('order_number', 'asc')->get();
        $users = User::where('status_user_id', config('constant.employee_status_active'))->select('name', 'guid')->orderBy('name', 'asc')->get();
        $jobs = ParameterDetail::where('parameter_master_id', config('constant.leads_activity_job_master'))->orderBy('order_number', 'asc')->get();
        $notes = LeadsNote::where('leads_guid', $guid)->with('creator')->orderBy('created_at', 'desc')->get();

       if(session('section') == null || session('section') == 'activity'){
         session()->flash('section', 'activity');
       }
       
        return view('dashboard.marketing.leads.detail', compact('data', 'status',  'statusActivity', 'users', 'jobs', 'notes', 'categories'));
    }

    public function update(EditLeadsRequest $request)
    {
        $price = str_replace('.', '', $request->input('price_edit'));
        $price = str_replace(',', '.', $price);

        $data = Lead::where('guid', $request->input('guid'))->first();

        $data->leads_number = $request->input('leads_number_edit');
        $data->leads_name = $request->input('leads_name_edit');
        $data->office_guid = $request->input('office_guid_edit');
        $data->company_guid = $request->input('company_guid_edit');
        $data->client_guid = $request->input('client_guid_edit');
        $data->network_guid = $request->input('network_guid_edit');
        $data->pic_guid = $request->input('pic_guid_edit');
        $data->type_leads_id = $request->input('leads_type_edit');
        $data->category_leads_id = $request->input('leads_category_edit');
        $data->status_leads_id = $request->input('leads_status_edit');
        $data->top_leads_id = $request->input('leads_top_edit');
        $data->description = $request->input('description_edit');
        $data->client_email = $request->input('client_email_edit');
        $data->price = $price;
        $data->quotation_number = $request->input('quotation_number_edit');
        $data->sender_guid = $request->input('sender_guid_edit');
        $data->quotation_publish = $request->input('quotation_publish_edit');
        $data->portofolio_publish = $request->input('portofolio_publish_edit');
        $data->updated_by = $request->user()->guid;

        $data->save();

        return redirect()->route('leads-view-data')->with('success', 'Updated data successfully');
    }

    public function destroy($guid)
    {
        $data = Lead::where('guid', $guid)->first();

        if (!$data) {
            return redirect()->route('leads-view-data')->with('errors', 'data not found');
        }

        $data->delete();

        return redirect()->route('leads-view-data')->with('success', 'deleted data successfully');
    }
}
