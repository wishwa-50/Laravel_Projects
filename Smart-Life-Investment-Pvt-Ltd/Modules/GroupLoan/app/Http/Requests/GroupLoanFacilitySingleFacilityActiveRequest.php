<?php

namespace Modules\GroupLoan\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GroupLoanFacilitySingleFacilityActiveRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules()
    {
        $rules = [
            'payment_type' => 'required|in:cash,banked,fund_transfer',
            'reference' => 'required|string|max:255',
        ];

        // Conditionally add rules based on payment_type
        if (in_array($this->payment_type, ['banked' , 'fund_transfer'])) {
            $rules['bank_id'] = 'required|exists:banks,id';
            $rules['detail_id'] = 'required|exists:bank_accounts,id';
        }
        if (in_array($this->payment_type, ['cash'])) {
            $rules['cashier_id'] = 'required|integer';
            $rules['user_id'] = 'required|integer';
            $rules['cash_in_hand'] = 'required|integer';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'payment_type.required' => 'The payment type is required.',
            'payment_type.in' => 'The selected payment type is invalid.',
            'bank_id.required_if' => 'The bank is required when payment type is banked or fund transfer.',
            'bank_id.exists' => 'The selected bank is invalid.',
            'detail_id.required_if' => 'The bank account number is required when payment type is banked or fund transfer.',
            'detail_id.exists' => 'The selected bank account number is invalid.',
            'reference.required' => 'The reference field is required.',
            'reference.max' => 'The reference may not be greater than 255 characters.',
        ];
    }
}
