<?php

namespace Modules\Admin\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VillagesRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'province_id' => ['required', 'not_in:0', 'exists:provinces,id'],
            'district_id' => ['required', 'max:100', 'not_in:0', 'exists:districts,id'],
            'branch_id' => ['required','exists:branches,id'],
            'city_id' => ['required', 'max:100', 'not_in:0', 'exists:cities,id'],
            'village_name' => ['required', 'regex:/^[a-zA-Z0-9\s]+$/'],
            'village_code' => ['required', 'string', Rule::unique('villages')->where(function ($query) {
                return $query->where('branch_id', $this->branch_id);
//                    ->where('village_code', $this->village_code);
            })]
        ];

        // Adjust rules for update requests
        if ($this->isMethod('put') || $this->isMethod('patch')) {
            $villageId = $this->route('village');
            $rules['village_code'][] = Rule::unique('villages', 'village_code')->ignore($villageId);
            $rules['village_code'] = ['required', 'string', Rule::unique('villages')->where(function ($query) {
                return $query->where('branch_id', $this->branch_id);
            })->ignore($villageId)];
        }

        return $rules;
    }
    public function messages(): array
    {
        return [
            'city_id.required' => 'The DSD field is required.',
            'city_id.exists' => 'The selected DSD is invalid.',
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
