<?php

namespace App\Exports;

use App\Models\Division;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;

class DivisionExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Division::with('user', 'department')
                       ->get()
                       ->map(function ($division, $index){
                            return[
                                'No' => $index + 1,
                                'Code' => $division->code,
                                'Division Name' => $division->division_name,
                                'Department Name' => $division->department->department_name,
                                'Head Division' => $division->user->name ?? '-',
                                'Description' => $division->description ?? '-'
                            ];
                       });
    }

    public function headings(): array
    {
        return ['No', 'Code', 'Division Name','Department Name', 'Head Division', 'Description'];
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
        return 'Division Data';
    }
}
