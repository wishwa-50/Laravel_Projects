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

        $userId = $this->route('user') ?? null;
        //dd($userId);

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'mobile_no' => [
                'nullable',
                'string',
                'max:10',
                Rule::unique('users', 'mobile_no')->ignore($userId),
            ],
            'nic' => [
                'nullable',
                'string',
                'max:12',
                'min:9',
                'regex:/^([0-9]{9}[VX]|[0-9]{12})$/',
                Rule::unique('users', 'nic')->ignore($userId),
            ],
            'address' => ['nullable', 'string', 'max:500'],
            'branch_id' => ['nullable', 'integer', 'exists:branches,id'],
            'photo' => ['nullable', 'string'],

            // password required on create, optional on update
            'password' => $userId ? ['nullable', 'string', 'min:8', 'confirmed'] : ['nullable', 'string', 'min:8', 'confirmed'],

            'role' => ['nullable', 'string', 'exists:roles,name'],
        ];
    }
}
