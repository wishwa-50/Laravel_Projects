<?php

namespace App\Exports\GroupLoan;


use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Resources\GroupLoanFacilitiesResource;

class GroupLoanFacilitiesExport implements FromCollection, WithHeadings
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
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

        $data = GroupLoanFacilityDetail::with('customer', 'created_by', 'products', 'customer.family_details.center')
            ->when(isset($this->request['branch_id']) && $this->request['branch_id'] != 'all', function ($query) {
                $query->whereHas('customer', function ($query) {
                    $query->where('branch_id', $this->request['branch_id']);
                });
            })
            ->when(isset($this->request['facility_code']) && !empty($this->request['facility_code']), function ($query) {
                $query->where('facility_code', $this->request['facility_code']);
            })
            ->when(isset($this->request['nic']) && !empty($this->request['nic']), function ($query) {
                $query->whereHas('customer', function ($query) {
                    $query->where('nic', $this->request['nic']);
                });
            })
            ->when(isset($this->request['center']) && $this->request['center'] != 'all', function ($query) {
                $query->whereHas('customer.family_details.center', function ($query) {
                    $query->where('id', $this->request['center']);
                });
            })
            ->when(isset($this->request['fdo']) && $this->request['fdo'] != 'all', function ($query) {
                $query->whereHas('customer.family_details', function ($query) {
                    $query->whereHas('center', function ($query) {
                        $query->where('fdo_id', $this->request['fdo']);
                    });
                });
            })
            ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                $query->whereBetween('grunting_date', [$startDate, $endDate]);
            })
            ->get();
        return new Collection(GroupLoanFacilitiesResource::collection($data));
    }

    /**
     * Add headings to the CSV file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Branch',
            'Facility Code',
            'Customer Code',
            'Customer Name',
            'NIC',
            'Center Name',
            'Product Name',
            'FDO',
            'Period',
            'Facility Amount',
            'Interest Rate',
            'Number of Installments',
            'Capital Balance',
            'Current Balance',
            'Interest Balance',
            'Installment',
            'Arrears Amount',
            'Default Arrears',
            'Due Date',
            'Inspection Date',
            'Maturity Date',
            'Settled Date',
            'Granting Date',
            'OD Rate',
            'Over Payment',
            'Due Installment Count',
            'Grace Period Arrears',
            'Arrears Count',
            'Facility Charges Status',
            'Facility Status',
            'Approved Status',
            'Data Sheet Status',
            'Repayment Type',
            'Agreed Amount'
        ];
    }
}
