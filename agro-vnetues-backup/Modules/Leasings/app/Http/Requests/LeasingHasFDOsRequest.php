<?php

namespace Modules\Leasings\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\Leasings\app\Rules\LeasingFacilityValidCode;

class LeasingHasFDOsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'fdo_id' => ['required','exists:users,id'],
            'facility_code' => [
                'required' . $this->id, new LeasingFacilityValidCode
            ],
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
