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
        return view('dashboard.project.company.index');
    }

    public function getDataTable()
    {
        $company = Company::with('client')->orderBy('created_at', 'desc');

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
        DB::beginTransaction();

        try {
            $data = Company::create([
                'code' => $request->input('code'),
                'company_name' => $request->input('company_name'),
                'institute' => $request->input('institute'),
                'address' => $request->input('address'),
                'phone_number' => $request->input('phone_number'),
                'email' => $request->input('email'),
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
                $data->save();
            }

            if ($request->has('clients')) {
                $clients = json_decode($request->input('clients'), true);
                foreach ($clients as $item) {
                    Client::create([
                        'code' => $item['code'],
                        'client_name' => $item['client_name'],
                        'company_guid' => $data->guid,
                        'email' => $item['email'],
                        'phone_number' => !empty($item['phone_number']) || $item['phone_number'] != null ? $item['phone_number'] : null,
                        'created_at' => $request->user()->guid
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Created data successfully'
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 422);
        }
    }

    public function viewData($guid)
    {
        $data = Company::with('client')->where('guid', $guid)->first();

        return response()->json(['data' => $data]);
    }

    public function update(EditCompanyRequest $request)
    {
        try {
            $data = Company::where('guid', $request->input('guid'))->first();

            $data->code = $request->input('code');
            $data->company_name = $request->input('company_name');
            $data->institute = $request->input('institute');
            $data->address = $request->input('address');
            $data->phone_number = $request->input('phone_number');
            $data->email = $request->input('email');

            $fileData = $request->file('url_image');

            if ($fileData) {
                $fileSize = $fileData->getSize();

                $path = 'files/company/';
                $source_name = $fileData->hashName();
                $save_name = 'company' . '-' . $request->input('company_name') . '.' . $fileData->extension();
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
                }

                $data->url_image = $url;
            }

            if ($request->has('clients')) {
                $clients = json_decode($request->input('clients'), true);
                $clientIdsFromRequest = array_column($clients, 'guid');
                $existingClientIds = DB::table('clients')->where('company_guid', $data->guid)->pluck('guid')->toArray();

                $clientsToDelete = array_diff($existingClientIds, $clientIdsFromRequest);

                if (!empty($clientsToDelete)) {
                    DB::table('clients')->whereIn('guid', $clientsToDelete)->delete();
                }

                foreach ($clients as $item) {
                    if (!empty($item['guid'])) {
                        $client = Client::where('guid', $item['guid'])->first();
                        $client->code = $item['code'];
                        $client->company_guid =  $data->guid;
                        $client->client_name = $item['client_name'];
                        $client->phone_number = !empty($item['phone_number']) || $item['phone_number'] != null ? $item['phone_number'] : null;
                        $client->email = $item['email'];
                        $client->updated_by = $request->user()->guid;

                        $client->save();
                    } else {
                        Client::create([
                            'code' => $item['code'],
                            'company_guid' => $data->guid,
                            'client_name' => $item['client_name'],
                            'phone_number' => !empty($item['phone_number']) || $item['phone_number'] != null ? $item['phone_number'] : null,
                            'email' => $item['email'] ?? null,
                            'created_by' => $request->user()->guid,
                        ]);
                    }
                }
            }

            $data->save();

            session()->flash('success', 'Updated data successfully');

            return response()->json([
                'success' => true,
                'message' => 'Created data successfully'
            ], 200);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 422);
        }
    }

    public function destroy($guid)
    {
        $data = Company::where('guid', $guid)->first();

        if (!$data) {
            return redirect()->route('company.view.data')->with('errors', 'data not found');
        }

        $data->delete();

        return redirect()->route('company.view.data')->with('success', 'deleted data successfully');
    }
}
