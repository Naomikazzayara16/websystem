<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Attendance::with('office', 'user')
        ->get()
        ->map(function ($attendance, $index){
             return[
                 'No' => $index + 1,
                 'Employee' => $attendance->user->name,
                 'Location' => $attendance->office->office_name ?? 'Other Location',
                 'Latitude' => $attendance->latitude,
                 'Longitude' => $attendance->longitude ?? '-',
                 'Check In' => $attendance->check_in ?? '-',
                 'Check Out' => $attendance->check_out ?? '-',
                 'Url Selfie' => $attendance->url_selfie ?? '-',
                 'Reason' => $attendance->reason ?? '-',
             ];
        });
    }

    public function headings(): array
    {
        return ['No', 'Employee', 'Location', 'Latitude', 'Longitude', 'Check In', 'Check Out', 'Url Selfie', 'Reason'];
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
        return 'Attendance Data';
    }
}
