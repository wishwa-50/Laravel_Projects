<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DistrictRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'province_id' => 'required|not_in:0|exists:provinces,id',
            'district_name' => ['required','max:100', 'regex:/^[A-Za-z0-9 ]+$/'],
            'district_code' => ['required', 'regex:/^[A-Za-z0-9 ]+$/'],
        ];

        // Construct unique validation rules based on the HTTP method
        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $districtId = $this->route('district');
            $rules['district_name'] = ['required', 'max:100', Rule::unique('districts')->ignore($districtId)];
            $rules['district_code'][] = Rule::unique('districts')->ignore($districtId);
        } else {
            $rules['district_name'][] = 'unique:districts';
            $rules['district_code'][] = 'unique:districts';
        }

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
