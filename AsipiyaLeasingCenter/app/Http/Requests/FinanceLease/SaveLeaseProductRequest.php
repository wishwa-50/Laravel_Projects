<?php

namespace App\Http\Requests\FinanceLease;

class SaveLeaseProductRequest extends BaseFinanceLeaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return array_merge($this->commonRules(), [
            'product_id'            => 'required|exists:products,id',
            'period'                => 'required|integer|min:1',
            'interest_rate'         => 'required|numeric|min:0',
            'facility_amount'       => 'required|numeric|min:0',
            'final_facility_amount' => 'required|numeric|min:0',
            'total_interest_amount' => 'required|numeric|min:0',
            'installment'           => 'required|numeric|min:0',
            'tcc_collection_date'   => 'required|date',
            'marketing_executive_id'=> 'nullable|integer',
            'branch_id'             => 'nullable|integer',
            'bank_id'               => 'nullable|integer',
        ]);
    }
}
