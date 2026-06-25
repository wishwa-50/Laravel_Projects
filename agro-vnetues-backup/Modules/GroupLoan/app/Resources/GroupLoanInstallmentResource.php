<?php

namespace Modules\GroupLoan\app\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\GroupLoan\app\Models\GroupLoanLoanCode;

class GroupLoanInstallmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        $facility_code_id = GroupLoanLoanCode::where('facility_code', $this->facility->facility_code)->pluck('id')->first();
        $family = $this->facility->customer->family_details()->where('facility_code_id', $facility_code_id)->first();
        return [
            'branch' => $this->facility->customer->branch->name ?? '',
            'Center Name' => $family->center->center_name,
            'FDO' => $this->getActiveFdoName(),
            'recipt_no' => $this->recipt_no ?? '',
            'facility_code' => $this->facility->facility_code ?? '',
            'customer_name' => $this->facility->customer->full_name ?? '',
            'customer_nic' => $this->facility->customer->nic ?? '',
            'transaction_category' => $this->transaction_category ?? '',
            'payment_type' => $this->payment_type ?? '',
            'cheque_no' => $this->cheque_no ?? '',
            'cheque_date' =>  $this->cheque_date ?? '',
            'bank_id' => $this->bank_id ?? '',
            'deposit_bank_id' => $this->deposit_bank_id ?? '',
            'deposit_date' => $this->deposit_date ?? '',
            'paid_amount' => $this->paid_amount ?? '',
            'remark' => $this->remark ?? '',
            'created_at' => Carbon::parse($this->created_at)->format('Y-m-d  H:i') ?? '',
        ];
    }
    public function getActiveFdoName()
    {
        $findFdo = $this->facility->customer->family_details;
        foreach ($findFdo as $fdo) {
            if ($fdo->status == "active") {
                return $fdo->center->fdo->name ?? "";
            }
        }

        return "";
    }
}
