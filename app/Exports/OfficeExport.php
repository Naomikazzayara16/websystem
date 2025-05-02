<?php

namespace App\Exports;

use App\Models\Office;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OfficeExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Office::with('city', 'province', 'country')
                       ->get()
                       ->map(function ($office, $index){
                            return[
                                'No' => $index + 1,
                                'Code' => $office->code != null ? $office->code : '-',
                                'Office Name' => $office->office_name,
                                'City' => $office->city->region_name,
                                'Province' => $office->province->region_name,
                                'Country' => $office->country->region_name,
                                'Address' => $office->address ?? '-',
                                'Latitude' => $office->latitude,
                                'Longitude' => $office->longitude,
                                'Phone' => $office->phone ?? '-',
                                'Website' => $office->website ?? '-',
                                'Socmed 1' => $office->socmed1 ?? '-',
                                'Socmed 2' => $office->socmed2 ?? '-',
                                'Socmed 3' => $office->socmed3 ?? '-',
                            ];
                       });
    }

    public function headings(): array
    {
        return ['No', 'Code', 'Office Name', 'City', 'Province', 'Country', 'Address', 'Latitude', 'Longitude', 'Phone', 'Website', 'Socmed 1', 'Socmed 2', 'Socmed 3'];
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
        return 'Office Data';
    }
}
