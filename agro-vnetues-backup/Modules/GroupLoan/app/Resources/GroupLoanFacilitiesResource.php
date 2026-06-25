<?php

namespace Modules\GroupLoan\app\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\GroupLoan\app\Models\GroupLoanLoanCode;

class GroupLoanFacilitiesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        $facility_code_id = GroupLoanLoanCode::where('facility_code', $this->facility_code)->pluck('id')->first();
        $family = $this->customer->family_details()->where('facility_code_id', $facility_code_id)->first();
        return [
            'branch'  => $this->customer->branch->name ?? '-',
            'facility_code'   => $this->facility_code ?? '',
            'customer_code'     => $this->customer->code ?? '',
            'customer_name'   => $this->customer->name_with_initial ?? '',
            'NIC'               => $this->customer->nic,
            'Center Name' => $family->center->center_name,
            'product_id'      => $this->products->product_name ?? '',
            'FDO' => $this->getActiveFdoName(),
            'period'          => $this->period ?? '',
            'facility_amount' => $this->formatNumber($this->facility_amount),
            'interest_rate'   => $this->formatNumber($this->interest_rate, 2),
            'no_installment'  => $this->no_installment ?? '-',
            'capital_balance' => $this->formatNumber($this->capital_balance),
            'current_balance' => $this->formatNumber($this->current_balance),
            'interest_balance' => $this->formatNumber($this->interest_balance),
            'installment'     => $this->formatNumber($this->installment),
            'arrears_amount'  => $this->formatNumber($this->arrears_amount),
            'default_arrears' => $this->formatNumber($this->default_arrears),
            'due_date'        => $this->due_date ?? '-',
            'inspection_date' => $this->inspection_date ?? '-',
            'maturity_date'   => $this->maturity_date ?? '-',
            'settled_date'    => $this->settled_date ?? '-',
            'grunting_date'   => $this->grunting_date ?? '-',
            'od_rate'         => $this->formatNumber($this->od_rate, 2),
            'over_payment'    => $this->formatNumber($this->over_payment),
            'due_installment_count' => $this->due_installment_count ?? '',
            'grace_period_arrears' => $this->formatNumber($this->grace_period_arrears),
            'arrears_count'   => $this->arrears_count ?? '',
            'facility_charges_status' => $this->facility_charges_status ?? '',
            'facility_status' => $this->facility_status ?? '',
            'approved_status' => $this->approved_status ?? '',
            'data_sheet_status' => $this->data_sheet_status ?? '',
            'repayment_type'  => $this->repayment_type ?? '',
            'agreed_amount'   => $this->formatNumber($this->agreed_amount),
        ];
    }

    private function formatNumber($value, $decimals = 2): string
    {
        return $value !== null ? number_format((float) $value, $decimals, '.', ',') : '0.00';
    }
    public function getActiveFdoName()
    {
        $findFdo = $this->customer->family_details;
        foreach ($findFdo as $fdo) {
            if ($fdo->status == "active") {
                return $fdo->center->fdo->name ?? "";
            }
        }

        return "";
    }
}
