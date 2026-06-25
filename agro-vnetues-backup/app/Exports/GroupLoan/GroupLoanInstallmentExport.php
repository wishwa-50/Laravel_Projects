<?php

namespace App\Exports\GroupLoan;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Modules\GroupLoan\app\Models\GroupLoanCharges;

class GroupLoanInstallmentExport implements FromCollection, WithHeadings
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
        $request = is_array($this->request) ? (object) $this->request : $this->request;
        $startDate = null;
        $endDate = null;
        if (!empty($this->request['dateTo'])) {
            $dates = explode(' to ', $this->request['dateTo']);
            if (count($dates) === 2) {
                $startDate = Carbon::parse($dates[0])->startOfDay()->format('Y-m-d');
                $endDate = Carbon::parse($dates[1])->endOfDay()->format('Y-m-d');
            }
        }

        $data = $this->model::with('facility.customer', 'created_by')
            ->when($request->branch_id != 'all', function ($query) use ($request){
                $query->whereHas('facility.customer', function ($query) use ($request){
                    $query->where('branch_id', $request->branch_id);
                });
            })
            ->when($request->center != 'all', function ($query) use ($request){
                $query->whereHas('facility.customer.family_details.center', function ($query) use ($request){
                    $query->where('id', $request->center);
                });
            })
            ->when($request->fdo != 'all', function ($query) use ($request){
                $query->whereHas('facility.customer.family_details', function ($query) use ($request){
                    $query->whereHas('center', function ($query) use ($request){
                        $query->where('fdo_id', $request->fdo);
                    });
                });
            })
            ->when(!empty($request->facility_code), function ($query) use ($request) {
                $query->whereHas('facility', function ($query) use ($request) {
                    $query->where('facility_code', $request->facility_code);
                });
            })
            ->when(!empty($request->customer_code), function ($query) use ($request) {
                $query->whereHas('facility.customer', function ($query) use ($request) {
                    $query->where('code', $request->customer_code);
                });
            })
            ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            });
        return new Collection($this->resourceClass::collection($data->get()));
    }
    public function headings(): array
    {
        return [
            'Branch',
            'Center',
            'FDO',
            'Receipt No',
            'Facility Code',
            'Customer Name',
            'Customer NIC',
            'Transaction Category',
            'Payment Type',
            'Cheque No',
            'Cheque Date',
            'Bank ID',
            'Deposit Bank ID',
            'Deposit Date',
            'Paid Amount',
            'Remark',
            'Created At',
        ];
    }
}
