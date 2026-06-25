<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Modules\Leasings\app\Models\LeasingDataSheet;
use Modules\Leasings\app\Resources\LeasingDataSheetResource;

class LeasingDataSheetExport implements  FromCollection, WithHeadings, ShouldAutoSize, WithStyles, WithColumnFormatting
{
    protected $array_ids;

    public function __construct(array $array_ids)
    {
        $this->array_ids = $array_ids;
    }
    /**
     * @return Collection|\Illuminate\Support\Collection
     */
    public function collection()
    {
        $leasingDataSheet = LeasingDataSheet::with('bank', 'facility', 'details')
            ->whereIn('facility_id', $this->array_ids)
            ->get();
        $exportData = [];

        foreach (LeasingDataSheetResource::collection($leasingDataSheet) as $resource) {
            $data = $resource->toArray(null);

            if (!empty($data['beneficiary_payee_details'])) {
                foreach ($data['beneficiary_payee_details'] as $payeeDetail) {
                    $exportData[] = [
                        $data['facility_id'],
                        $data['bank_acc_name'],
                        $data['bank_no'],
                        $data['value_date'],
                        $payeeDetail['beneficiary_payee_bank'],
                        $payeeDetail['beneficiary_payee_branch'],
                        $payeeDetail['beneficiary_payee_account_no'],
                        $payeeDetail['beneficiary_payee_name'],
                        $payeeDetail['facility_amount'],
                        $payeeDetail['particular'],
                        $data['loan_code'],
                    ];
                }
            }
        }

        return new Collection($exportData);
    }

    public function headings(): array
    {
        return [
            'Facility Code',
            'Origin Account Number (15 Chars)',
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
