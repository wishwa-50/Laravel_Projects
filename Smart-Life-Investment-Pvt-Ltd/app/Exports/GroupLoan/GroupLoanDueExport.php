<?php

namespace App\Exports\GroupLoan;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Resources\GroupLoanCBSLResource;
use Modules\GroupLoan\app\Traits\AmortizationScheduleTrait;

class GroupLoanDueExport implements FromCollection, ShouldAutoSize, WithStyles, WithHeadings
{
    protected $request;
    protected $model;
    protected $resourceClass;

    public function __construct($request, $model, $resourceClass)
    {
        $this->request = $request;
        $this->model = $model;
        $this->resourceClass = $resourceClass;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $startDate = null;
        $endDate = null;

        if (!empty($this->request['dateTo'])) {
            $dates = explode(' to ', $this->request['dateTo']);
            if (count($dates) === 2) {
                $startDate = Carbon::parse($dates[0])->startOfDay();
                $endDate = Carbon::parse($dates[1])->endOfDay();
            } else {
                $startDate = Carbon::parse($dates[0])->startOfDay();
                $endDate = Carbon::parse($dates[0])->endOfDay();
            }
        }
        $data = $this->model::with('facility.customer', 'facility.customer.branch', 'facility.customer.family_details.center', 'facility.customer.family_details.center.has_fdo', 'receipt', 'facility.products')
        ->where('payment_type', '!=', null)
        ->where('payment_type', 'debit')
            ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
            ->when($this->request['branch_id'] !== 'all', function ($query) {
            $query->whereHas('facility.customer', function ($query) {
                $query->where('branch_id', $this->request['branch_id']);
                });
            })
            ->when(!empty($this->request['facility_code']), function ($query) {
                $query->whereHas('facility', function ($query) {
                    $query->where('facility_code', $this->request['facility_code']);
                });
            })
            ->when(!empty($this->request['nic']), function ($query) {
                $query->whereHas('facility.customer', function ($query) {
                    $query->where('nic', $this->request['nic']);
                });
            })
            ->when($this->request['center'] !== 'all', function ($query) {
                $query->whereHas('facility.customer.family_details.center', function ($query) {
                    $query->where('id', $this->request['center']);
                });
            })
            ->when($this->request['fdo'] !== 'all', function ($query) {
                $query->whereHas('facility.customer.family_details.center.has_fdo', function ($query) {
                    $query->where('id', $this->request['fdo']);
                });
            })
            ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                // $query->whereHas('facility', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('date', [$startDate, $endDate]);
                // });
            })
            ->get();

        return new Collection($this->resourceClass::collection($data));
    }

    public function headings(): array
    {
        return [
            'Branch Name',
            'Center',
            'Product Name',
            'Customer Code',
            'Customer Name',
            'NIC',
            'Facility Code',
            'Disbursement Date',
            'Due Date',
            'FDO',
            'Compulsory Savings',
            'Interest Income Due',
            'Capital Due',
            'Total Due',
            'Facility Status',
        ];
    }
    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A:P')->getAlignment()->setHorizontal('left');
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
