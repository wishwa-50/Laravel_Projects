<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IssueCertificateRequest_old extends FormRequest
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
            'plant_states' => ['required', 'array', 'min:1'],
            'plant_states.*' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'plant_states.required' => 'Plant states data is required.',
            'plant_states.array' => 'Plant states must be an array.',
            'plant_states.*.required' => 'Tree count is required for each plant state.',
            'plant_states.*.integer' => 'Tree count must be an integer.',
            'plant_states.*.min' => 'Tree count must be at least 1.',
        ];
    }
}
