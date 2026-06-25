<?php

namespace App\Http\Requests\FinanceLease;

class SaveLeaseGuarantorRequest extends BaseFinanceLeaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return array_merge($this->commonRules(), [
            'guarantor_index' => 'required|integer',
            'customer_id' => 'required|exists:customers,id',
            'type' => 'required|string',
        ]);
    }
}
