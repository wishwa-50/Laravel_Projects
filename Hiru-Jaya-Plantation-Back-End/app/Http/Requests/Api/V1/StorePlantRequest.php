<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePlantRequest extends FormRequest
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
        $plantId = $this->route('plant') ?? null;

        $rules = [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('plants', 'name')->ignore($plantId),
            ],
            'plant_type_id' => ['required', 'exists:plant_types,id'],
            'plant_state_id' => ['required', 'exists:plant_states,id'],
            'remark' => ['nullable', 'string'],
            'bulk' => ['nullable', 'integer', 'min:1'],
            'starting_code' => [
                'required_with:bulk',
                'string',
                'max:50',
                'regex:/^[A-Za-z]*\d+$/', // prefix + numeric part
                function ($attribute, $value, $fail) {
                    $bulk = (int) $this->input('bulk');

                    // Only apply the rule if bulk >= 10000
                    if ($bulk >= 10000) {
                        // Extract numeric part at the end (e.g. from PLT00001 → 00001)
                        if (preg_match('/(\d+)$/', $value, $matches)) {
                            $numericPart = $matches[1];

                            if ($numericPart !== '00001') {
                                $fail('the Starting code must end with "00001" (e.g., EXAMPLE00001).');
                            }
                        } else {
                            $fail('Starting code must contain a numeric part (e.g., PLT00001).');
                        }
                    }
                },
            ],
        ];

        // Only validate plant_code if not doing bulk insert
        if (!$this->input('bulk')) {
            $rules['plant_code'] = [
                'required',
                'string',
                'max:10',
                Rule::unique('plants', 'plant_code')->ignore($plantId),
            ];
        }

        return $rules;
    }
}
