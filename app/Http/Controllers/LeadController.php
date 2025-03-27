<?php

namespace App\Http\Controllers;

use App\Http\Requests\Leads\EditLeadsRequest;
use App\Http\Requests\Leads\InsertLeadsRequest;
use App\Models\Lead;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class LeadController extends Controller
{
    public function index(){
        return view('dashboard.marketing.leads.index');
    }

    public function getDataTable(){
        $leads = Lead::with('leads_type', 'leads_status', 'leads_top', 'leads_category', 'leads_pic', 'leads_pic.position', 'network', 'company', 'client', 'office')->orderBy('created_at', 'desc');

        $data = new DataTables;

        return $data::of($leads)
            ->addIndexColumn()
            ->make(true);
    }

    public function create(InsertLeadsRequest $request)
    {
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
                'created_by' => $request->user()->guid
            ]);

        return redirect()->route('leads-list.view.data')->with('success', 'created data successfully');
    }

    public function listData(){

        $data = Lead::all();
       
        return response()->json(['data' => $data]);
    }

    public function viewData($guid){

        $data = Lead::where('guid', $guid)->with('leads_type', 'leads_status', 'leads_top', 'leads_category', 'leads_pic', 'network', 'company', 'client', 'office')->first();
       
        return response()->json(['data' => $data]);
    }

    public function edit($guid){

        $data = Lead::where('guid', $guid)->with('leads_type', 'leads_status', 'leads_top', 'leads_category', 'leads_pic', 'network', 'company', 'client', 'office')->first();
        return view('dashboard.marketing.leads.edit', compact('data', 'guid'));
    }

    public function update(EditLeadsRequest $request){
        $data = Lead::where('guid', $request->input('guid'))->first();

        $data->leads_number = $request->input('leads_number');
        $data->leads_name = $request->input('leads_name');
        $data->office_guid = $request->input('office_guid');
        $data->company_guid = $request->input('company_guid');
        $data->client_guid = $request->input('client_guid');
        $data->network_guid = $request->input('network_guid');
        $data->pic_guid = $request->input('pic_guid');
        $data->type_leads_id = $request->input('leads_type');
        $data->category_leads_id = $request->input('leads_category');
        $data->status_leads_id = $request->input('leads_status');
        $data->top_leads_id = $request->input('leads_top');
        $data->description = $request->input('description');
        $data->updated_by = $request->user()->guid;
        
        $data->save();

        return redirect()->route('leads-list.view.data')->with('success', 'Updated data successfully');
    }

    public function destroy($guid){
        $data = Lead::where('guid', $guid)->first();

        if(!$data){
            return redirect()->route('leads-list.view.data')->with('errors', 'data not found');
        }

        $data->delete();

        return redirect()->route('leads-list.view.data')->with('success', 'deleted data successfully');
    }
}
