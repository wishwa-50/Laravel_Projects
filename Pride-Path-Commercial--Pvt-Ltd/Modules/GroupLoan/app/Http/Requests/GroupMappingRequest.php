<?php

namespace Modules\GroupLoan\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GroupMappingRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'facility_code' => 'required|string|max:255',
            'group_code' => 'nullable|string|max:255',
            'guarantor.*' => 'required',
            'guarantor.3' => 'nullable',
            'guarantor.2' => 'nullable',
        ];

    }

    public function messages()
    {
        return [
            'facility_code.required' => 'The facility code is required.',
            'facility_code.string' => 'The facility code must be a string.',
            'facility_code.max' => 'The facility code must not exceed 255 characters.',

            'group_code.required' => 'The group code is required.',
            'group_code.string' => 'The group code must be a string.',
            'group_code.max' => 'The group code must not exceed 255 characters.',

            'guarantor.0.required' => ' guarantor fields are required',
            'guarantor.1.required' => ' guarantor fields are required',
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
