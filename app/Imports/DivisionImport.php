<?php

namespace App\Imports;

use App\Models\Department;
use App\Models\Division;
use App\Models\Role;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class DivisionImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $head_division = User::where('name', $row['head_division'])->first();
        $role = Role::where('name', 'User')->first();
        $guid = null;

        $existingData = Division::where('division_name', $row['division_name'])->first();
        if ($existingData) {
            return null;
        }

        if($row['head_division'] != null && $head_division == null){
            $head_division = User::create([
                'name' => $row['head_division'],
                'email' => strtolower(explode(' ', trim($row['head_division']))[0]) . '@wit.id',
                'role_guid' => $role->guid,
                'status_user_id' => 49,
                'status_type_id' => 52,
                'password' => Hash::make('12345')
            ])->refresh();

            $head_division->assignRole($role->name);

            $guid = $head_division->guid;
        }
        else if($row['head_division'] != null && $head_division != null){
            $guid = $head_division->guid;
        }

        $department = Department::where('department_name', $row['department'])->first();
        $newCode = Department::count() + 1;

        if($department == null){
            $lastCodeDepartment = Department::withTrashed()->where('code', 'like', 'DEP-%')->orderByRaw("CAST(SUBSTRING(code, 5) AS UNSIGNED) DESC")->value('code');

            if($lastCodeDepartment){
                $lastNumber = intval(substr($lastCodeDepartment, strlen("DEP-")));
                $newCode = "DEP-" . $lastNumber + 1;
            }

            $department = Department::create([
                            'code' => 'DEP-' . $newCode,
                            'department_name' => $row['department']
                           ]);
        }

        return new Division([
            'code' => $row['code'],
            'division_name' => $row['division_name'],
            'department_guid' => $department->guid,
            'head_division_guid' => $guid,
            'description' => $row['description']
        ]);
    }

    public function rules(): array
    {
        return [
            'code' => 'required | unique:divisions,code',
            'division_name' => 'required',
            'department' => 'required',
            'head_division' => 'nullable | exists:users,name',
            'description' => 'nullable'
        ];
    }
}
