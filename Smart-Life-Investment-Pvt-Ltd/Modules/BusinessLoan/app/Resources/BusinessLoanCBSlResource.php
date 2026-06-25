<?php

namespace Modules\BusinessLoan\app\Resources;

use App\Traits\ArrearsCalculations;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\BusinessLoan\app\Models\BusinessLoanLoanCode;
use Modules\BusinessLoan\app\Traits\GetBusinessLoanSchedule;

class BusinessLoanCBSlResource extends JsonResource
{
    use GetBusinessLoanSchedule, ArrearsCalculations;
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        $irr = $this->business_loan_schedule($this);
        $lastPayment = $this->getLastPayment();
        $lastFamilyDetail = $this->customer->bl_family_details()->latest()->first();
        $interest = $this->agreed_amount - $this->facility_amount;
        return [
            'Branch Name' => $this->customer->branch->name ?? '',
            'Center' => $this->route->route_name ?? '',
            'FDO' => $this->getFdo(),
            'Product Name' => $this->products->product_name ?? '',
            'Facility Code' => $this->facility_code,
            'Cycle' => $this->products->cycle_no,
            'Customer Code' => $this->customer->code ?? '',
            'Facility Amount' => number_format($this->facility_amount, 2, '.', ''),
            'Facility Amount With Interest' => number_format($this->agreed_amount, 2, '.', ''),
            'Facility Period' => $this->period,
            'Rate' => number_format($this->interest_rate, 2, '.', ''),
            'IRR Rate' => number_format(round($irr[0]['irr'], 2), 2, '.', ''),
            'Facility Date' => $this->grunting_date,
            'Maturity Date' => $this->maturity_date,
            'Customer Name' => $this->customer->name_with_initial ?? '',
            'Customer Address' => $this->customer->permanent_address ?? '',
            'Contact No' => $this->customer->mobile_no ?? '',
            'NIC' => $this->customer->nic ?? '',
            'District' => $this->customer->district->district_name ?? '',
            'DSD' => $this->customer->dsd->city_name ?? '',
            'GSD' => $this->customer->gsd->gnd_name ?? '',
            'Future Interest as Schedule' => number_format($this->calculateFutureInterest($this), 2, '.', ''),
            'Future Capital as Schedule' => number_format($this->calculateFutureCapital($this), 2, '.', ''),
            'Capital Arrears' => number_format($this->capitalArrears($this), 2, '.', ''),
            'Interest Arrears' => number_format($this->interestArrears($this), 2, '.', ''),
            'Total Arrears' => number_format(round($this->capitalArrears($this) + $this->interestArrears($this), 2), 2, '.', ''),
            'Actual Capital Balance' => number_format(($this->calculateFutureCapital($this) + $this->capitalArrears($this)) ?: 0.0, 2, '.', ''),
            'Actual Interest Balance' => number_format(($this->calculateFutureInterest($this) + $this->interestArrears($this)), 2, '.', ''),
            'OD Balance' => number_format($this->default_arrears ?: 0, 2, '.', ''),
            'Advance Amount' => number_format($this->over_payment, 2, '.', ''),
            'Capital Paid' => number_format($this->facility_amount - ($this->calculateFutureCapital($this) + $this->capitalArrears($this)), 2, '.', ''),
            'Interest Paid' => number_format(($interest - ($this->calculateFutureInterest($this) + $this->interestArrears($this))), 2, '.', ''),
            'OD Paid' => number_format($this->calculatePaidOD(), 2, '.', ''),
            'Gross Outstanding' => number_format($this->calculateGrossOutstanding($this), 2, '.', ''),
            'NDIA' => ($this->calculateArrearsStart($this) ?? 0) === 0 ? '0' : (string) $this->calculateArrearsStart($this),

            'Installment' => number_format($this->installment, 2, '.', ''),
            'Total Paid Amount' => number_format($this->calculateTotalPaid(), 2, '.', ''),
            'Last Paid Amount' => number_format($lastPayment ? $lastPayment->credit : 0, 2, '.', ''),
            'Last Paid Date' => $lastPayment ? $lastPayment->date : '-',
            'Portfolio Capital' => number_format($this->calculatePortfolioCapital($this), 2, '.', ''),
            'Portfolio With Arrears Interest' => number_format($this->calculatePortfolioInterest($this), 2, '.', ''),
            'Main Sector' => $this->customer->group_loan_credit_evaluation->sector->category->category ?? '',
            'Sub Sector' => $this->customer->group_loan_credit_evaluation->sector->sub_sector->sub_category ?? '',
            'Sector' => $this->customer->group_loan_credit_evaluation->sector->sector ?? ''
        ];
    }

    // Get the last payment for the facility
    // Get active FDO
    private function getFdo()
    {
        foreach ($this->route->active_fdo as $fdo) {
            if ($fdo->fdo_status === "active") {
                return $fdo->fdo->name ?? "";
            }
        }
        return '';
    }


    private function getLastPayment()
    {
        return $this->payment_transaction_summaries()
            ->where('facility_code', $this->facility_code)
            ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
            ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
            ->latest('id')
            ->first();
    }

    protected function calculatePaidOD()
    {
        if ($this->facility_status !== 'settled') {
            $sum_of_default = $this->payment_transaction_summaries
                ->where('facility_code', $this->facility_code)
                ->where('payment_type', 'debit')
                ->whereIn('transaction_category', [
                    'weekly_installment',
                    'by_weekly_installment',
                    'monthly_installment',
                    'daily_installment',
                ])
                ->sum('default_amount');
            return $sum_of_default;
        }

        return 0;
    }

    protected function calculateTotalPaid()
    {
        $sum_of_credit = $this->payment_transaction_summaries
            ->where('facility_code', $this->facility_code)
            ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
            ->whereIn('transaction_category', [
                'weekly_installment',
                'by_weekly_installment',
                'monthly_installment',
                'daily_installment',
            ])
            ->sum('credit');

        return $sum_of_credit ?: 0;
    }
}
