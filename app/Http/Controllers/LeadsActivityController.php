<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeadsActivity\EditLeadsActivityRequest;
use App\Http\Requests\LeadsActivity\InsertLeadsActivityRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\LeadsActivity;
use Illuminate\Http\Request;

class LeadsActivityController extends Controller
{
    public function dropDownData(SearchRequest $request){
        $data = LeadsActivity::where('leads_guid', $request->input('guid'))->with('leads', 'status', 'job', 'pic');

        if ($request->input('pic')) {
            $data = $data->where('pic_guid', $request->input('pic'));
        }

        if ($request->input('job')) {
            $data = $data->where('job_activity_id', $request->input('job'));
        }

        if ($request->input('status')) {
            $data = $data->where('status_activity_id', $request->input('status'));
        }

        return response()->json(['data' => $data->get()]);
    }

    public function viewData($guid){

        $data = LeadsActivity::where('guid', $guid)->with('leads', 'status', 'job', 'pic')->first();
        return response()->json(['data' => $data]);
    }

    public function create(InsertLeadsActivityRequest $request)
    {
        $data = LeadsActivity::create([
                'leads_guid' => $request->input('leads_guid_activity'),
                'title' => $request->input('title'),
                'start_date' => $request->input('start_date_activity'),
                'end_date' => $request->input('end_date_activity'),
                'job_activity_id' => $request->input('job_activity'),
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
        $data->job_activity_id = $request->input('job_activity_edit');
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
