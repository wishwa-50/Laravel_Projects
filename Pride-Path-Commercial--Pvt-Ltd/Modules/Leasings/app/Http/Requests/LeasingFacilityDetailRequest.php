<?php

namespace Modules\Leasings\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Leasings\app\Rules\MaxInterestRate;

class LeasingFacilityDetailRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'customer_code' => 'required|string|max:255',
            'loan_officer_id' => 'required|integer|exists:users,id',
            'inspection_date' => 'required|date',
            'down_payment' => 'required|string|in:present_calculation,1_down,2_down',
            'market_value' => 'required|numeric|min:0',
            'vehicle_value' => 'required|numeric|min:0',
            'product_id' => 'required|integer|exists:leasing_products,id',
            'period_id' => 'required|integer',
            'facility_amount' => ['required', 'numeric', 'min:0', function ($attribute, $value, $fail) {
                $marketValue = $this->input('market_value');
                if ($value >= $marketValue) {
                    $fail('The facility amount must be less than the market value.');
                }
            }],
//            'installment' => 'required|numeric|min:0',
            'bank_id' => 'required|integer|exists:banks,id',
            'branch_id' => 'required|integer|exists:bank_branches,id',
            'bank_account_no' => 'required|string|max:255',
            'stamp_duty_applicable' => 'sometimes|string|in:applicable,non-applicable',
            'interest_rate' => ['required', 'numeric', 'min:1', new MaxInterestRate($this->product_id, $this->period_id)],
        ];
    }

    public function messages(): array
    {
        return [
            'loan_officer_id.required' => 'FDO is required',
            'down_payment.required' => 'Number of down payments is required',
            'product_id.required' => 'Product is required',
            'period_id.required' => 'Period is required',
            'facility_amount.required' => 'Facility amount is required',
            'installment.required' => 'Installment amount is required',
            'bank_id.required' => 'Bank name is required',
            'branch_id.required' => 'Branch name is required',
            'bank_account_no.required' => 'Bank account number is required',
            'stamp_duty.required_if' => 'Stamp duty is required when applicable',
            'product_id.exists' => 'The selected product ID is invalid.',
            'period_id.exists' => 'The selected period ID is invalid.',
            'interest_rate.required' => 'The interest rate field is required.',
            'interest_rate.numeric' => 'The interest rate must be a number.',
            'interest_rate.min' => 'The interest rate must be at least 1 %',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
