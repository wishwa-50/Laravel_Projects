<?php

namespace App\Exports;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Modules\GroupLoan\app\Models\GroupLoanCharges;

class FacilityChargesExport implements FromCollection, WithHeadings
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
                $startDate = Carbon::parse($dates[0])->startOfDay()->format('Y-m-d');
                $endDate = Carbon::parse($dates[1])->endOfDay()->format('Y-m-d');
            }
        }
        $data = $this->model::with('facility.customer')
            ->when(isset($this->request['branch_id']) && $this->request['branch_id'] != 'all', function ($query) {
                $query->whereHas('facility.customer', function ($query) {
                    $query->where('branch_id', $this->request['branch_id']);
                });
            })
            ->when(isset($this->request['facility_code']) && !empty($this->request['facility_code']), function ($query) {
                $query->where('facility_code', $this->request['facility_code']);
            })
            ->when(isset($this->request['nic']) && !empty($this->request['nic']), function ($query) {
                $query->whereHas('facility.customer', function ($query) {
                    $query->where('nic', $this->request['nic']);
                });
            })
            ->when(isset($this->request['center']) && $this->request['center'] != 'all', function ($query) {
                $query->whereHas('facility.customer.family_details.center', function ($query) {
                    $query->where('id', $this->request['center']);
                });
            })
            ->when(isset($this->request['fdo']) && $this->request['fdo'] != 'all', function ($query) {
                $query->whereHas('facility.customer.family_details', function ($query) {
                    $query->whereHas('center', function ($query) {
                        $query->where('fdo_id', $this->request['fdo']);
                    });
                });
            })
            ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->get();
        return new Collection($this->resourceClass::collection($data));
    }
    public function headings(): array
    {
        return [
            'Facility Code',
            'customer Code',
            'Customer Name',
            'Customer NIC',
            'Date',
            'Facility Amount',
            'Charges Type',
            'Charge Amount',
            'Payment Amount',
            'Balance Amount',
            'Payment Type',
            'Receipt No',
            'Status',
            'Remark'
        ];
    }
}
