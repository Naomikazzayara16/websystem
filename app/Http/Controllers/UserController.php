<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadFile\UploadImageRequest;
use App\Http\Requests\User\EditUserRequest;
use App\Http\Requests\User\FilterUserRequest;
use App\Http\Requests\User\InsertUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;
use Mailjet\Client;
use Mailjet\Resources;
use Yajra\DataTables\Contracts\DataTable;

class UserController extends Controller
{
    public function index(){
        return view('dashboard.humanresources.user.index');
    }

    public function listData(){
        $data = User::all();

        return response()->json(['data' => $data]);
    }

    public function getDataTable(){
        $user = User::with(['office', 'department', 'division', 'position', 'status_user', 'status_type', 'role'])
        ->orderBy('created_at', 'desc');
        
        $data = new DataTables;

        return $data::of($user)
                ->addIndexColumn()
                ->make(true);
    }

    public function viewEditData($guid){
        return view('dashboard.humanresources.user.edit');
    }

    public function getData($guid){
        $data = User::where('guid', $guid)->with(['office', 'department', 'division', 'position', 'status_user', 'status_type'])->first();


        return response()->json(['data' => $data]);
    }

    public function viewDetailData($guid){
        $data = User::where('guid', $guid)->with(['office', 'department', 'division', 'position', 'status_user', 'status_type'])->first();

        return view('dashboard.humanresources.user.detail', compact('guid', 'data'));
    }

    public function addData(InsertUserRequest $request){
        $password = null;
        // CHECK GENERATED PASSWORD OR NOT
        if($request->has('is_generate_password')){
            if (filter_var($request->input('is_generate_password'), FILTER_VALIDATE_BOOLEAN)) {
                $password = Str::random(8);
            } else {
                if(strlen($request->input('password')) >= 6){
                    $password = $request->input('password');
                }
                else{
                    return redirect()->route('user.view.data')->with('errors', 'The passoword field must be at least 6 characters');
                }
            }
        }
        else{
            if(strlen($request->input('password')) >= 6){
                $password = $request->input('password');
            }
            else{
                return redirect()->route('user.view.data')->with('errors', 'The passoword field must be at least 6 characters');
            }
        }

        // VALIDATE INPUT TYPE

        $role = Role::where('guid', $request->input('role_guid'))->first();

        $data = User::create([
                'role_guid' => $request->input('role_guid'),
                'position_guid' => $request->input('position_guid'),
                'office_guid' => $request->input('office_guid'),
                'department_guid' => $request->input('department_guid'),
                'division_guid' => $request->input('division_guid'),
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'phone_number' => $request->input('phone_number'),
                'password' => Hash::make($password),
                'status_type_id' => $request->input('status_type_id'),
                'status_user_id' => $request->input('status_user_id'),
                'phone_number' => $request->input('phone'),
                'created_by' => Auth::user()->guid
            ]);

        $data->assignRole($role->name);

        // SEND EMAIL
        
        if($request->has('is_notify_to_email')){
            if (filter_var($request->input('is_notify_to_email'), FILTER_VALIDATE_BOOLEAN)) {
                $firstname = strtok($request->input('name'), " ");
                $mj = new Client(
                    env('MAILJET_API_KEY'),
                    env('MAILJET_SECRET_KEY'),
                    true,
                    ['version' => 'v3.1']
                );
                $body = [
                    'Messages' => [
                        [
                            'From' => [
                                'Email' => 'albyariahari@wit.id',
                                'Name' => 'WIT.ID'
                            ],
                            'To' => [
                                [
                                    'Email' => $request->input('email'),
                                    'Name' => $request->input('name')
                                ]
                            ],
                            'TemplateID' => 4451740,
                            'TemplateLanguage' => true,
                            'Subject' => "W. System Account Registration",
                            'Variables' => json_decode('{
                                "title": "W. System Account Registration",
                                "firstname": "' . $firstname . '",
                                "content": "Password Anda untuk masuk kedalam aplikasi adalah: ' . $password . '"
                            }', true)
                        ]
                    ]
                ];
                $response = $mj->post(Resources::$Email, ['body' => $body]);
            }
        }

        //SAVE IMAGE
        $file = $request->file('photo_url');
        if ($file) {
            $userImage = User::where('email', $request->input('email'))->first();

            $path = 'files/personal';
            $name = $file->hashName();
            $file->storeAs($path, $name, 'public');
    
            $url = asset('storage/' .  $path . '/' . $name);
    
            $userImage->url_photo = $url;
            $userImage->save();
        }

        return redirect()->route('hr.user.view.data')->with('success', 'created data successfully');
    }

