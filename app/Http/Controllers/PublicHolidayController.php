<?php

namespace App\Http\Controllers;

use App\Http\Requests\PublicHoliday\InsertPublicHolidayRequest;
use App\Http\Requests\PublicHoliday\EditPublicHolidayRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\PublicHoliday;
use App\Models\ParameterMaster;
use Yajra\DataTables\Facades\DataTables;

class PublicHolidayController extends Controller
{
    public function index()
    {
        $data = ParameterMaster::all();
        return view('dashboard.configuration.masterdata.public_holiday.index', compact('data'));
    }

    public function dropDownData()
    {
        $data = PublicHoliday::all();

        return response()->json(['data' => $data]);
    }

    public function getDataTable(SearchRequest $request)
    {
        $search = $request->input('search');

        $publicHoliday = PublicHoliday::orderBy('created_at', 'desc');

        if ($search) {
            $publicHoliday = $publicHoliday->whereRaw('LOWER(event) LIKE ?', ['%' . strtolower($search) . '%']);
        }

        $data = new DataTables;

        return $data::of($publicHoliday)
            ->addIndexColumn()
            ->make(true);
    }

    public function create(InsertPublicHolidayRequest $request)
    {
        $data = PublicHoliday::create([
            'date' => $request->input('date'),
            'event' => $request->input('event'),
            'created_by' => $request->user()->guid
        ]);

        return redirect()->route('public-holiday-view-data')->with('success', 'created data successfully');
    }

    public function viewData($guid)
    {
        $data = PublicHoliday::where('guid', $guid)->first();

        return response()->json(['data' => $data]);
    }

    public function update(EditPublicHolidayRequest $request)
    {
        $data = PublicHoliday::where('guid', $request->input('guid_edit'))->first();

        if (!$data) {
            return redirect()->route('public-holiday-view-data')->with('errors', 'data not found');
        }

        $data->date = $request->input('date_edit');
        $data->event = $request->input('event_edit');
        $data->updated_by = $request->user()->guid;

        $data->save();

        return redirect()->route('public-holiday-view-data')->with('success', 'updated data successfully');
    }

    public function destroy($guid)
    {
        $data = PublicHoliday::where('guid', $guid)->first();

        if (!$data) {
            return redirect()->route('public-holiday-view-data')->with('errors', 'data not found');
        }

        $data->delete();

        return redirect()->route('public-holiday-view-data')->with('success', 'deleted data successfully');
    }
}