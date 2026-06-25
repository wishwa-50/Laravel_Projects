<?php

namespace Modules\GroupLoan\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SavingAccountWithdrawalRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'account_id' => [
                'required',
            ],
            'nic' => [
                'required',
            ],
            'full_name' => [
                'required',
            ],
            'current_balance' => [
                'required',
                'numeric',
                "min:0"
            ],
            'debit_amount' => [
                'required',
                'numeric',
                "min:0"
            ],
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
