<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BankAccountRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'account_no' => 'required|numeric|unique:bank_accounts,account_no',
            'bank' => 'required',
            'bank_branch' => 'required|max:100',
            'account_type' => 'required|max:255',
            'withdraw_limit' => 'required|numeric', // Set a reasonable upper limit
            'account_name' => 'required|max:100',
            'visible_product' => 'required',
            // 'gl_id' => 'required',
            // 'branch_id' => 'required',
        ];
        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['account_no'] = 'required|numeric|unique:bank_accounts,account_no,'.$this->route('bank_account');
        }
        $rules['withdraw_limit'] .= '|';

        if ($this->input('account_type') === 'saving') {
            $rules['withdraw_limit'] .= 'min:15000';
        } elseif ($this->input('account_type') === 'current') {
            $rules['withdraw_limit'] .= 'min:25000';
        }



        return $rules;

    }

    public function messages(): array
    {
        return [
            'withdraw_limit.required' => 'The minimum balance limit field is required.',
            'withdraw_limit.numeric' => 'The minimum balance limit must be a number.',
            'withdraw_limit.min' => 'The minimum balance limit must be at least :min.',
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
