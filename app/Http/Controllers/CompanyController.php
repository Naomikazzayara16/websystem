<?php

namespace App\Http\Controllers;

use App\Http\Requests\Company\EditCompanyRequest;
use App\Http\Requests\Company\InsertCompanyRequest;
use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Models\Client;
use App\Models\Company;
use App\Models\File;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class CompanyController extends Controller
{
    public function index()
    {
        $total = Company::count();

        $newThisMonth = Company::whereMonth('created_at', Carbon::now()->month)
                            ->whereYear('created_at', Carbon::now()->year)
                            ->count();

        $lastMonth = Company::whereMonth('created_at', Carbon::now()->subMonth()->month)
                            ->whereYear('created_at', Carbon::now()->subMonth()->year)
                            ->count();

        //DATA CHART PROVINCE
        $province = Company::with('province')
                        ->select('province_id', DB::raw('count(*) as total'))
                        ->groupBy('province_id')
                        ->get()
                        ->map(function ($item) {
                            return [
                                'label' => $item->province->region_name ?? '-',
                                'total' => $item->total,
                            ];
                        });
        $provinceLabels = $province->pluck('label');
        $provinceData = $province->pluck('total');
        //END

        //DATA COUNTRY PROVINCE
        $country = Company::with('country')
                        ->select('country_id', DB::raw('count(*) as total'))
                        ->groupBy('country_id')
                        ->get()
                        ->map(function ($item) {
                            return [
                                'label' => $item->country->region_name ?? '-',
                                'total' => $item->total,
                            ];
                        });
        $countryLabels = $country->pluck('label');
        $countryData = $country->pluck('total');
        //END

        //DATA CHART PROVINCE
        $city = Company::with('city')
                        ->select('city_id', DB::raw('count(*) as total'))
                        ->groupBy('city_id')
                        ->get()
                        ->map(function ($item) {
                            return [
                                'label' => $item->city->region_name ?? '-',
                                'total' => $item->total,
                            ];
                        });
        $cityLabels = $city->pluck('label');
        $cityData = $city->pluck('total');
        //END

        $region = Region::select('region_name', 'id', 'type')->get();

        return view('dashboard.marketing.company.index', compact('total', 'newThisMonth', 'lastMonth', 'provinceLabels', 'provinceData', 'cityLabels', 'cityData', 'countryLabels', 'countryData', 'region'));
    }

    public function getDataTable(SearchRequest $request)
    {
        $company = Company::with('city', 'country', 'province')->orderBy('created_at', 'desc');

        if($request->input('search')){
            $company = $company->whereRaw('LOWER(company_name) LIKE ?', ['%' . strtolower($request->input('search')) . '%']);
        }

         if ($request->input('country')) {
            $company = $company->where('country_id', $request->input('country'));
        }

        if ($request->input('province')) {
            $company = $company->where('province_id', $request->input('province'));
        }

        if ($request->input('city')) {
            $company = $company->where('city_id', $request->input('city'));
        }

        $data = new DataTables;

        return $data::of($company)
            ->addIndexColumn()
            ->make(true);
    }

    public function dropDownData()
    {
        $company = Company::all();

        return response()->json(['data' => $company]);
    }

    public function create(InsertCompanyRequest $request)
    {
        $data = Company::create([
            'code' => $request->input('code'),
            'company_name' => $request->input('company_name'),
            'institute' => $request->input('institute'),
            'address' => $request->input('address'),
            'country_id' => $request->input('country'),
            'province_id' => $request->input('province'),
            'city_id' => $request->input('city'),
            'phone_number' => $request->input('phone_number'),
            'email' => $request->input('email'),
            'url_website' => $request->input('url_website'),
            'npwp' => $request->input('npwp'),
            'created_by' => $request->user()->guid,
        ]);

        $fileData = $request->file('url_image');

        if ($fileData) {
            $fileSize = $fileData->getSize();

            $path = 'files/company/images/';
            $source_name = $fileData->hashName();
            $save_name = $data->guid . '.' . $fileData->extension();
            $url = asset('storage/' . $path . $save_name);

            File::create([
                'type' => 'company',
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
        }

         //SAVE DOCUMENT
         $document = $request->file('url_legal');
         if ($document) {
             $fileSize = $document->getSize();

             $path = 'files/company/document legal/';
             $source_name = $document->hashName();
             $save_name = 'Document-' . $data->company_name . '.' . $document->extension();
             $url = asset('storage/' . $path . $save_name);

             File::create([
                 'type' => 'company-legal',
                 'source_name' => $source_name,
                 'save_name' => $save_name,
                 'path' => $path,
                 'size' => $fileSize,
                 'extension' => $document->extension(),
                 'references_guid' => $data->guid,
                 'url' => $url,
                 'created_by' => $request->user()->guid
             ]);

             $document->storeAs($path, $save_name, 'public');

             $data->url_legal = $url;
        }
        $data->save();

        return redirect()->route('company-view-data')->with('success', 'Created data successfully');
    }

    public function viewData($guid)
    {
        $data = Company::with('city', 'country', 'province')->where('guid', $guid)->first();

        return response()->json(['data' => $data]);
    }

    public function update(EditCompanyRequest $request)
    {
        $data = Company::where('guid', $request->input('guid'))->first();

        $data->code = $request->input('code_edit');
        $data->company_name = $request->input('company_name_edit');
        $data->institute = $request->input('institute_edit');
        $data->address = $request->input('address_edit');
        $data->phone_number = $request->input('phone_number_edit');
        $data->email = $request->input('email_edit');
        $data->npwp = $request->input('npwp_edit');
        $data->city_id = $request->input('city_edit');
        $data->country_id = $request->input('country_edit');
        $data->province_id = $request->input('province_edit');
        $data->url_website = $request->input('url_website_edit');

        $fileData = $request->file('url_image_edit');

        if ($fileData) {
            $fileSize = $fileData->getSize();

            $path = 'files/company/images/';
            $source_name = $fileData->hashName();
            $save_name = 'Document-' . $data->company_name . '.' . $fileData->extension();
            $url = asset('storage/' . $path . $save_name);

            $file = File::where('references_guid', $request->input('guid'))->first();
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

                $path = 'files/company/images/';
                $source_name = $fileData->hashName();
                $save_name = $data->guid . '.' . $fileData->extension();
                $url = asset('storage/' . $path . $save_name);

                File::create([
                    'type' => 'company',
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

        //SAVE DOCUMENT
        $document = $request->file('url_legal_edit');
        if ($document) {
            $fileSize = $document->getSize();

            $path = 'files/company/document legal/';
            $source_name = $document->hashName();
            $save_name = 'Document-' . $data->company_name . '.' . $document->extension();
            $url_doc = asset('storage/' . $path . $save_name);

            $file = File::where('references_guid', $request->input('guid'))->where('type', 'company-legal')->first();

            if(isset($file)){
                $file->source_name = $source_name;
                $file->save_name = $save_name;
                $file->size = $fileSize;
                $file->path = $path;
                $file->url = $url_doc;
                $file->updated_by = $request->user()->guid;

                if (Storage::disk('public')->exists($path . $save_name)) {
                    Storage::disk('public')->delete($path . $save_name);
                }

                $document->storeAs($path, $save_name, 'public');
                $file->save();
                $data->url_legal = $url_doc;
            }
            else{
                File::create([
                    'type' => 'company-legal',
                    'source_name' => $source_name,
                    'save_name' => $save_name,
                    'path' => $path,
                    'size' => $fileSize,
                    'extension' => $document->extension(),
                    'references_guid' => $data->guid,
                    'url' => $url_doc,
                    'created_by' => $request->user()->guid
                ]);

                $document->storeAs($path, $save_name, 'public');

                $data->url_legal = $url_doc;
            }
       }


        $data->save();

        return redirect()->route('company-view-data')->with('success', 'Updated data successfully');
    }

    public function destroy($guid)
    {
        $data = Company::where('guid', $guid)->first();

        if (!$data) {
            return redirect()->route('company-view-data')->with('errors', 'data not found');
        }

        $data->delete();

        return redirect()->route('company-view-data')->with('success', 'deleted data successfully');
    }
}
