<?php

namespace App\Http\Controllers;

use App\Http\Requests\Office\EditOfficeRequest;
use App\Http\Requests\Office\InsertOfficeRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\File;
use App\Models\Office;
use App\Models\ParameterMaster;
use App\Models\Region;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class OfficeController extends Controller
{
    public function index()
    {
        $data = ParameterMaster::all();
        $region = Region::select('region_name', 'id', 'type')->get();
        return view('dashboard.configuration.masterdata.office.index', compact('data', 'region'));
    }

    public function dropDownData()
    {
        $data = Office::with('country', 'province', 'city')->get();

        return response()->json(['data' => $data]);
    }

    public function getDataTable(SearchRequest $request)
    {
        $search = $request->input('search');

        $office = Office::with('country', 'province', 'city')->orderBy('created_at', 'desc');

        if ($search) {
            $office = $office->whereRaw('LOWER(office_name) LIKE ?', ['%' . strtolower($search) . '%']);
        }
        
        $data = new DataTables;

        return $data::of($office)
            ->addIndexColumn()
            ->make(true);
    }

    public function create(InsertOfficeRequest $request)
    {
        $data = Office::create([
            'code' => $request->input('code'),
            'office_name' => $request->input('office_name'),
            'city_id' => $request->input('city'),
            'address' => $request->input('address'),
            'phone' => $request->input('phone'),
            'province_id' => $request->input('province'),
            'country_id' => $request->input('country'),
            'website' => $request->input('website'),
            'socmed1' => $request->input('socmed1'),
            'socmed2' => $request->input('socmed2'),
            'socmed3' => $request->input('socmed3'),
            'latitude' => $request->input('latitude'),
            'longitude' => $request->input('longitude'),
            'created_by' => $request->user()->guid
        ]);

        $fileData = $request->file('url_image');
        if ($fileData) {
            $fileSize = $fileData->getSize();

            $path = 'files/office/';
            $source_name = $fileData->hashName();
            $save_name = $data->guid . '.' . $fileData->extension();
            $url = asset('storage/' . $path . $save_name);

            File::create([
                'type' => 'office',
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

        return redirect()->route(route: 'office-view-data')->with('success', 'created data successfully');
    }

    public function viewData($guid)
    {
        $data = Office::where('guid', $guid)->with('city', 'province', 'country')->first();

        return response()->json(['data' => $data]);
    }

    public function update(EditOfficeRequest $request)
    {
        $data = Office::where('guid', $request->input('guid_edit'))->first();

        if (!$data) {
            return redirect()->route('office-view-data')->with('errors', 'data not found');
        }

        $data->office_name = $request->input('office_name_edit');
        $data->code = $request->input('code_edit');
        $data->address = $request->input('address_edit');
        $data->city_id = $request->input('city_edit');
        $data->province_id = $request->input('province_edit');
        $data->country_id = $request->input('country_edit');
        $data->phone = $request->input('phone_edit');
        $data->website = $request->input('website_edit');
        $data->socmed1 = $request->input('socmed1_edit');
        $data->socmed2 = $request->input('socmed2_edit');
        $data->socmed3 = $request->input('socmed3_edit');

        $fileData = $request->file('url_image_edit');
        if ($fileData) {
            $fileSize = $fileData->getSize();

            $path = 'files/office/';
            $source_name = $fileData->hashName();
            $save_name = $data->guid . '.' . $fileData->extension();
            $url = asset('storage/' . $path . $save_name);

            $file = File::where('references_guid', $request->input('guid_edit'))->first();
            if (isset($file)) {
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
            } else {
                $fileSize = $fileData->getSize();

                $path = 'files/office/';
                $source_name = $fileData->hashName();
                $save_name = $data->guid . '.' . $fileData->extension();
                $url = asset('storage/' . $path . $save_name);

                File::create([
                    'type' => 'office',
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

        return redirect()->route('office-view-data')->with('success', 'updated data successfully');
    }

    public function destroy($guid)
    {
        $data = Office::where('guid', $guid)->first();

        if (!$data) {
            return redirect()->route('office-view-data')->with('errors', 'data not found');
        }

        $data->delete();

        return redirect()->route('office-view-data')->with('success', 'deleted data successfully');
    }
}
