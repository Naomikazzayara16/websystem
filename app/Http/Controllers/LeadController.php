<?php

namespace App\Http\Controllers;

use App\Http\Requests\Leads\EditDetailLeadsRequest;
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

        //DATA CHART CATEGORY
        $leads_category = ParameterDetail::where('parameter_master_id', config('constant.leads_category_master'))->withCount('leads_category')->get();

        $categoryLabels = $leads_category->pluck('value1');
        $categoryData = $leads_category->pluck('leads_category_count');
        $categoryColors = $leads_category->map(function ($item) {
                            return $item->value3 ?: sprintf('#%06X', mt_rand(0, 0xFFFFFF));
                        });
        //END
        
        //DATA CHART STATUS
        $leads_status = ParameterDetail::where('parameter_master_id', config('constant.leads_status_master'))->withCount('leads_status')->get();

        $statusLabels = $leads_status->pluck('value1');
        $statusData = $leads_status->pluck('leads_status_count');
        $statusColors = $leads_status->map(function ($item) {
                            return $item->value3 ?: sprintf('#%06X', mt_rand(0, 0xFFFFFF));
                        });
        //END

        //DATA FOR DROPDOWN
        $categories = ParameterDetail::where('parameter_master_id', config('constant.leads_category_master'))->orderBy('order_number', 'asc')->get();
        $status = ParameterDetail::where('parameter_master_id', config('constant.leads_status_master'))->orderBy('order_number', 'asc')->get();
        $leads = Lead::select('leads_name', 'guid')->get();
        $offices = Office::select('office_name', 'guid')->get();
        $companies = Company::select('company_name', 'guid')->get();
        $clients = Client::with('company')->select('client_name', 'guid', 'company_guid', 'email')->get();
        $users = User::where('status_user_id', config('constant.employee_status_active'))->select('name', 'guid')->orderBy('name', 'asc')->get();
        $networks = Network::select('network_name', 'guid')->orderBy('network_name', 'asc')->get();
        //END

        return view('dashboard.marketing.leads.index', compact('total', 'summaryOffices', 'categoryLabels', 'categoryData', 'categoryColors', 'statusLabels', 'statusData', 'statusColors', 'categories', 'status', 'offices', 'companies', 'clients', 'users', 'networks'));
    }

    public function getDataTable(SearchRequest $request)
    {
        $leads = Lead::with('status','category', 'pic', 'pic.position', 'network', 'company', 'client', 'office')->orderBy('created_at', 'desc');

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
            'category_leads_id' => $request->input('leads_category'),
            'status_leads_id' => $request->input('leads_status'),
            'office_guid' => $request->input('office_guid'),
            'company_guid' => $request->input('company_guid'),
            'client_guid' => $request->input('client_guid'),
            'description' => $request->input('description'),
            'network_guid' => $request->input('network_guid'),
            'pic_guid' => $request->input('pic_guid'),
            'price' => $price,
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'deal_date' => $request->input('deal_date'),
            'created_by' => $request->user()->guid
        ]);

        return redirect()->route('leads-view-data')->with('success', 'Created data successfully');
    }

    public function dropDownData()
    {

        $data = Lead::all();

        return response()->json(['data' => $data]);
    }

    public function viewData($guid)
    {

        $data = Lead::where('guid', $guid)->with('status', 'category', 'pic', 'network', 'company', 'client', 'office')->first();

        return response()->json(['data' => $data]);
    }

    public function viewPage($guid){
        $data = Lead::where('guid', $guid)->with('status', 'category', 'pic', 'network', 'company', 'client', 'office')->first();
        $clients = Client::with('company')->select('client_name', 'guid', 'company_guid')->get();
        $offices = Office::select('office_name', 'guid')->get();
        $companies = Company::select('company_name', 'guid')->get();
        $networks = Network::select('network_name', 'guid')->get();
        $statusActivity = ParameterDetail::where('parameter_master_id', config('constant.leads_activity_status_master'))->orderBy('order_number', 'asc')->get();
        $status = ParameterDetail::where('parameter_master_id', config('constant.leads_status_master'))->orderBy('order_number', 'asc')->get();
        $categories = ParameterDetail::where('parameter_master_id', config('constant.leads_category_master'))->orderBy('order_number', 'asc')->get();
        $users = User::where('status_user_id', config('constant.employee_status_active'))->select('name', 'guid')->orderBy('name', 'asc')->get();
        $types = ParameterDetail::where('parameter_master_id', config('constant.leads_activity_type_master'))->orderBy('order_number', 'asc')->get();
        $notes = LeadsNote::where('leads_guid', $guid)->with('creator', 'status')->orderBy('created_at', 'desc')->get();
        $typeDocument = ParameterDetail::where('parameter_master_id', config('constant.leads_document_type_master'))->orderBy('order_number', 'asc')->get();
        $statusNotes = ParameterDetail::where('parameter_master_id', config('constant.leads_notes_status_master'))->orderBy('order_number', 'asc')->get();

       if(session('section') == null || session('section') == 'activity'){
         session()->flash('section', 'activity');
       }
       
        return view('dashboard.marketing.leads.detail', compact('data', 'status',  'statusActivity', 'users', 'types', 'notes', 'categories', 'typeDocument', 'statusNotes', 'clients', 'networks', 'companies', 'offices'));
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
        $data->category_leads_id = $request->input('leads_category_edit');
        $data->status_leads_id = $request->input('leads_status_edit');
        $data->description = $request->input('description_edit');
        $data->price = $price;
        $data->start_date = $request->input('start_date_edit');
        $data->end_date = $request->input('end_date_edit');
        $data->deal_date = $request->input('deal_date_edit');
        $data->updated_by = $request->user()->guid;

        $data->save();

        return redirect()->route('leads-view-data')->with('success', 'Updated data successfully');
    }

    public function updateDetail(EditDetailLeadsRequest $request){

        $data = Lead::where('guid', $request->input('guid'))->first();

        $data->status_leads_id = $request->input('leads_status') ?? $data->status_leads_id;
        $data->category_leads_id = $request->input('leads_category') ?? $data->category_leads_id;
        $data->client_guid = $request->input('client_guid') ?? $data->client_guid;
        $data->pic_guid = $request->input('pic_guid') ?? $data->pic_guid;
        $data->network_guid = $request->input('network_guid') ?? $data->network_guid;
        $data->office_guid = $request->input('office_guid') ?? $data->office_guid;
        $data->company_guid = $request->input('company_guid') ?? $data->company_guid;
        $data->start_date = $request->input('start_date') ?? $data->start_date;
        $data->end_date = $request->input('end_date') ?? $data->end_date;
        $data->deal_date = $request->input('deal_date') ?? $data->deal_date;
        $data->description = $request->input('description') ?? $data->description;


        $data->updated_by = $request->user()->guid;
        $data->save();

        return redirect()->route('leads-view-page', ['guid' => $data->guid])->with('success', 'Updated data successfully');
    }

    public function destroy($guid)
    {
        $data = Lead::where('guid', $guid)->first();

        if (!$data) {
            return redirect()->route('leads-view-data')->with('errors', 'data not found');
        }

        if($data->activity){
            $data->activity()->delete();
        }

        if($data->document){
            $data->document()->delete();
        }
        
        if($data->notes){
            $data->notes()->delete();
        }
        
        $data->delete();

        return redirect()->route('leads-view-data')->with('success', 'Deleted data successfully');
    }
}
