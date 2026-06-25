<?php

namespace App\Exports\BusinessLoan;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Modules\BusinessLoan\app\Resources\BusinessLoanDueResource;

class BusinessLoanDueExport implements FromCollection, ShouldAutoSize, WithStyles, WithHeadings
{
    protected $request;
    protected $model;
    protected $resourceClass;

    public function __construct($request, $model)
    {
        $this->request = $request;
        $this->model = $model;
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
        $data = $this->model::with('facility.customer', 'facility.customer.branch', 'facility.route', 'receipt', 'facility.products', 'receipt', 'facility.products')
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
            ->when(!empty($this->request['center']) != 'all', function ($query) {
                $query->whereHas('facility.route', function ($query) {
                    $query->where('route_id', $this->request['center']);
                });
            })
            ->when(!empty($this->request['fdo']) != 'all', function ($query) {
                $query->whereHas('facility.route', function ($query) {
                    $query->where('fdo_id', $this->request['fdo']);
                });
            })
            ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                // $query->whereHas('facility', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('date', [$startDate, $endDate]);
                // });
            })
            ->get();

        return new Collection(BusinessLoanDueResource::collection($data));
    }

    public function headings(): array
    {
        return [
            'Branch Name',
            'Route',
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
