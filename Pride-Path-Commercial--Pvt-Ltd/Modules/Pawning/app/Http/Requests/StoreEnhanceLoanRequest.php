<?php

namespace Modules\Pawning\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEnhanceLoanRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'customer_id'=>'required',
            'loan_id'=>'required',
            'loan_amount'=>'required',
            'total_payments'=>'required',
            'balance_amount'=>'required',
            'enhance_amount'=>'required',
            'remark'=>'required',
            'change_period'=>'required',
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
