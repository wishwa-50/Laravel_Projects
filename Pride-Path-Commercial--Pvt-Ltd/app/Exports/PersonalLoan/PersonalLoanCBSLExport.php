<?php

namespace App\Exports\PersonalLoan;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityDetails;
use Modules\PersonalLoan\app\Resources\PersonalLoanCBSLResource;

class PersonalLoanCBSLExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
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
                $startDate = Carbon::parse($dates[0])->startOfDay();
                $endDate = Carbon::parse($dates[1])->endOfDay();
            } else {
                $startDate = Carbon::parse($dates[0])->startOfDay();
                $endDate = Carbon::parse($dates[0])->endOfDay();
            }
        }
        $data = PersonalLoanFacilityDetails::with(
            'customer',
            'customer.gsd',
            'customer.city',
            'customer.district',
            'customer.branch',
            'route',
            'products',
            'payment_transaction_summaries',
            'customer.personal_loan_credit_evaluation.sector',
            'customer.personal_loan_credit_evaluation.sector.category',
            'customer.personal_loan_credit_evaluation.sector.sub_sector'
        )

            ->when($this->request['branch_id'] !== 'all', function ($query) {
                $query->whereHas('customer', function ($query) {
                    $query->where('branch_id', $this->request['branch_id']);
                });
            })
            ->when(!empty($this->request['facility_code']), function ($query) {
                $query->where('facility_code', $this->request['facility_code']);
            })
            ->when(!empty($this->request['nic']), function ($query) {
                $query->whereHas('customer', function ($query) {
                    $query->where('nic', $this->request['nic']);
                });
            })
            ->when($this->request['route'] !== 'all', function ($query) {
                $query->where('route_id', $this->request['route']);
            })
            ->when($this->request['fdo'] !== 'all', function ($query) {
                $$query->whereHas('route', function ($query) {
                    $query->where('fdo_id', $this->request['fdo']);
                });
            })
            ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                $query->whereBetween('grunting_date', [$startDate, $endDate]);
            })
            ->get();
        return new Collection(PersonalLoanCBSLResource::collection($data));
    }
    public function headings(): array
    {
        return [
            'Branch Name',
            'Route Name',
            'FDO',
            'Product Name',
            'Facility Code',
            'Cycle',
            'Customer Code',
            'Facility Amount',
            'Facility Amount With Interest',
            'Facility Period',
            'Rate',
            'IRR Rate',
            'Facility Date',
            'Maturity Date',
            'Customer Name',
            'Customer Address',
            'Contact No',
            'NIC',
            'District',
            'DSD',
            'GSD',
            'Future Interest as Schedule',
            'Future Capital as Schedule',
            'Capital Arrears',
            'Interest Arrears',
            'Total Arrears',
            'Actual Capital Balance',
            'Actual Interest Balance',
            'OD Balance',
            'Advance Amount',
            'Capital Paid',
            'Interest Paid',
            'OD Paid',
            'Gross Outstanding',
            'NDIA',
            'Installment',
            'Total Paid Amount',
            'Last Paid Amount',
            'Last Paid Date',
            'Portfolio Capital',
            'Portfolio With Arrears Interest',
            'Main Sector',
            'Sub Sector',
            'Sector',
        ];
    }
}
