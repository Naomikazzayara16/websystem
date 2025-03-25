<?php

namespace App\Http\Controllers;

use App\Http\Requests\Company\EditCompanyRequest;
use App\Http\Requests\Company\InsertCompanyRequest;
use App\Models\Client;
use App\Models\Company;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class CompanyController extends Controller
{
    public function index()
    {
        return view('dashboard.marketing.company.index');
    }

    public function getDataTable()
    {
        $company = Company::with('city', 'country', 'province')->orderBy('created_at', 'desc');

        $data = new DataTables;

        return $data::of($company)
            ->addIndexColumn()
            ->make(true);
    }

    public function listData()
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
            'url_legal' => $request->input('url_legal'),
            'npwp' => $request->input('npwp'),
            'created_by' => $request->user()->guid,
        ]);

        $fileData = $request->file('url_image');

        if ($fileData) {
            $fileSize = $fileData->getSize();

            $path = 'files/company/';
            $source_name = $fileData->hashName();
            $save_name = 'company' . '-' . $request->input('company_name') . '.' . $fileData->extension();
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
             $save_name = 'Document Legal ' . '- ' . $request->input('company_name') . '.' . $document->extension();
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

        return redirect()->route('company-list.view.data')->with('success', 'Created data successfully');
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
        $data->url_legal = $request->input('url_legal_edit');

        $fileData = $request->file('url_image_edit');

        if ($fileData) {
            $fileSize = $fileData->getSize();

            $path = 'files/company/';
            $source_name = $fileData->hashName();
            $save_name = 'company' . '-' . $request->input('company_name_edit') . '.' . $fileData->extension();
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

                $path = 'files/company/';
                $source_name = $fileData->hashName();
                $save_name = 'company' . '-' . $request->input('company_name_edit') . '.' . $fileData->extension();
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
            $save_name = 'Document Legal ' . '- ' . $request->input('company_name_edit') . '.' . $document->extension();
            $url = asset('storage/' . $path . $save_name);

            $file = File::where('references_guid', $request->input('guid'))->where('type', 'company-legal')->first();

            if(isset($file)){
                $file->source_name = $source_name;
                $file->save_name = $save_name;
                $file->size = $fileSize;
                $file->path = $path;
                $file->url = $url;
                $file->updated_by = $request->user()->guid;

                if (Storage::disk('public')->exists($path . $save_name)) {
                    Storage::disk('public')->delete($path . $save_name);
                }

                $document->storeAs($path, $save_name, 'public');
                $file->save();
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
                    'url' => $url,
                    'created_by' => $request->user()->guid
                ]);

                $document->storeAs($path, $save_name, 'public');

                $data->url_legal = $url;
            }
       }


        $data->save();

        return redirect()->route('company-list.view.data')->with('success', 'Updated data successfully');
    }

    public function destroy($guid)
    {
        $data = Company::where('guid', $guid)->first();

        if (!$data) {
            return redirect()->route('company-list.view.data')->with('errors', 'data not found');
        }

        $data->delete();

        return redirect()->route('company-list.view.data')->with('success', 'deleted data successfully');
    }
}
