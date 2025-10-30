<?php

namespace App\Exports;

use App\Models\Room;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RoomExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Room::orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Code',
            'Name',
            'Description',
            'Created At',
        ];
    }

    public function map($room): array
    {
        return [
            $room->room_code,
            $room->room_name,
            $room->description,
            optional($room->created_at)->toDateTimeString(),
        ];
    }
}



