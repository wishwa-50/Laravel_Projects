<?php

namespace Modules\GroupLoan\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SavingRecoveryTransactionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'nic'=>['required'],
            'customer_name'=>['required'],
            'account_id'=>['required'],
            'facility_code'=>['required'],
            'current_balance'=>['required'],
            'debit_amount'=>['required','numeric'],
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
