<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'phone' => [
                'required',
                'regex:/^(?:\+94|0)?7\d{8}$/',
                Rule::unique('users', 'phone')->ignore($this->route('user')),
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->route('user')),
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'max:255',
                'confirmed',
            ],
            'user_type' => [
                'required',
                Rule::in(['web', 'mobile']),
            ],
            'designation_id' => [
                'nullable',
                'exists:designations,id',
            ],
            'warehouse_id' => [
                'nullable',
                'exists:warehouses,id',
            ],

            'profile_photo_path' => [
                'nullable',
                'string',
                'max:255',
            ],
            'role_id' => [
                'required',
                'exists:roles,id',
            ],
            'user_device_id' => [
                'nullable',
                'exists:user_devices,id',
            ],

        ];

        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['email'] = 'required|string|email:rfc,dns|max:250|unique:users,email,'.$this->route('user');
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'password.confirmed' => 'Passwords do not match',
        ];
    }
}
