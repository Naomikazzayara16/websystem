<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchDataTable\SearchRequest;
use App\Http\Requests\User\EditUserRequest;
use App\Http\Requests\User\InsertUserRequest;
use App\Models\Department;
use App\Models\Division;
use App\Models\File;
use App\Models\Office;
use App\Models\ParameterDetail;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Mailjet\Client;
use Mailjet\Resources;

class UserController extends Controller
{
    public function index()
    {
        $total = User::count();

        $summaryUser = DB::table('offices')
                        ->leftJoin('users', function ($join) {
                            $join->on('users.office_guid', '=', 'offices.guid')
                                ->whereNull('users.deleted_at');
                        })
                        ->whereNull('offices.deleted_at')
                        ->select('offices.guid as office_guid', 'offices.office_name', DB::raw('COUNT(users.guid) as total'))
                        ->groupBy('offices.guid', 'offices.office_name')
                        ->get();

       $departments = User::with('department')
                        ->select('department_guid', DB::raw('count(*) as total'))
                        ->groupBy('department_guid')
                        ->get()
                        ->map(function ($item) {
                            return [
                                'label' => $item->department->department_name ?? '-',
                                'total' => $item->total,
                            ];
                        });

        $departmentLabels = $departments->pluck('label');
        $departmentData = $departments->pluck('total');

        $departmentGender = User::select('gender', DB::raw('count(*) as total'))
                        ->groupBy('gender')
                        ->get()
                         ->map(function ($item) {
                            return [
                                'label' => $item->gender ?? '-',
                                'total' => $item->total,
                            ];
                        });

        $departmentGenderLabels = $departmentGender->pluck('label');
        $departmentGenderData = $departmentGender->pluck('total');

        $offices = Office::select('office_name', 'guid')->get();
        $roles = Role::select('name', 'guid')->get();
        $types = ParameterDetail::where('parameter_master_id', config('constant.employee_type_master'))->select('id', 'value1')->orderBy('order_number', 'asc')->get();
        $status = ParameterDetail::where('parameter_master_id', config('constant.employee_status_master'))->select('id', 'value1')->orderBy('order_number', 'asc')->get();
        $departments = Department::select('department_name', 'guid')->get();
        $positions = Position::select('position_name', 'guid')->get();
        $divisions = Division::select('division_name', 'guid')->get();
        $listUsers = User::where('status_user_id', config('constant.employee_status_active'))->select('name', 'guid')->orderBy('name', 'asc')->get();

        return view('dashboard.humanresources.user.index', compact('total', 'summaryUser', 'departmentLabels', 'departmentData', 'departmentGenderLabels', 'departmentGenderData', 'offices', 'roles', 'types', 'departments', 'divisions', 'positions', 'listUsers', 'status'));
    }

    public function dropDownData()
    {
        $data = User::where('status_user_id', config('constant.employee_status_active'))->get();

        return response()->json(['data' => $data]);
    }

