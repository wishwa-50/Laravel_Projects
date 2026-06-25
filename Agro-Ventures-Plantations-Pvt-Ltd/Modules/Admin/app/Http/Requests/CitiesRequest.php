<?php

namespace Modules\Admin\app\Http\Requests;

use http\Message;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CitiesRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'province_id' => ['required', 'not_in:0','exists:provinces,id'],
            'district_id' => ['required', 'max:100','exists:districts,id'],
            'city_name' => ['required',  'regex:/^[A-Za-z0-9 ]+$/'],
            'city_code' => 'required'
//            'city_code' => ['required', 'regex:/^[A-Za-z0-9 ]+$/']

        ];
        if ($this->isMethod('put') || $this->isMethod('patch')) {
//            $cityId = $this->route('cities');
//            $rules['city_code'][] = Rule::unique('cities')->ignore($cityId);
        }else{
            $rules['city_code'] = 'unique:cities';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'city_name.required' => 'The DS name field is required.',
            'city_name.regex' => 'The DS name format is invalid. It should only contain letters, numbers, and spaces.',
            'city_code.required' => 'The DS code field is required.',
            'city_code.regex' => 'The city DS format is invalid. It should only contain letters, numbers, and spaces.',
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
