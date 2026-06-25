<?php

namespace App\Http\Requests\FinanceLease;

class SaveLeaseIntroducerRequest extends BaseFinanceLeaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return array_merge($this->commonRules(), [
            'introducer_id' => 'required|exists:introducers,id',
        ]);
    }
}
