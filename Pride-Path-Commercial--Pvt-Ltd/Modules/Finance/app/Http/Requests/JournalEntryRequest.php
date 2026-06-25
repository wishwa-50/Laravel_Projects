<?php

namespace Modules\Finance\app\Http\Requests;

use App\Rules\CreditOrDebitRequired;
use Illuminate\Foundation\Http\FormRequest;

class JournalEntryRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules()
    {
        $rules = [
            'description' => 'required',
            'branch_id.*' => 'required',
            'gl_id.*' => 'required',
            'credit_amount.*' => 'nullable|numeric',
            'debit_amount.*' => 'nullable|numeric',
        ];
    
        foreach (array_keys(request()->input('credit_amount', [])) as $key) {
            $rules["credit_amount.$key"][] = new CreditOrDebitRequired($key);
            $rules["debit_amount.$key"][] = new CreditOrDebitRequired($key);
        }
    
        return $rules;
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $totalCredit = array_sum(array_filter(request()->input('credit_amount', [])));
            $totalDebit = array_sum(array_filter(request()->input('debit_amount', [])));

            if ($totalCredit !== $totalDebit) {
                $creditAmountKeys = array_keys(request()->input('credit_amount', []));
                $lastCreditKey = end($creditAmountKeys);

                $validator->errors()->add("credit_amount.$lastCreditKey", 'The total of credit amounts must equal the total of debit amounts.');
            }
        });
    }

    public function messages()
    {
        return [
            'gl_id.*.required' => 'GL Account field is required for each entry.',
            'credit_amount.*.required' => 'Credit Amount field is required for each entry.',
            'debit_amount.*.required' => 'Debit Amount field is required for each entry.',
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