    public function getDataTable(SearchRequest $request)
    {
        $data = User::with(['office', 'department', 'division', 'position', 'status_user', 'status_type', 'role']);

        if($request->input('search')){
            $data = $data->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($request->input('search')) . '%']);
        }

        //COUNT FILTER DATA
        $countFilter = 0;
        $data->when($request->filled('name'), function ($query) use ($request, &$countFilter) {
            $query->where('guid', $request->input('name'));
            $countFilter += 1;
        });

        $data->when($request->filled('department'), function ($query) use ($request, &$countFilter) {
            $query->where('department_guid', $request->input('department'));
            $countFilter += 1;
        });

        $data->when($request->filled('office'), function ($query) use ($request, &$countFilter) {
            $query->where('office_guid', $request->input('office'));
            $countFilter += 1;
        });

        $data->when($request->filled('status'), function ($query) use ($request, &$countFilter) {
            $query->where('status_user_id', $request->input('status'));
            $countFilter += 1;
        });

        $data->orderBy('created_at', 'desc');

        $dt = DataTables::of($data)
        ->addIndexColumn()
        ->with([
            'countFilter' => $countFilter
        ]);

        return $dt->make(true);
    }

    public function viewData($guid)
    {
        $data = User::where('guid', $guid)->with(['office', 'department', 'division', 'position', 'status_user', 'status_type', 'role'])->first();


        return response()->json(['data' => $data]);
    }

    public function create(InsertUserRequest $request)
    {
        $status = filter_var($request->input('status'));

        if($status){
            $status = ParameterDetail::where('id', config('constant.employee_status_active'))->first();
        }
        else{
            $status = ParameterDetail::where('id', config('constant.employee_status_notactive'))->first();
        }

        $role = Role::where('guid', $request->input('role_guid'))->first();

        $data = User::create([
            'nik' => $request->input('nik'),
            'role_guid' => $request->input('role_guid'),
            'position_guid' => $request->input('position_guid'),
            'office_guid' => $request->input('office_guid'),
            'department_guid' => $request->input('department_guid'),
            'division_guid' => $request->input('division_guid'),
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone_number' => $request->input('phone_number'),
            'password' => Hash::make('12345'),
            'status_type_id' => $request->input('status_type_id'),
            'status_user_id' => $status->id,
            'phone_number' => $request->input('phone'),
            'created_by' => Auth::user()->guid
        ]);

        $data->assignRole($role->name);

        //SAVE IMAGE
        $fileData = $request->file('photo_url');
        if ($fileData) {
            $fileSize = $fileData->getSize();

            $path = 'files/employee/images/';
            $source_name = $fileData->hashName();
            $save_name = $data->guid . '.' . $fileData->extension();
            $url = asset('storage/' . $path . $save_name);

            File::create([
                'type' => 'employee-image',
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

            $data->url_photo = $url;
            $data->save();
        }

        //SAVE DOCUMENT
        $document = $request->file('url_document');
        if ($document) {
            $fileSize = $document->getSize();

            $path = 'files/employee/document/';
            $source_name = $document->hashName();
            $save_name = 'Document-' . $data->name . '.' . $document->extension();
            $url = asset('storage/' . $path . $save_name);

            File::create([
                'type' => 'employee-document',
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

            $data->url_document = $url;
            $data->save();
        }

        // SEND EMAIL
        $firstname = strtok($request->input('name'), " ");
        $mj = new Client(
            env('MAILJET_API_KEY'),
            env('MAILJET_SECRET_KEY'),
            true,
            ['version' => 'v3.1']
        );
        $mj->setConnectionTimeout(10);
        $mj->setTimeout(20); 
        $body = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => config('constant.mailjet_email'),
                        'Name' => config('constant.mailjet_name')
                    ],
                    'To' => [
                        [
                            'Email' => $request->input('email'),
                            'Name' => $request->input('name')
                        ]
                    ],
                    'TemplateID' => config('constant.mailjet_template_id'),
                    'TemplateLanguage' => config('constant.mailjet_template_language'),
                    'Subject' => "W. System Account Registration",
                    'Variables' => json_decode('{
                                "title": "W. System Account Registration",
                                "firstname": "' . $firstname . '",
                                "content": "Password Anda untuk masuk kedalam aplikasi adalah: 12345"
                            }', true)
                ]
            ]
        ];
        
        try {
            $response = $mj->post(Resources::$Email, ['body' => $body]);
        } catch (\Exception $e) {
            Log::error('Mailjet send failed: '.$e->getMessage());
        }

        return redirect()->route('employee-view-data')->with('success', 'created data successfully');
    }

    public function update(EditUserRequest $request)
    {
        $status = filter_var($request->input('status_edit'));

        if($status){
            $status = ParameterDetail::where('id', config('constant.employee_status_active'))->first();
        }
        else{
            $status = ParameterDetail::where('id', config('constant.employee_status_notactive'))->first();
        }

        $role = Role::where('guid', $request->input('role_guid_edit'))->first();

        $data = User::where('guid', '=', $request->input('guid'))->first();

        $data->nik = $request->input('nik_edit');
        $data->role_guid = $request->input('role_guid_edit');
        $data->position_guid = $request->input('position_guid_edit');
        $data->office_guid = $request->input('office_guid_edit');
        $data->department_guid = $request->input('department_guid_edit');
        $data->division_guid = $request->input('division_guid_edit');
        $data->name = $request->input('name_edit');
        $data->birth_date = $request->input('birth_date_edit');
        $data->religion = $request->input('religion_edit');
        $data->gender = $request->input('gender_edit');
        $data->address = $request->input('address_edit');
        $data->is_main_address = filter_var($request->input('is_main_address_edit'), FILTER_VALIDATE_BOOLEAN);
        $data->email = $request->input('email_edit');
        $data->phone_number = $request->input('phone_edit');
        $data->bank_account = $request->input('bank_edit');
        $data->account_number = $request->input('account_number_edit');
        $data->npwp = $request->input('npwp_edit');
        $data->status_user_id = $status->id;
        $data->status_type_id = $request->input('status_type_id_edit');

        //ASSINGN NEW ROLE
        $data->syncRoles($role->role_name);

        //SAVE IMAGE
        $fileData = $request->file('photo_url_edit');
        if ($fileData) {

            $fileSize = $fileData->getSize();

            $path = 'files/employee/images/';
            $source_name = $fileData->hashName();
            $save_name = $data->guid . '.' . $fileData->extension();
            $url = asset('storage/' . $path . $save_name);

            $file = File::where('references_guid', $request->input('guid'))->where('type', 'employee-image')->first();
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

                $fileData->storeAs($path, $save_name, 'public');
                $file->save();
            }
            else{

                File::create([
                    'type' => 'employee-image',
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

            $data->url_photo = $url;
            $data->save();
        }

        //SAVE URL SIGNATURE
        $fileDataSignature = $request->file('url_signature_edit');
        if ($fileDataSignature) {

            $fileSize = $fileDataSignature->getSize();

            $path = 'files/employee/images/';
            $source_name = $fileDataSignature->hashName();
            $save_name = 'signature-'.$data->name . '.' . $fileDataSignature->extension();
            $url = asset('storage/' . $path . $save_name);

            $file = File::where('references_guid', $request->input('guid'))->where('type', 'signature-url')->first();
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

                $fileDataSignature->storeAs($path, $save_name, 'public');
                $file->save();
            }
            else{

                File::create([
                    'type' => 'signature-url',
                    'source_name' => $source_name,
                    'save_name' => $save_name,
                    'path' => $path,
                    'size' => $fileSize,
                    'extension' => $fileDataSignature->extension(),
                    'references_guid' => $data->guid,
                    'url' => $url,
                    'created_by' => $request->user()->guid
                ]);
    
                $fileDataSignature->storeAs($path, $save_name, 'public');
            }

            $data->url_signature = $url;
            $data->save();
        }

        //SAVE DOCUMENT
        $document = $request->file('url_document_edit');
        if ($document) {
            $fileSize = $document->getSize();

            $path = 'files/employee/document/';
            $source_name = $document->hashName();
            $save_name = 'Document-' . $data->name . '.' . $document->extension();
            $url = asset('storage/' . $path . $save_name);

            $fileDocument = File::where('references_guid', $request->input('guid'))->where('type', 'employee-document')->first();

            if(isset($fileDocument)){

                $fileDocument->source_name = $source_name;
                $fileDocument->save_name = $save_name;
                $fileDocument->size = $fileSize;
                $fileDocument->path = $path;
                $fileDocument->url = $url;
                $fileDocument->updated_by = $request->user()->guid;

                if (Storage::disk('public')->exists($path . $save_name)) {
                    Storage::disk('public')->delete($path . $save_name);
                }

                $fileDocument->storeAs($path, $save_name, 'public');
                $fileDocument->save();
            }
            else{
                File::create([
                    'type' => 'employee-document',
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
            }

            $data->url_document = $url;
        }
        $data->updated_by = Auth::user()->guid;
        $data->save();

        return redirect()->route('employee-view-data')->with('success', 'updated data successfully');
    }

    public function destroy($guid)
    {
        $user = User::where('guid', $guid)->first();

        if (!$user) {
            return back()->with('errors', 'Data not found');
        }

        $user->delete();
        return redirect()->route('employee-view-data')->with('success', 'deleted data successfully');
    }
}
