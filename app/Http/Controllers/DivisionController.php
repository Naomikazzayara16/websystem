<?php

namespace App\Http\Controllers;

use App\Http\Requests\Division\EditDivisionRequest;
use App\Http\Requests\Division\InsertDivisionRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\Division;
use App\Models\ParameterMaster;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class DivisionController extends Controller
{
    public function index()
    {
        $data = ParameterMaster::all();
        return view('dashboard.configuration.masterdata.division.index', compact('data'));
    }

    public function getDataTable(SearchRequest $request)
    {
        $search = $request->input('search');

        $division = Division::with(['department', 'user', 'user.position'])->orderByRaw('CAST(SUBSTRING(code, 5) AS UNSIGNED)');

        if ($search) {
            $division = $division->whereRaw('LOWER(division_name) LIKE ?', ['%' . strtolower($search) . '%']);
        }

        $data = new DataTables;

        return $data::of($division)
            ->addIndexColumn()
            ->make(true);
    }

    public function listData($guid)
    {
        $division = Division::where('department_guid', $guid)->with(['department', 'user'])->get();

        return response()->json(['data' => $division]);
    }

    public function create(InsertDivisionRequest $request)
    {
        Division::create([
            'code' => $request->input('code'),
            'division_name' => $request->input('division_name'),
            'department_guid' => $request->input('department_guid'),
            'head_division_guid' => $request->input('head_division_guid'),
            'description' => $request->input('description'),
            'created_by' => $request->user()->guid
        ]);

        return redirect()->route('masterdata.division.view')->with('success', 'created data successfully');
    }

    public function viewEdit($guid)
    {
        $data = Division::where('guid', $guid)->with(['department', 'user'])->first();

        return response()->json(['data' => $data]);
    }

    public function update(EditDivisionRequest $request)
    {
        $data = Division::where('guid', $request->input('guid_division'))->first();

        if (!$data) {
            return redirect()->route('masterdata.division.view')->with('errors', 'data not found');
        }

        $data->code = $request->input('code_edit');
        $data->division_name = $request->input('division_name_edit');
        $data->head_division_guid = $request->input('head_division_guid_edit');
        $data->description = $request->input('description_edit');
        $data->department_guid = $request->input('department_guid_edit');

        $data->save();

        return redirect()->route('masterdata.division.view')->with('success', 'updated data successfully');
    }

    public function destroy($guid)
    {
        $data = Division::where('guid', $guid)->first();

        if (!$data) {
            return redirect()->route('masterdata.division.view')->with('errors', 'data not found');
        }

        $data->delete();

        return redirect()->route('masterdata.division.view')->with('success', 'deleted data successfully');
    }
}
