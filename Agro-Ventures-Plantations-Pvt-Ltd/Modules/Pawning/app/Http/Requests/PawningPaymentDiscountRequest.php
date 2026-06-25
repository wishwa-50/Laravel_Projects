<?php

namespace Modules\Pawning\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PawningPaymentDiscountRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'loanCode' => 'required',
            'interest_discount_amount' => 'required',
            'od_discount_amount' => 'required'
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
