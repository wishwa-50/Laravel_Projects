<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CashierTransactionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'branch_id' => 'required|integer',
            'cashier_id' => 'required|integer',
            'user_id'=> 'required|integer',
            'account_id'=> 'required|integer',
            'amount'=>'required|numeric|regex:/^\d+(\.\d{1,2})?$/',
            'date'=>'required|date',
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
