<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IssueCertificateRequest extends FormRequest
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
            'plant_state_id' => [
                'required',
                'integer',
                'exists:plant_states,id',
            ],

            // 'tree_count' => [
            //     'nullable',
            //     'integer',
            //     'min:1',
            //     'required_with:plant_state_id',
            // ],
        ];
    }
}
