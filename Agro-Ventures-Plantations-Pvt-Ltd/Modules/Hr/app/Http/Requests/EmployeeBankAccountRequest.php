<?php

namespace Modules\Hr\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeBankAccountRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $id = $this->route('bank_account');
        $rules = [
            'employee_id' => ['required', 'not_in:0', 'exists:employees,id'],
            'bank_holder_name' => [
                'required',
                'string',
                'max:255',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
            ],
            'bank_id' => ['required', 'not_in:0', 'exists:banks,id'],
            'bank_branch_id' => ['required', 'not_in:0', 'exists:bank_branches,id'],
            'bank_account_number' => ['required', 'numeric', 'digits_between:6,18'],
            'bank_account_type' => ['required'],
        ];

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
