<?php

namespace Modules\Finance\app\Http\Requests;

use App\Rules\UniqueVoucherNo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FinancePettyCashReimbursementRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'voucher_no' => ['required', Rule::unique('finance_petty_cash_reimbursement_headers', 'voucher_no')->whereNull('deleted_at')],
            'payment_method' => 'required',
            'description' => 'required',
        ];

        $rules['cheque_id'] = 'required_if:payment_method,3';
        $rules['cheque_print_name'] = 'required_if:payment_method,3';
        $rules['fund_transfer_to'] = 'required_if:payment_method,2';

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['voucher_no'] = [
                'required',
                Rule::unique('finance_petty_cash_reimbursement_headers', 'voucher_no')->whereNull('deleted_at')->ignore($this->route('petty_cash_reimbursement')),
            ];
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

    public function messages(): array
    {
        return [
            'payment_method.required' => 'The payment method is required.',
            'description.required' => 'The description is required.',
            'cheque_id.required_if' => 'The cheque ID is required.',
            'cheque_print_name.required_if' => 'The cheque print name is required.',
            'fund_transfer_to.required_if' => 'The fund transfer to is required.',
        ];
    }
}
