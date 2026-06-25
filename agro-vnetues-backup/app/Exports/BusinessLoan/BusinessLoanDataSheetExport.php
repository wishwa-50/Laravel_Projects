<?php

namespace App\Exports\BusinessLoan;

use Modules\BusinessLoan\app\Models\BusinessLoanDataSheet;
use Modules\BusinessLoan\app\Resources\BusinessLoanDataSheetResource;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;

class BusinessLoanDataSheetExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles, WithColumnFormatting
{
    protected $array_ids;

    public function __construct(array $array_ids)
    {
        $this->array_ids = $array_ids;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $businessLoanDataSheets = BusinessLoanDataSheet::with('bank', 'facility', 'details')
            ->whereIn('facility_id', $this->array_ids)
            ->get();
        return new Collection(BusinessLoanDataSheetResource::collection($businessLoanDataSheets));
    }

    public function headings(): array
    {
        return [
            'Facility Code',
            'Origin Account number (15 Chars)',
            'Origin Account Name',
            'Value Date (DD/MM/YYYY)',
            'Beneficiary Bank Code',
            'Beneficiary Branch Code',
            'Beneficiary Account Number',
            'Beneficiary Account Name type without dot or spaces',
            'Amount',
            'Particulars (Loan Code with NIC)',
            'References Max 12 dig Loan no without / mark',
        ];
    }
    /**
     * Apply styles to the worksheet.
     *
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A:K')->getAlignment()->setHorizontal('left');
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_NUMBER,
            'F' => NumberFormat::FORMAT_NUMBER,
            'G' => NumberFormat::FORMAT_NUMBER,
            'I' => NumberFormat::FORMAT_NUMBER_00,
            'K' => NumberFormat::FORMAT_NUMBER,
        ];
    }
}
