<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminGSRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'province_id' => ['required', 'not_in:0', 'exists:provinces,id'],
            'district_id' => ['required', 'max:100', 'exists:districts,id'],
            'city_id' => ['required', 'exists:cities,id'],
            // 'gnd_name' => ['required', 'regex:/^[A-Za-z0-9 ]+$/'],
            // 'gnd_code' => ['required', 'regex:/^[A-Za-z0-9 ]+$/']
            'gnd_name' => ['required'],
            'gnd_code' => ['required']
        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
//        dd('-->',$this->route('gsd'));
            $rules['gnd_name'][] = 'unique:admin_g_s,gnd_name,' . $this->route('gsd');
            $rules['gnd_code'][] = 'unique:admin_g_s,gnd_code,' . $this->route('gsd');
        } else {
            $rules['gnd_name'][] = 'unique:admin_g_s,gnd_name';
            $rules['gnd_code'][] = 'unique:admin_g_s,gnd_code';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'province_id.required' => 'The province field is required.',
            'province_id.not_in' => 'The province field cannot be zero.',
            'province_id.exists' => 'The selected province is invalid.',
            'district_id.required' => 'The district field is required.',
            'district_id.max' => 'The district may not be greater than 100 characters.',
            'district_id.exists' => 'The selected district is invalid.',
            'city_id.required' => 'The DSD field is required.',
            'city_id.exists' => 'The selected DSD is invalid.',
            'gnd_name.required' => 'The GND name field is required.',
            'gnd_name.regex' => 'The GND name format is invalid. It should only contain letters, numbers, and spaces.',
            'gnd_name.unique' => 'The GND name has already been taken.',
            'gnd_code.required' => 'The GND code field is required.',
            'gnd_code.regex' => 'The GND code format is invalid. It should only contain letters, numbers, and spaces.',
            'gnd_code.unique' => 'The GND code has already been taken.'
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
