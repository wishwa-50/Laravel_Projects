<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CashierTransactionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'branch_id' => 'required|integer',
            'cashier_id' => 'required|integer',
            'user_id'=> 'required|integer',
            'account_id'=> 'required|integer',
            'amount'=>'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'date'=>'required|date',
        ];
    }
}
