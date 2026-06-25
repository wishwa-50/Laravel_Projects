<?php

namespace Modules\Finance\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PettyCashRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'voucher_no' => [
                'required',
                Rule::unique('finance_petty_cash_headers', 'voucher_no')->where(function ($query) {
                    return $query->where('from_branch_id', Auth::user()->branch_id);
                })->whereNull('deleted_at'),
            ],
            'petty_cash_gl_id' => 'required',
            'description' => 'required',
            'payee' => 'required',
            'to_branch_id.*' => 'required',
            'gl_id.*' => 'required|different:petty_cash_gl_id',
            'amount.*' => 'required|numeric',
        ];

        if ($this->isMethod('PATCH') || $this->isMethod('PUT')) {
            $rules['voucher_no'] = [
                'required',
                Rule::unique('finance_petty_cash_headers', 'voucher_no')->where(function ($query) {
                    return $query->where('from_branch_id', Auth::user()->branch_id);
                })->whereNull('deleted_at')->ignore($this->route('petty_cash')),
            ];
        } else {
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'to_branch_id.*.required' => 'Branch field is required for each entry.',
            'gl_id.*.required' => 'GL Account field is required for each entry.',
            'amount.*.required' => 'Amount field is required for each entry.',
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
