<?php

namespace App\Http\Requests\FinanceLease;

class SaveLeaseChequeRequest extends BaseFinanceLeaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return array_merge($this->commonRules(), [
            'title'                    => 'required|string|max:255',
            'total_amount'             => 'required|numeric|min:0',
            'balance_amount'           => 'required|numeric|min:0',
            'items'                    => 'required|array|min:1',
            'items.*.payee_name'       => 'required|string|max:255',
            'items.*.nic_br_no'        => 'required|string|max:50',
            'items.*.instructions'     => 'required|string|max:255',
            'items.*.payment_amount'   => 'required|numeric|min:0',
            'items.*.bank_name'        => 'required|string|max:255',
            'items.*.branch_name'      => 'required|string|max:255',
            'items.*.account_number'   => 'required|string|max:100',
        ]);
    }
}
