<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;

class UserExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return User::with('department', 'office', 'position', 'role', 'status_user', 'status_type')
                       ->get()
                       ->map(function ($user, $index){
                            return[
                                'No' => $index + 1,
                                'Name' => $user->name,
                                'Office' => $user->office->office_name ?? '-',
                                'Department' => $user->department->department_name ?? '-', 
                                'Division' => $user->division->division_name ?? '-',
                                'Position' => $user->position->position_name ?? '-',
                                'Email' => $user->email,
                                'Status Employee' => $user->status_user->value1,
                                'Status Type' => $user->status_type->value1,
                                'Role' => $user->role->name,
                                'Nik' => $user->nik ?? '-',
                                'Birth Date' => $user->birth_date ?? '-',
                                'Gender' => $user->gender ?? '-',
                                'Religion' => $user->relogion ?? '-',
                                'Phone Number' => $user->phone_number ?? '-',
                                'Signature Url' => $user->signature_url ?? '-',
                                'Bank Account' => $user->bank_account ?? '-',
                                'Bank Account Number' => $user->account_number ?? '-',
                                'Address' => $user->address ?? '-',
                            ];
                       });
    }

    public function headings(): array
    {
        return ['No', 'Name', 'Office','Department', 'Division', 'Position', 'Email', 'Status Employee', 'Status Type', 'Role', 'Nik', 'Birth Date', 'Gender', 'Religion', 'Phone Number', 'Signature Url', 'Bank Account', 'Bank Account Number', 'Address'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => '375626']
                ],
                'alignment' => [
                    'horizontal' => 'center',
                    'vertical' => 'center'
                ]
            ]
        ];
    }

    public function title(): string
    {
        return 'Employee Data';
    }
}
