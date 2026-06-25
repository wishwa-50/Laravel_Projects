<?php

namespace Modules\Hr\app\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Modules\Hr\app\Models\Attendance;

class SampleExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        return [
            [
                'EMP001',
                '2025-01-01',
                '08:00:00',
                '2025-01-01',
                '17:00:00',
                'office',
                'comment',
            ],
        ];
    }

    public function headings(): array
    {
        return [
            'Employee/ HRIS No',
            'Start Date',
            'Sign In Time',
            'End Date',
            'Sign Out Time',
            'Place',
            'Comment',
        ];
    }
}
