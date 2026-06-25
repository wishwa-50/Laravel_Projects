<?php

namespace Modules\GroupLoan\app\Http\Requests;

use App\Rules\IntegerOrFloat;
use Illuminate\Foundation\Http\FormRequest;
use Modules\GroupLoan\app\Rules\GroupLoanFacilityValidCode;

class FacilityCompulsorySavingRefundRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'nic' => 'required',
            'saving_balance' => ['required',new IntegerOrFloat],
            'refund_amount' => ['required',new IntegerOrFloat],
            'name' => 'required',
            'payment_type' =>'required',
            'request_comment' => 'required'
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
