<?php

namespace App\Http\Requests\FinanceLease;

class SaveLeaseInsuranceRequest extends BaseFinanceLeaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return array_merge($this->commonRules(), [
            'insuarancee_company_id' => 'required|exists:insuarance_companies,id',
            'insurance_amount'       => 'required|numeric|min:0',
            'insurance_premium'      => 'required|numeric|min:0',
            'insuarance_start_date'  => 'required|date',
            'insuarance_expiry_date' => 'required|date|after:insuarance_start_date',
        ]);
    }
}
