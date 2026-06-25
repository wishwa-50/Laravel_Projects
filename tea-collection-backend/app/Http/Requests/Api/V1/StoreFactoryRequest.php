<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFactoryRequest extends FormRequest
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
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('factories', 'name')->ignore($this->route('factory')),
            ],
            'telephone' => [
                'required',
                'regex:/^(?:\+94|0)?7\d{8}$/',
                Rule::unique('factories', 'telephone')->ignore($this->route('factory')),
            ],
            'address' => ['required', 'string', 'max:255'],
            'village_id' => ['required', 'integer', 'exists:villages,id'],
            'status' => ['nullable', Rule::in(['active', 'inactive', 'pending'])],
        ];
    }
}
