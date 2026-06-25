<?php

namespace Modules\GroupLoan\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ParReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $reportData;

    public function __construct($reportData)
    {
        $this->reportData = $reportData;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return collect($this->reportData);
    }

    /**
     * Define the headers for the Excel file.
     */
    public function headings(): array
    {
        return [
            'Facility Code',
            'Branch',
            'Center',
            'FDO',
            'Customer NIC',
            'Customer Name',
            'Facility Amount',
            'NDIA',
            'PAR Amount',
            'PAR 1-30',
            'PAR 31-60',
            'PAR 61-90',
            'PAR 91-120',
            'PAR 121-150',
            'PAR 151-180',
            'PAR 181-365',
            'PAR 365+',
        ];
    }

    /**
     * Map the data for each row.
     */
    public function map($row): array
    {
        return [
            $row['facility_code'],
            $row['branch'],
            $row['center'],
            $row['fdo'],
            $row['cus_nic'],
            $row['initial_name'],
            $row['facility_amount'],
            $row['NDIA'],
            $row['par_amount'],
            $row['par_1'],
            $row['par_30'],
            $row['par_60'],
            $row['par_90'],
            $row['par_120'],
            $row['par_150'],
            $row['par_180'],
            $row['par_365'],
        ];
    }
}
