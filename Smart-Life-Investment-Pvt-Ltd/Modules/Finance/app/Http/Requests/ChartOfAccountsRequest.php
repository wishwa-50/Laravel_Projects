<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChartOfAccountsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'main_category' => 'required',
            'sub_category' => 'required',
            'category' => 'required',
            'cash_bank' => 'required',
            'account_code' => [
                'required',
                Rule::unique('finance_charts_of_accounts', 'gl_code')->whereNull('deleted_at'),
                'max:12'
            ],
            'account_name' => [
                'required',
                Rule::unique('finance_charts_of_accounts', 'name')->whereNull('deleted_at')
            ]

        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['account_code'] = [
                'required',
                Rule::unique('finance_charts_of_accounts', 'gl_code')->whereNull('deleted_at')->ignore($this->route('chart_of_account')),
                'max:12'
            ];
            $rules['account_name'] = [
                'required',
                Rule::unique('finance_charts_of_accounts', 'name')->whereNull('deleted_at')->ignore($this->route('chart_of_account'))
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
}
