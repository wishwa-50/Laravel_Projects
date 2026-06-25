<?php

namespace Modules\PersonalLoan\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\PersonalLoan\app\Rules\PersonalLoanFacilityValidCode;

class PersonalLoanDefaultWriteOffRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'facility_code' => ['required' . $this->id,
                new PersonalLoanFacilityValidCode],
            'nic' => ['required'],
            'name' => ['required'],
            'facility_amount' => ['required'],
            'facility_status' => ['required'],
            'total_areas_amount' => ['required'],
            'total_default' => ['required'],
            'write_off_amount' => ['required', 'gt:0'],
            'request_remark' => ['required'],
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
