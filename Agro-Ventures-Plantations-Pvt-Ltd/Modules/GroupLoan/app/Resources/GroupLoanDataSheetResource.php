<?php

namespace Modules\GroupLoan\app\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class GroupLoanDataSheetResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request)
    {
        return [
            'facility_id' => $this->facility->facility_code ?? '',
            'bank_acc_name' => $this->details->account_no ?  (string) $this->details->account_no : '',
            'bank_no' => $this->details->account_name ?? '',
            'value_date' => date('d/m/Y') ?? '',
            'beneficiary_bank_code' => $this->facility->bank_details->bank->bank_code ?? '',
            'beneficiary_branch_code' => $this->facility->bank_details->branch->bank_branch_code ?? '',
            'beneficiary_bank_account_no' => $this->facility->bank_details ? ($this->facility->bank_details->bank_account_no) : '',
            'beneficiary_Account Name' => ucwords(str_replace(' ', '', $this->facility->customer->name_with_initial)) ?? '',
            'facility_amount' => $this->facility->facility_amount ?? '',
            'particular' => ucwords(str_replace('/', '', $this->facility->facility_code) . $this->facility->customer->nic) ?? '',
            'loan_code' => ucwords(str_replace('/', '', $this->facility->facility_code)) ?? '',
        ];
    }
}
