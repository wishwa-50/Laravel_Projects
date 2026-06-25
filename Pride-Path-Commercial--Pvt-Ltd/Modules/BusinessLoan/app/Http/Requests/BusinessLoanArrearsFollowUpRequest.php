<?php

namespace Modules\BusinessLoan\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BusinessLoanArrearsFollowUpRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'recOff_id' => 'required',
            'next_follw_date' => 'required',
            'comment' => 'required',
            'facility_id' => 'required',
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
