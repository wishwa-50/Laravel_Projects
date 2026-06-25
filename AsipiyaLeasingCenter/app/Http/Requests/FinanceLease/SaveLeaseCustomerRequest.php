<?php

namespace App\Http\Requests\FinanceLease;

class SaveLeaseCustomerRequest extends BaseFinanceLeaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        // customer_leasing_id is optional here as it might be a create operation
        return [
            'id' => 'nullable|exists:customer_leasing,id',
            'customer_id' => 'required|exists:customers,id',
            'route_id' => 'nullable|exists:routes,id',
            'center_id' => 'nullable|exists:centers,id',
        ];
    }
}
