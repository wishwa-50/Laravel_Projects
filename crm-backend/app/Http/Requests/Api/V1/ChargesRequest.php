<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChargesRequest extends FormRequest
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
            'charge_amount' => ['required', 'decimal:2'],
            'remark' => ['required', 'string', 'max:100'],
            'payment_method' => ['required', Rule::in(['cash', 'cheque', 'transfer'])],

            // payment method === 'cheque'
            'bank_id' => ['required_if:payment_method,cheque', 'integer'],
            'cheque_number' => [
                'required_if:payment_method,cheque',
                'string',
                'max:50',
                Rule::unique('proposal_charge_histories', 'cheque_number')->where('payment_method', 'cheque'),
            ],
            'cheque_date' => ['required_if:payment_method,cheque', 'date'],
        ];
    }
}
