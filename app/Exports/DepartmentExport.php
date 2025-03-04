<?php

namespace App\Exports;

use App\Models\Department;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DepartmentExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Department::with('user')
                       ->get()
                       ->map(function ($department, $index){
                            return[
                                'No' => $index + 1,
                                'Code' => $department->code,
                                'Department Name' => $department->department_name,
                                'Head Department' => $department->user->name ?? '-',
                                'Description' => $department->description ?? '-'
                            ];
                       });
    }

    public function headings(): array
    {
        return ['No', 'Code', 'Department Name', 'Head Department', 'Description'];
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
        return 'Department Data';
    }
}
