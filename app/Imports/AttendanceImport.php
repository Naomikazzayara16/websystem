<?php

namespace App\Imports;

use App\Models\Attendance;
use App\Models\Office;
use App\Models\User;
use \PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class AttendanceImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
       //OFFICE
       $office = Office::where('office_name', $row['office'])->first();

       //PIC
       $employee = User::where('name', $row['employee'])->first();

       $checkIn = is_numeric($row['check_in']) ? Date::excelToDateTimeObject($row['check_in'])->format('Y-m-d H:i:s') : Carbon ::parse($row['check_in'])->format('Y-m-d H:i:s');

       $checkOut = is_numeric($row['check_out']) ? Date::excelToDateTimeObject($row['check_out'])->format('Y-m-d H:i:s') : Carbon::parse($row['check_out'])->format('Y-m-d H:i:s');

        return new Attendance([
            'user_guid' => $employee->guid,
            'office_guid' => $office->guid,
            'latitude' => $row['latitude'],
            'longitude' => $row['longitude'],
            'check_in' => $row['check_in'] != null ? $checkIn : Carbon::now(),
            'check_out' =>  $row['check_out'] != null ? $checkOut : null,
            'url_selfie' => $row['url_selfie'],
            'reason' => $row['reason']
        ]);
    }

    public function rules(): array
    {
        return [
            'employee' => 'required | exists:users,name',
            'office' => 'required | exists:offices,office_name',
            'latitude' => 'required',
            'longitude' => 'required'
        ];
    } 
}
