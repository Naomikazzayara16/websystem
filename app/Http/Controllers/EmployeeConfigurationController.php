<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeConfiguration\InsertEmployeeConfigurationRequest;
use App\Http\Requests\EmployeeConfiguration\EditEmployeeConfigurationRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\EmployeeConfiguration;
use App\Models\ParameterMaster;
use App\Models\ParameterDetail;
use Yajra\DataTables\Facades\DataTables;

class EmployeeConfigurationController extends Controller
{
    public function index()
    {
        $data = ParameterMaster::all();

        $types = ParameterDetail::where('parameter_master_id', config('constant.employee_configuration_type'))
        ->select('id', 'value1')
        ->orderBy('order_number', 'asc')
        ->get();
        //dd($types);
        return view('dashboard.configuration.masterdata.employee_configuration.index', compact(
            'data',
            'types'
        ));
    }

    public function dropDownData()
    {
        $data = EmployeeConfiguration::with('type')->get();

        return response()->json(['data' => $data]);
    }

    public function getDataTable(SearchRequest $request)
    {
        $search = $request->input('search');

        $employeeConfiguration = EmployeeConfiguration::with('type')
                        ->orderBy('created_at', 'desc');

        if ($search) {
            $employeeConfiguration = $employeeConfiguration->whereRaw('LOWER(type) LIKE ?', ['%' . strtolower($search) . '%'])
                ->orWhereRaw('LOWER(value1) LIKE ?', ['%' . strtolower($search) . '%']);
        }

        $data = new DataTables;

        return $data::of($employeeConfiguration)
            ->addIndexColumn()
            ->make(true);
    }

    public function create(InsertEmployeeConfigurationRequest $request)
    {
        $data = EmployeeConfiguration::create([
            'type' => $request->input('type'),
            'value1' => $request->input('value1'),
            'value2' => $request->input('value2'),
            'description' => $request->input('description'),
        ]);

        return redirect()->route('employee-configuration-view-data')->with('success', 'Created data successfully');
    }

    public function viewData($guid)
    {
        $data = EmployeeConfiguration::where('guid', $guid)->first();

        return response()->json(['data' => $data]);
    }

    public function update(EditEmployeeConfigurationRequest $request)
    {
        $data = EmployeeConfiguration::where('guid', $request->input('guid_edit'))->first();

        if (!$data) {
            return redirect()->route('employee-configuration-view-data')->with('errors', 'Data not found');
        }

        $data->type = $request->input('type_edit');
        $data->value1 = $request->input('value1_edit');
        $data->value2 = $request->input('value2_edit');
        $data->description = $request->input('description_edit');

        $data->save();

        return redirect()->route('employee-configuration-view-data')->with('success', 'Updated data successfully');
    }

    public function destroy($guid)
    {
        $data = EmployeeConfiguration::where('guid', $guid)->first();

        if (!$data) {
            return redirect()->route('employee-configuration-view-data')->with('errors', 'Data not found');
        }

        $data->delete();

        return redirect()->route('employee-configuration-view-data')->with('success', 'Deleted data successfully');
    }
}