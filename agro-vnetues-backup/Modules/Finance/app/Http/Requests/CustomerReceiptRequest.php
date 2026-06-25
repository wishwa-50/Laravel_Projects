<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerReceiptRequest extends FormRequest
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
        $rules = [
            'receipt_no' => 'required|string|unique:finance_customer_receipts,receipt_no',
            'date' => 'required|date',
            'customer_id' => 'required|exists:finance_customers,id',
            'payment_method' => 'required|string',
            'bank_id' => 'nullable|exists:banks,id',
            'bank_account_id' => 'nullable|required_with:bank_id|exists:bank_accounts,id',
            'total_outstanding' => 'required|numeric',
            'total_paid' => 'required|numeric',
            'total_balance' => 'required|numeric',
            'description' => 'nullable|string',

            'invoice_id.*' => [
                'required',
                'exists:finance_invoices,id',
                function ($attribute, $value, $fail) {
                    $invoices = $this->input('invoice_id', []);
                    if (count($invoices) !== count(array_unique($invoices))) {
                        $fail('The invoices must not contain duplicates.');
                    }
                },
            ],
            'due_amount.*' => 'required|numeric',
            'paid_amount.*' => 'required|numeric',
            'balance_amount.*' => 'required|numeric',
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['receipt_no'] = 'required|string|unique:finance_customer_receipts,receipt_no,' . $this->route('customer_receipt');
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'invoice_id.*.required' => 'Invoice is required',
            'invoice_id.*.exists' => 'Invoice does not exist',
            'due_amount.*.required' => 'Due amount is required',
            'due_amount.*.numeric' => 'Due amount must be a number',
            'paid_amount.*.required' => 'Paid amount is required',
            'paid_amount.*.numeric' => 'Paid amount must be a number',
            'balance_amount.*.required' => 'Balance amount is required',
            'balance_amount.*.numeric' => 'Balance amount must be a number',
        ];
    }
}
