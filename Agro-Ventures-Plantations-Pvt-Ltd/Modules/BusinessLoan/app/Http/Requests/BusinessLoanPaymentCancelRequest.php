<?php

namespace Modules\BusinessLoan\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BusinessLoanPaymentCancelRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
           'receipt_no_id'=>'required',
           'request_user_remark'=>'required',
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
