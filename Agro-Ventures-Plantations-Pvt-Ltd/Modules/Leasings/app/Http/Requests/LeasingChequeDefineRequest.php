<?php

namespace Modules\Leasings\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LeasingChequeDefineRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'customer_code' => 'required|string|max:255',
            'facility_code' => 'required|string|max:255',
            'nic' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'facility_amount' => 'required|string|max:255',
            'payee_name.*' => 'required|string|max:255',
            'nic_br_no.*' => 'required|string|max:255',
            'instruction.*' => 'required|string|in:A/C Payee Only,A/C Payee Crossing Cancelled Only,Cash Cheque,Not Negotiable,Out Dated Cheques,Open Cheque,Post Dated Cheques',
            'payment_amount.*' => 'required|numeric|min:0',
            'bank_id.*' => 'required|integer|exists:banks,id',
            'account_no.*' => 'required|string|max:255',
            'total_amount.*' => 'required|numeric|min:0',
            //'balance_amount.*' => 'required|numeric|min:0',
            'balance_amount.*' => ['required', 'numeric', Rule::in([0])],
        ];
    }

    public function messages()
    {
        return [
            'customer_code.required' => 'The customer code is required.',
            'facility_code.required' => 'The facility code is required.',
            'nic.required' => 'The NIC is required.',
            'title.required' => 'The title is required.',
            'name.required' => 'The customer name is required.',
            'facility_amount.required' => 'The facility amount is required.',
            'payee_name.*.required' => 'payee name is required.',
            'nic_br_no.*.required' => 'NIC/BR No. is required.',
            'instruction.*.required' => 'instruction is required.',
            'instruction.*.in' => 'instruction must be one of the following values: A/C Payee Only, A/C Payee Crossing Cancelled Only, Cash Cheque, Not Negotiable, Out Dated Cheques, Open Cheque, Post Dated Cheques.',
            'payment_amount.*.required' => 'payment amount is required.',
            'payment_amount.*.numeric' => 'payment amount must be a number.',
            'payment_amount.*.min' => 'payment amount must be at least 0.',
            'bank_id.*.required' => 'bank name is required.',
            'bank_id.*.integer' => 'Select Bank',
            'bank_id.*.exists' => 'selected bank ID must exist in the banks table.',
            'account_no.*.required' => 'account number is required.',
            'total_amount.*.required' => 'total amount is required.',
            'total_amount.*.numeric' => 'total amount must be a number.',
            'total_amount.*.min' => 'total amount must be at least 0.',
            'balance_amount.*.required' => 'balance amount is required.',
            'balance_amount.*.numeric' => 'balance amount must be a number.',
            //'balance_amount.*.min' => 'balance amount must be at least 0.',
            'balance_amount.*.in' => 'Balance amount must be 0.',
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
