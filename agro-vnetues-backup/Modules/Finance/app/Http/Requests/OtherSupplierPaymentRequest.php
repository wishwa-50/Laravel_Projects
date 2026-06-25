<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OtherSupplierPaymentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'voucher_no' => 'required',
            'supplier_id' => 'required|exists:finance_suppliers,id',
            'payment_method' => 'required',
            'bank_id' => 'nullable|exists:banks,id',
            'bank_account_id' => 'nullable|required_with:bank_id|exists:bank_accounts,id',
            'cheque_id' => 'nullable|exists:cheque_book_registries,id',
            'cheque_print_name' => 'nullable|required_with:cheque_id|string|max:255',
            'fund_transfer_to' => 'nullable|string|max:255',
            'gl_id' => 'required|exists:finance_charts_of_accounts,id',
            'description' => 'required',
            'payment_amount' => 'required|numeric',
            'to_branch_id.*' => 'required|exists:branches,id',
            'debit_gl_id.*' => 'required|exists:finance_charts_of_accounts,id',
            'amount.*' => 'required|numeric',
            'reference.*' => 'nullable|string|max:255',
        ];

        if ($this->input('payment_method') == 3) {
            $rules['cheque_id'] = 'required|exists:cheque_book_registries,id';
            $rules['cheque_print_name'] = 'required';
        } else {
            $rules['cheque_id'] = 'nullable';
            $rules['cheque_print_name'] = 'nullable';
        }

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
        } else {
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'to_branch_id.*.required' => 'branch field is required for each entry.',
            'to_branch_id.*.exists' => 'branch must be a valid branch.',
            'debit_gl_id.*.required' => 'GL field is required for each entry.',
            'debit_gl_id.*.exists' => 'GL must be a valid GL.',
            'amount.*.required' => 'Amount field is required for each entry.',
            'amount.*.numeric' => 'Amount must be a number.',
            'amount.*.min' => 'Amount should grater than 0.',
            'reference.*.required' => 'Reference field is required for each entry.',
            'reference.*.string' => 'Reference must be a string.',
            'reference.*.max' => 'Reference must be less than 255 characters.',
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
