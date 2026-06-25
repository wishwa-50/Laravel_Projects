<?php

namespace App\Http\Requests\FinanceLease;

use Illuminate\Foundation\Http\FormRequest;

class StoreFinanceLeaseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_leasing_id' => 'required|exists:customer_leasing,id',
            // Financial triggers for final server-side calculation
            'loan_amount' => 'required|numeric|min:1',
            'interest_rate' => 'required|numeric|min:0',
            'collection_period' => 'required|numeric|min:1',
            'product_id' => 'required|exists:products,id',
            'first_collection_date' => 'required|date',
            // Common context
            'customer_id' => 'required|exists:customers,id',
            'route_id' => 'nullable',
            'lending_officer_id' => 'nullable',
            'recovery_officer_id' => 'nullable',
        ];
    }
}
