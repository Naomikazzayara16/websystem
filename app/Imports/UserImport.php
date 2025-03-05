<?php

namespace App\Imports;

use App\Models\Department;
use App\Models\Division;
use App\Models\Office;
use App\Models\ParameterDetail;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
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

        $department = Department::where('department_name', $row['department'])->first();
        $newCode = Department::count() + 1;

        if($department == null){
            $department = Department::create([
                            'code' => 'DEP-' . $newCode,
                            'department_name' => $row['department']
                           ]);
        }

        $division = Division::where('division_name', $row['division'])->first();
        $newCode = Division::count() + 1;

        if($row['division'] != null && $division == null){
            $division = Division::create([
                            'code' => 'DIV-' . $newCode,
                            'division_name' => $row['division'],
                            'department_guid' => $department->guid
                           ]);
            $division_guid = $division->guid;
        }

        $position = Position::where('position_name', $row['position'])->first();

        if($position == null){
            $position = Position::create([
                            'position_name' => $row['position']
                           ]);
        }

        $office = Office::where('office_name', $row['office'])->first();
        $status_user = ParameterDetail::where('value1', $row['status_employee'])->first();

        $status_type = ParameterDetail::where('value1', $row['status_type'])->first();

        $birthDate = $row['birth_date'];

        if (is_numeric($birthDate)) {
            $birthDate = Date::excelToDateTimeObject($birthDate)->format('Y-m-d');
        }

        return new User([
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
