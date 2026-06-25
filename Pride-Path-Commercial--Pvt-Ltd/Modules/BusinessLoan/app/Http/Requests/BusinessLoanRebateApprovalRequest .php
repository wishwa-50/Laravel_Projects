<?php

namespace Modules\BusinessLoan\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BusinessLoanRebateApprovalRequest extends FormRequest
{
      /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'approved_remark' => ['required'],
            'data_id' => ['required'],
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
