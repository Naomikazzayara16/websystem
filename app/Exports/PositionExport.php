<?php

namespace App\Exports;

use App\Models\Position;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;

class PositionExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Position::select('position_name', 'code', 'description')
                       ->get()
                       ->map(function ($position, $index){
                            return[
                                'No' => $index + 1,
                                'Code' => $position->code ?? '-',
                                'Positiom Name' => $position->position_name,
                                'Description' => $position->description ?? '-'
                            ];
                       });
    }

    public function headings(): array
    {
        return ['No', 'Code', 'Position Name', 'Description'];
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
        return 'Position Data';
    }
}