    public function editData(EditUserRequest $request){

        $data = User::where('guid', '=', $request->input('guid'))->first();
        
        $data->nik = $request->input('nik');
        $data->role_guid = $request->input('role_guid');
        $data->position_guid = $request->input('position_guid');
        $data->office_guid = $request->input('office_guid');
        $data->department_guid = $request->input('department_guid');
        $data->division_guid = $request->input('division_guid');
        $data->name = $request->input('name');
        $data->birth_date = $request->input('birth_date');
        $data->birth_place = $request->input('birth_place');
        $data->religion = $request->input('religion');
        $data->gender = $request->input('gender');
        $data->address = $request->input('address');
        $data->address_type = $request->input('address_type');
        $data->is_main_address = filter_var($request->input('is_main_address'), FILTER_VALIDATE_BOOLEAN);
        $data->village = $request->input('village');
        $data->city = $request->input('city');
        $data->postal_code = $request->input('postal_code');
        $data->marital_status = filter_var($request->input('marital_status'), FILTER_VALIDATE_BOOLEAN);
        $data->email =$request->input('email');
        $data->phone_number = $request->input('phone');
        $data->bank_account = $request->input('bank');
        $data->account_number = $request->input('account_number');
        $data->url_signature = $request->input('url_signature');
        $data->leave_entitlement = $request->input('leave_entitlement');
        $data->start_contract = $request->input('start_contract');
        $data->end_contract = $request->input('end_contract');
        $data->status_user_id = $request->input('status_user_id');
        $data->status_type_id = $request->input('status_type_id');

        $file = $request->file('photo_url');
        if ($file) {
            $path = 'files/personal';
            $name = $file->hashName();
            $file->storeAs($path, $name, 'public');
    
            $url = asset('storage/' .  $path . '/' . $name);
    
            $data->url_photo = $url;
        }

        $data->updated_by = Auth::user()->guid;
        $data->save();

        return redirect()->route('hr.user.view.data')->with('success', 'updated data successfully');
    }

    public function uploadImage($guid, UploadImageRequest $request){

        $user = User::where('guid', $guid)->first();

        $file = $request->file('file');
        if (!$file) {
            return redirect()->route('hr.user.view.detail.data')->with('errors', 'File not found');
        }
        $path = 'files/personal';
        $name = $file->hashName();
        $file->storeAs($path, $name, 'public');

        $url = asset('storage/' .  $path . '/' . $name);

        $user->url_photo = $url;
        $user->save();

        return response()->json(['data' => $user]);
    }

    public function deleteData($guid){
        $user = User::where('guid', $guid)->first();

        if (!$user) {
            return back()->with('errors', 'Data not found');
        }

        $user->delete();
        return redirect()->route('hr.user.view.data')->with('success', 'deleted data successfully');
    }

    public function filterData(FilterUserRequest $request){
        $isFilter = $request->input('isFilter');

        $data = User::with(['office', 'department', 'division', 'position', 'status_user', 'status_type', 'role']);

        //COUNT FILTER DATA
        $countFilter = 0;
        $data->when($request->filled('user'), function ($query) use ($request, &$countFilter) {
            $query->where('guid', $request->input('user'));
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

        return response()->json([
            'data' => DataTables::of($data)->addIndexColumn()->make(true)->getData(),
            'isFilter' => $isFilter, 
            'countFilter' => $countFilter, 
        ]);
    }
}
