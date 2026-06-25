<?php

namespace App\Http\Requests\FinanceLease;

class SaveLeasePdcRequest extends BaseFinanceLeaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return array_merge($this->commonRules(), [
            'pdc_identification'    => 'required|string|in:Cheque,CR Book,Deed',
            'pdc_bank_id'           => 'required_if:pdc_identification,Cheque|nullable|integer',
            'pdc_cheque_date'       => 'required_if:pdc_identification,Cheque|nullable|date',
            'pdc_cheque_no'         => 'required_if:pdc_identification,Cheque|nullable|string',
            'pdc_ownership'         => 'required_if:pdc_identification,Cheque|nullable|string',
            'pdc_book_date'         => 'required_if:pdc_identification,CR Book|nullable|date',
            'pdc_reference_details' => 'required|string',
        ]);
    }
}
