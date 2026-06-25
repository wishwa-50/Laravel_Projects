<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OtherReceiptRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'receipt_no' => 'required|string|unique:finance_other_receipt,receipt_no',
            'date' => 'required|date',
            'received_from' => 'required|string',
            'payment_method' => 'required',
            'bank_id' => 'nullable|exists:banks,id',
            'bank_account_id' => 'nullable|required_with:bank_id|exists:bank_accounts,id',
            'gl_id' => 'required|exists:finance_charts_of_accounts,id',
            'description' => 'required|string',
            'total_paid' => 'required|numeric',

            'credit_gl_id.*' => [
                'required',
                'exists:finance_charts_of_accounts,id',
                function ($attribute, $value, $fail) {
                    $creditGl = $this->input('credit_gl_id', []);
                    if (count($creditGl) !== count(array_unique($creditGl))) {
                        $fail('The credit Gl must not contain duplicates.');
                    }
                },
            ],
            'paid_amount.*' => 'required|numeric',
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['receipt_no'] = 'required|string|unique:finance_other_receipt,receipt_no,' . $this->route('other_receipt');
        }

        return $rules;
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
