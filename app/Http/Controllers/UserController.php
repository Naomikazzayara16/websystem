<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadFile\UploadImageRequest;
use App\Http\Requests\User\EditUserRequest;
use App\Http\Requests\USer\InsertUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;
use Mailjet\Client;
use Mailjet\Resources;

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
        $user = User::with(['office', 'department', 'division', 'position'])
        ->get();
        
        $data = new DataTables;

        return $data::of($user)
                ->addIndexColumn()
                ->make(true);
    }

    public function viewEditData($guid){
        return view('dashboard.humanresources.user.user_edit.index');
    }

    public function getData($guid){
        $data = User::where('guid', $guid)->with(['office', 'department', 'division', 'position'])->first();


        return response()->json(['data' => $data]);
    }

    public function viewDetailData($guid){
        $data = User::where('guid', $guid)->with(['office', 'department', 'division', 'position'])->first();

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

        return redirect()->route('hr.user.view.data')->with('success', 'created data successfully');
    }

    public function editData(EditUserRequest $request){

        $data = User::where('guid', '=', $request->input('guid'))->first();

        // $birthDate = $request->input('birth_date');

        // try {
        //     $formattedBirthDate = Carbon::createFromFormat('Y-m-d', $birthDate)->format('Y-m-d');
        // } catch (\Exception $e) {
        //     try {
        //         $formattedBirthDate = Carbon::createFromFormat('d M, Y', $birthDate)->format('Y-m-d');
        //     } catch (\Exception $e) {
        //         return redirect()->route('user.view.data')->with('errors', 'Invalid birth date format');
        //     }
        // }
        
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
        $data->updated_by = Auth::user()->guid;
        $data->save();

        return redirect()->route('hr.user.view.data')->with('success', 'updated data successfully');
    }

    public function uploadImage($guid, UploadImageRequest $request){

        $user = User::where('guid', $guid)->first();

        $file = $request->file('file');
        // return $request;
        if (!$file) {
            return redirect()->route('hr.user.view.detail.data')->with('errors', 'File not found');
        }
        $path = 'files/personal';
        $name = $file->hashName();
        $file->storeAs($path, $name, 'public');

        $url = asset('storage/' .  $path . '/' . $name);

        $user->photo_url = $url;
        $user->save();

        return response()->json(['data' => $user]);
    }

    //FAMILY
    public function getFamilyDataTable(){
        $family = [];
        
        $data = new DataTables;

        return $data::of($family)
                ->addIndexColumn()
                ->make(true);
    }

    //SKILL
    public function getSkillDataTable(){
        $skill = [];
        
        $data = new DataTables;

        return $data::of($skill)
                ->addIndexColumn()
                ->make(true);
    }

    //WORK HISTORY
    public function getWorkHistoryDataTable(){
        $workHistory = [];
        
        $data = new DataTables;

        return $data::of($workHistory)
                ->addIndexColumn()
                ->make(true);
    }

    //PROJECT HISTORY
    public function getProjectkHistoryDataTable(){
        $projectHistory = [];
        
        $data = new DataTables;

        return $data::of($projectHistory)
                ->addIndexColumn()
                ->make(true);
    }

    //ORGANIZATION
    public function getOrganizationDataTable($guid){
        $organization = [];
        
        $data = new DataTables;

        return $data::of($organization)
                ->addIndexColumn()
                ->make(true);
    }

    //EDUCATION
    public function getEducationDataTable($guid){
        $education = [];
        
        $data = new DataTables;

        return $data::of($education)
                ->addIndexColumn()
                ->make(true);
    }

    //COURSE
    public function getCourseDataTable($guid){
        $course = [];
        
        $data = new DataTables;

        return $data::of($course)
                ->addIndexColumn()
                ->make(true);
    }
}
