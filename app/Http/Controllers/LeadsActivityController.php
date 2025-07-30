<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeadsActivity\EditLeadsActivityRequest;
use App\Http\Requests\LeadsActivity\IndexRequest;
use App\Http\Requests\LeadsActivity\InsertLeadsActivityRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\Lead;
use App\Models\LeadsActivity;
use App\Models\ParameterDetail;
use App\Models\User;
use Illuminate\Http\Request;

class LeadsActivityController extends Controller
{
    public function index(IndexRequest $request){
        $is_filter = false;
        $dataGroup = $request->input('group_by');
        $data = LeadsActivity::orderBy('start_date', 'asc')->with('type', 'status', 'leads')->orderBy('end_date', 'asc')->get();

        //FILTERING
        $type_filter = $request->input('type');
        if($type_filter){
            $is_filter = true;
            $data = $data->where('type_activity_id', $type_filter);
        }
        
        $status_filter = $request->input('status');
        if($status_filter){
            $is_filter = true;
            $data = $data->where('status_activity_id', $status_filter);
        }

        $pic_filter = $request->input('pic');
        if($pic_filter){
            $is_filter = true;
            $data = $data->where('pic_guid', $pic_filter);
        }

        $leads_filter = $request->input('leads');
        if($leads_filter){
            $is_filter = true;
            $data = $data->where('leads_guid', $leads_filter);
        }

        //GROUP BY
        if($dataGroup){
            if($dataGroup == 'type'){

                $data = $data->groupBy(function($item){
                    return $item->type_activity_id; 
                })->map(function($group) {
                        return [
                            'title-group' => $group->first()->type->value1,
                            'text-color' => $group->first()->type->value2,
                            'activity_list' => $group->values()
                        ];
                    })->values();
            }
            else if($dataGroup == 'leads_number'){
                $data = $data->groupBy(function($item){
                    return $item->leads_guid; 
                })->map(function($group) {
                        return [
                            'title-group' => $group->first()->leads->leads_number,
                            'text-color' => null,
                            'activity_list' => $group->values()
                        ];
                    })->values();
            }
            else if($dataGroup == 'pic'){
                $data = $data->groupBy(function($item){
                    return $item->pic_guid; 
                })->map(function($group) {
                        return [
                            'title-group' => $group->first()->pic->name,
                            'text-color' => null,
                            'activity_list' => $group->values()
                        ];
                    })->values();
            }
            else if($dataGroup == 'start_date'){
                $data = $data->groupBy(function($item){
                    return $item->start_date; 
                })->map(function($group, $item) {
                        return [
                            'title-group' => $item,
                            'text-color' => null,
                            'activity_list' => $group->values()
                        ];
                    })->values();
            }
            else if($dataGroup == 'end_date'){
                $data = $data->groupBy(function($item){
                    return $item->end_date; 
                })->map(function($group, $item) {
                        return [
                            'title-group' => $item,
                            'text-color' => null,
                            'activity_list' => $group->values()
                        ];
                    })->values();
            }
            else if($dataGroup == 'status'){

                $data = $data->groupBy(function($item){
                    return $item->status_activity_id; 
                })->map(function($group) {
                        return [
                            'title-group' => $group->first()->status->value1,
                            'text-color' => $group->first()->status->value2,
                            'activity_list' => $group->values()
                        ];
                    })->values();
            }
        }

        $status = ParameterDetail::where('parameter_master_id', config('constant.leads_activity_status_master'))->orderBy('order_number', 'asc')->get();
        $types = ParameterDetail::where('parameter_master_id', config('constant.leads_activity_type_master'))->orderBy('order_number', 'asc')->get();
        $leads = Lead::select('leads_number', 'guid')->get();
        $users = User::where('status_user_id', config('constant.employee_status_active'))->select('name', 'guid')->orderBy('name', 'asc')->get();

        return view('dashboard.marketing.activity.index', compact('data', 'dataGroup', 'status', 'types', 'leads', 'users', 'type_filter', 'status_filter', 'leads_filter', 'pic_filter', 'is_filter'));
    }

    public function dropDownData($guid){
        $data = LeadsActivity::where('leads_guid', $guid)->with('leads', 'status', 'type', 'pic')->orderBy('start_date', 'desc')->orderBy('end_date', 'desc')->get();

        return response()->json(['data' => $data]);
    }

    public function viewData($guid){

        $data = LeadsActivity::where('guid', $guid)->with('leads', 'status', 'type', 'pic')->first();
        return response()->json(['data' => $data]);
    }

    public function create(InsertLeadsActivityRequest $request)
    {
        $data = LeadsActivity::create([
                'leads_guid' => $request->input('leads_guid_activity'),
                'title' => $request->input('title'),
                'start_date' => $request->input('start_date_activity'),
                'end_date' => $request->input('end_date_activity'),
                'type_activity_id' => $request->input('type_activity'),
                'status_activity_id' => $request->input('status_activity'),
                'description' => $request->input('description_activity'),
                'pic_guid' => $request->input('pic_activity'),
                'created_by' => $request->user()->guid
            ]);
           
        return redirect()->route('leads-view-page', ['guid' => $data->leads_guid])->with('success', 'Created data successfully');
    }

    public function update(EditLeadsActivityRequest $request){
        $data = LeadsActivity::where('guid', $request->input('activity_guid'))->first();

        $data->title = $request->input('title_edit');
        $data->type_activity_id = $request->input('type_activity_edit');
        $data->status_activity_id = $request->input('status_activity_edit');
        $data->pic_guid = $request->input('pic_activity_edit');
        $data->start_date = $request->input('start_date_activity_edit');
        $data->end_date = $request->input('end_date_activity_edit');
        $data->description = $request->input('description_activity_edit');

        $data->updated_by = $request->user()->guid;
        $data->save();

        return redirect()->route('leads-view-page', ['guid' => $data->leads_guid])->with('success', 'Updated data successfully');
    }

    public function destroy($guid){
        $data = LeadsActivity::where('guid', $guid)->first();

        if(!$data){
            return redirect()->route('leads-view-page', ['guid' => $guid])->with('errors', 'data not found');
        }

        $data->delete();

        session()->flash('success', 'Deleted data successfully');
        return response()->json([
            'success' => true,
            'message' => 'Deleted data successfully'
        ]); 
    }
}
