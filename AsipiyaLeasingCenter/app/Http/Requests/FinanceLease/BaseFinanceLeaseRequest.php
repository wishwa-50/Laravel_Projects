<?php

namespace App\Http\Requests\FinanceLease;

use Illuminate\Foundation\Http\FormRequest;

class BaseFinanceLeaseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Or add authorization logic if needed
    }

    /**
     * Common rules for all Finance Lease related requests.
     */
    protected function commonRules(): array
    {
        return [
            'customer_leasing_id' => 'required|exists:customer_leasing,id',
        ];
    }
}
