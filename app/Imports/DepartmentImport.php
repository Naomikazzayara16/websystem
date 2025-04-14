<?php

namespace App\Imports;

use App\Models\Department;
use App\Models\Office;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class DepartmentImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $head_department = User::where('name', $row['head_department'])->first();
        $role = Role::where('name', 'User')->first();
        $password = Str::random(8);
        $guid = null;

        $existingData = Department::where('department_name', $row['department_name'])->first();
        if ($existingData) {
            return null;
        }

        if($row['head_department'] != null && $head_department == null){
            $head_department = User::create([
                'name' => $row['head_department'],
                'email' => strtolower(explode(' ', trim($row['head_department']))[0]) . '@wit.id',
                'role_guid' => $role->guid,
                'status_user_id' => 49,
                'status_type_id' => 52,
                'password' => Hash::make('12345')
            ])->refresh();
            $head_department->assignRole($role->name);

            $guid = $head_department->guid;
        }
        else if($row['head_department'] != null && $head_department != null){
            $guid = $head_department->guid;
        }

        return new Department([
            'code' => $row['code'],
            'department_name' => $row['department_name'],
            'head_department_guid' => $guid,
            'description' => $row['description']
        ]);
    }

    public function rules(): array
    {
        return [
            'code' => 'required | unique:departments,code',
            'department_name' => 'required',
            'head_department' => 'nullable | exists:users,name',
            'description' => 'nullable'
        ];
    }
}
