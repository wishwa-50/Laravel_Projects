<?php

namespace App\Http\Requests\Api\V1\HRM;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeAddressRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $id = $this->route('address');
        $rules = [
            // 'employee_id' => ['required', 'not_in:0', 'exists:employees,id'],
            'permenent_address_1' => [
                'required',
                'string',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
                'max:255'
            ],
            'permenent_address_2' => [
                'required_with:permenent_address_1',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
                'string',
                'max:255'
            ],
            'permenent_address_3' => [
                'required_with:permenent_address_1',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
                'string',
                'max:255'
            ],
            'permenent_city_id' => ['nullable', 'not_in:0'],
            'permenent_country_id' => ['nullable', 'not_in:0'],
            'residential_address_1' => [
                'nullable',
                'string',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
                'max:255'
            ],
            'residential_address_2' => [
                'nullable',
                'string',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
                'max:255'
            ],
            'residential_address_3' => [
                'nullable',
                'string',
                'not_regex:/[\w\.-]+@[\w\.-]+\.\w+/',
                'not_regex:/\b(?:https?:\/\/|www\.)\S+\b/',
                'max:255'
            ],
            'residential_city_id' => ['nullable', 'not_in:0'],
            'residential_country_id' => ['nullable', 'not_in:0'],
        ];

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
