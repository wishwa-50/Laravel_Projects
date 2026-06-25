<?php

namespace Modules\Finance\app\Http\Requests;

use App\Rules\UniqueVoucherNo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OtherPaymentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'voucher_no' => ['required', Rule::unique('finance_other_payment_headers', 'voucher_no')->whereNull('deleted_at')],
            'bank_id' => 'required',
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'payment_method' => 'required',
            'cheque_id' => 'required',
            'cheque_print_name' => 'required',
            'description' => 'required',
            'to_branch_id.*' => 'required|exists:branches,id',
            'gl_id.*' => 'required|exists:finance_charts_of_accounts,id',
            'amount.*' => 'required|numeric',
        ];

        if ($this->input('payment_method') == 3) {
            $rules['cheque_id'] = 'required|exists:cheque_book_registries,id';
            $rules['cheque_print_name'] = 'required';
        } else {
            $rules['cheque_id'] = 'nullable';
            $rules['cheque_print_name'] = 'nullable';
        }

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['voucher_no'] = [
                'required',
                Rule::unique('finance_other_payment_headers', 'voucher_no')->whereNull('deleted_at')->ignore($this->route('other_payment')),
            ];
        } else {
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'to_branch_id.*.required' => 'The to branch id field is required.',
            'to_branch_id.*.exists' => 'The selected to branch id is invalid.',
            'gl_id.*.required' => 'The gl id field is required.',
            'gl_id.*.exists' => 'The selected gl id is invalid.',
            'amount.*.required' => 'The amount field is required.',
            'amount.*.numeric' => 'The amount must be a number.',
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
