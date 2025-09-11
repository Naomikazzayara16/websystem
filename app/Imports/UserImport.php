<?php

namespace App\Imports;

use App\Http\Controllers\MailController;
use App\Models\Department;
use App\Models\Division;
use App\Models\Office;
use App\Models\ParameterDetail;
use App\Models\ParameterMaster;
use App\Models\Position;
use App\Models\Region;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class UserImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $role = Role::where('name', $row['role'])->first();
        $division_guid = null;
        $newCode = null;

        //START DEPARTMENT
        $department = Department::where('department_name', $row['department'])->first();

        if($department == null){

            $lastCodeDepartment = Department::withTrashed()->where('code', 'like', 'DEP-%')->orderByRaw("CAST(SUBSTRING(code, 5) AS UNSIGNED) DESC")->value('code');

            if($lastCodeDepartment){
                $lastNumber = intval(substr($lastCodeDepartment, strlen("DEP-")));
                $newCode = "DEP-" . $lastNumber + 1;
            }
            else{
                $newCode = "DEP-1";
            }

            $department = Department::create([
                            'code' => $newCode,
                            'department_name' => $row['department']
                           ]);
        }
        //END DEPARTMENT

        //START DIVISION
        if($row['division'] != null && $row['division'] != '-'){

            $division = Division::where('division_name', $row['division'])->first();

            if($row['division'] != null && $division == null){

                $lastCodeDivision = Division::withTrashed() ->where('code', 'like', 'DIV-%')->orderByRaw("CAST(SUBSTRING(code, 5) AS UNSIGNED) DESC")->value('code');

                if($lastCodeDivision){
                    $lastNumber = intval(substr($lastCodeDivision, strlen("DIV-")));
                    $newCode = "DIV-" . $lastNumber + 1;
                }
                else{
                    $newCode = "DIV-1";
                }
                
                $division = Division::create([
                                'code' => $newCode,
                                'division_name' => $row['division'],
                                'department_guid' => $department->guid
                            ]);
                $division_guid = $division->guid;
            }
        }
        //END DIVISION

        //START POSITION
        $position = Position::where('position_name', $row['position'])->first();

        if($position == null){
            $position = Position::create([
                            'position_name' => $row['position']
                           ]);
        }
        //END POSITION

        //START OFFICE
        $office = Office::where('office_name', $row['office'])->first();
        $code = null;

        if($office == null){
            $prefix = explode(' ', $row['office']);
            $city = isset($prefix[1]) ? $prefix[1] : null;

            if($city == null){
                throw ValidationException::withMessages([
                    'office' => 'Office name not found',
                ]);
            }

            $cities = Region::where('region_name', $city)->first();
                if($city == null){
                    $city = Region::create([
                        'type' => 'city',
                        'region_name' => $city
                    ]);
                }
            
                switch ($city) {
                    case 'Bandung':
                        $province = 'Jawa Barat';
                        $latitude = -6.9147;
                        $longitude = 107.6098;
                        $code = 'WITBDG';
                        break;
                    case 'Surabaya':
                        $province = 'Jawa Timur';
                        $latitude = -7.5361;
                        $longitude = 112.2384;
                        $code = 'WITSBY';
                        break;
                    case 'Jakarta':
                        $province = 'DKI Jakarta';
                        $latitude = -6.2088;
                        $longitude = 106.8456;
                        $code = 'WITJKT';
                        break;
                    default:
                        $province = 'Bali';
                        $latitude = -8.4095;
                        $longitude = 115.1889;
                        $code = 'WITBL';
                }
                

            $provinces = Region::where('region_name', $province)->first();
                if($provinces == null){
                    $provinces = Region::create([
                        'type' => 'province',
                        'region_name' => $province
                    ]);
                }

            $country = Region::where('region_name', 'Indonesia')->first();

            $office = Office::create([
                'code' => $code,
                'office_name' => $row['office'],
                'city_id' => $cities->id,
                'province_id' => $provinces->id,
                'country_id' => $country->id,
                'latitude' => $latitude,
                'longitude' => $longitude,
            ]);
        }
        //END OFFICE

        //START STATUS
        $status_user = ParameterDetail::where('value1', $row['status_employee'])->first();

        if($status_user == null){
            
            $paramMaster = ParameterMaster::where('parameter_master_name', 'Employee Status')->first();
            $order_number = ParameterDetail::where('parameter_master_id', $paramMaster->id)->orderByDesc('order_number')->first();

            $status_user = ParameterDetail::create([
                'order_number' => $order_number->order_number + 1,
                'parameter_master_id' => $paramMaster->id,
                'value1' => $row['status_employee']
            ]);
        }
        //END STATUS
        
        //START TYPE
        $status_type = ParameterDetail::where('value1', $row['status_type'])->first();

        if($status_type == null){

            $paramMaster = ParameterMaster::where('parameter_master_name', 'Employee Type')->first();
            $order_number = ParameterDetail::where('parameter_master_id', $paramMaster->id)->orderByDesc('order_number')->first();

            $status_type = ParameterDetail::create([
                'order_number' => $order_number->order_number + 1,
                'parameter_master_id' => $paramMaster->id,
                'value1' => $row['status_type']
            ]);
        }
        //END TYPE

        $birthDate = $row['birth_date'];

        if (is_numeric($birthDate)) {
            $birthDate = Date::excelToDateTimeObject($birthDate)->format('Y-m-d');
        }

        $data = new User([
            'name' => $row['name'],
            'role_guid' => $role->guid,
            'department_guid' => $department->guid,
            'division_guid' => $division_guid,
            'position_guid' => $position->guid,
            'office_guid' => $office->guid ?? null,
            'email' => $row['email'],
            'password' => Hash::make($row['password']),
            'status_user_id' => $status_user->id,
            'status_type_id' => $status_type->id,
            'nik' => $row['nik'],
            'birth_date' => $birthDate,
            'gender' => $row['gender'],
            'religion' => $row['religion'],
            'phone_number' => $row['phone_number'],
            'signature_url' => $row['signature_url'],
            'bank_account' => $row['bank_account'],
            'account_number' => $row['account_number_bank'],
            'address' => $row['address'],
        ]);

        $data->assignRole($role->name);

        $content = '<div style="color:black; font-family: Arial, sans-serif; font-size: 14px;">' .
           'Here are your account details:<br><br>' .
           'Email: ' . $data->email . '<br>' .
           'Password: 12345 <br><br>' .
           'For security reasons, we recommend changing your password after your first login.' .
           '</div>';

        MailController::sendMail(config('constant.mailjet_template_id'), config('constant.mailjet_email'), config('constant.mailjet_name'), $data->email, $data->name, "Account Information", "Account Information", $content);

        return $data;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'role' => 'required',
            'department' => 'required',
            'position' => 'required',
            'office' => 'required',
            'email' => 'required|email',
            'status_employee' => 'required',
            'status_type' => 'required'
        ];
    }
}
